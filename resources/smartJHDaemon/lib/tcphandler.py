#!/usr/bin/env python
# -*- coding: utf-8 -*-


import ipaddress
import json
import socketserver

import lib.smarterror              as smarterror
import lib.communicationStatus     as comm_status
import lib.smartcrypto             as smartcrypto
import lib.samsung.HttpService     as samsung

from lib.utils.smartJHLogger import *

class TcpServer(socketserver.ThreadingTCPServer):

    def __init__(self, server_address, RequestHandlerClass, configuration):
        socketserver.ThreadingTCPServer.__init__(self,server_address,RequestHandlerClass)
        self.smart          = smartcrypto.smartcrypto(configuration)

class Handler_TCPServer(socketserver.StreamRequestHandler):

    _request = None
    #
    # Gestion des erreurs
    #
    def log_error(self, msg, _exception):

        if _exception is not None:
            if hasattr(_exception.message, 'message'):
                msg += ' ' + _exception.message.message
            logging.error(msg + str(_exception.args))
            _status = comm_status.CommunicationStatus.errorMsg('KO',msg)

        else:
            logging.error(msg)
            _status = comm_status.CommunicationStatus.errorMsg('KO',msg)

        self._request.sendall(json.dumps(_status).encode())

    #
    # Exec des commandes
    #
    def handle(self):

        self._request  = self.request
        # self.self.server.smart - TCP socket connected to the client
        exec_ = self.check_cmd(self.request.recv(1024).decode().strip())
        if exec_ != None:
            exec_['cmd'](exec_['message'])
    
    #--------------------------------------------------------------------------------
    #
    # Contrôle message reçu
    #
    #--------------------------------------------------------------------------------
    def check_cmd(self, data):

        logging.info('received data : ' + data)

        try:
            message = json.loads(data)
        except Exception as e:
            self.log_error('error in json message ', e)
            return None

        logging.debug("received '" + message['cmd'] + "'")
        #
        # Ici, on doit avoir unhandle vers une smartTv
        #
        if self.server.smart is None:
            self.log_error('no smart tv initialize ', None)
            return None
        #
        # Exec cmd
        #
        cmd = 'cmd_' + message['cmd']
        if hasattr(self, cmd):
            return {'cmd': getattr(self, cmd), 'message': message}
        else:
            self.log_error("unknowm cmd: '" + cmd + "'", None)
            return None
    
    #-------------------------------------------------------------------    
    # 
    # cmd to show pin on Smart Tv
    #
    def cmd_pin(self, message):
        try:
            self.pinCode = message["pin"]
            self.server.smart.setPinCode(self.pinCode)
            self._request.sendall("server has accepted pin".encode())
        except Exception as e:
            self.log_error('pin cmd error', e)
            logging.exception(e)
    
    #
    # cmd to send key 
    #
    def cmd_send(self, message):
        
        try:
            _mess = self.server.smart.send_command( message['key'])
#           logging.debug('retour : ' + _mess)
            _status = comm_status.CommunicationStatus.sendMsg('OK','send key', message['key'])
            logging.debug('retour : ' + json.dumps(_status).encode())
            self._request.sendall(json.dumps(_status).encode())
        except smarterror.SmartTvError as e:
            logging.error(e.message)
            self.log_error('send cmd error', e)
    
    #
    # cmd to show pin page on Tv
    #
    def cmd_showPinPage(self, message):
        try:
            self.server.smart.showPinPage()
            _status = comm_status.CommunicationStatus.pinPageMsg('OK','show pin page on Tv')
            self._request.sendall(json.dumps(_status).encode())
        except Exception as e:
            self.log_error('show Pin Page error', e)
            logging.exception(e)
    
    #
    # cmd to pair Tv and server
    #
    def cmd_pairTv(self, message):
        try:
            self.server.smart.configuration.log('set pin !!!')
            pinCode = message["pin"]
            self.server.smart.configuration.setPinCode(pinCode)

            _identity = self.server.smart.pairTv()
            _status = comm_status.CommunicationStatus.pairMsg('OK','pairing Tv OK', _identity.aesKey.encode('hex'), _identity.session_Id)
            self._request.sendall(json.dumps(_status).encode())

        except TypeError as e:
            self.log_error('pin code en erreur!', e)
            logging.exception(e)

        except Exception as e:
            self.log_error('erreur commande appairage', e)
            logging.exception(e)
    
    #
    # cmd to pair Tv and server
    #
    def cmd_setTv(self, message):
        try:
            if 'ipTv' not in message:
                _status = comm_status.CommunicationStatus.errorMsg('KO','enreg. Tv: ip Tv absente')
                self._request.sendall(json.dumps(_status).encode())
                return
            ipTv    = message["ipTv"]
            try:
                ipaddress.ip_address(ipTv)
            except Exception:
                _status = comm_status.CommunicationStatus.errorMsg('KO','enreg. TV: ip Tv \'{0}\' format incorrect' .format(ipTv))
                self._request.sendall(json.dumps(_status).encode())
                return   

            if 'portTv' not in message:
                _status = comm_status.CommunicationStatus.errorMsg('KO','enreg. Tv: port Tv absente')
                self._request.sendall(json.dumps(_status).encode())
                return

            portTv  = message["portTv"]
            try:
                value = int(portTv)
            except ValueError:
                _status = comm_status.CommunicationStatus.errorMsg('KO','enreg. TV: port Tv non numerique \'{0}\' format incorrect' .format(portTv))
                self._request.sendall(json.dumps(_status).encode())
                return   
            
            if portTv < 1 or portTv > 55000:
                _status = comm_status.CommunicationStatus.errorMsg('KO','enreg. TV: port Tv \'{0}\' < 1 | > 55000' . format(portTv))
                self._request.sendall(json.dumps(_status).encode())

            _status = comm_status.CommunicationStatus.enregistrerTvMsg('OK', 'enreg. TV: @{0}:{1}' . format(ipTv, portTv) )
            self._request.sendall(json.dumps(_status).encode())

            self.server.smart.configuration.setTv(ipTv, portTv)
            '''
            fermer la connexio courante
            '''
            self.server.smart.close()

            '''
            Relancer une connexion avec la nouvelle configuration
            '''
            configuration       = self.server.smart.configuration
            self.smart          = smartcrypto.smartcrypto(configuration)

        except TypeError as e:
            self.log_error('wrong ip!', e)
            logging.exception(e)

        except Exception as e:
            self.log_error('enregistrer cmd error', e)
            logging.exception(e)
    
    #
    # cmd to get Tv properties
    #
    def cmd_tvInfos(self, message):
        tvProps = samsung.SamsungHttpService.getTvProperties(self.server.smart.configuration)
        logging.debug('Device id  = {0}'. format(tvProps.getDeviceId()))
#-------------------------------------------------------------------