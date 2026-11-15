from __future__ import print_function

import logging

import re
import requests
import time

import _thread

import Crypto                       as crypto

import lib.smarterror               as smarterror

import lib.connexion.configuration  as configuration
import lib.connexion.connection     as connection
import lib.connexion.connectors     as connectors
import lib.connexion.identity       as identity
import lib.connexion.httpservice    as httpservice

import lib.samsung.HttpService      as samsung

class smartcrypto:

    lastRequestId   = 0

    def __init__(self, configuration):
        
        logging.info('init smartcrypto')
        
        self.configuration      = configuration
        self.connexion          = None
        self.connexion_error    = None
     
    def getFullUrl(self, urlPath):
        return "http://" + self.configuration.ip_tv + ":" + str(self.configuration.port_tv) + urlPath

    def getFullRequestUri(self, step):
        url = self.getFullUrl("/ws/pairing?step=" + str(step)  + "&app_id="    + self.configuration.application_Id + "&device_id=" + self.configuration.device_Id)
        logging.debug('GetFullRequestUri  -> {0}' .format(url))
        return url

    # --------------------------------------------------------------------------------------------------------------------------
    #
    # Modules de gestion du code pin
    #
    #   --> ShowPinPageOnTv     demande affichage code pin sur Tv
    #   --> CheckPinPageOnTv    check if pin page is displayed on Tv
    #   --> ClosePinPageOnTv    demande fermeture pin Page
    #
    # --------------------------------------------------------------------------------------------------------------------------

    def showPinPageOnTv(self):
        logging.debug('http request -> ShowPinPageOnTv')
        requests.post(self.getFullUrl('/ws/apps/CloudPINPage'), data = {'pin' : 'pin=4'}, timeout=self.configuration.http_timeOut)

    def checkPinPageOnTv(self):
        logging.debug('http request -> CheckPinPageOnTv')
        page     = httpservice.HttpWrapper.get(self.getFullUrl("/ws/apps/CloudPINPage"), self.configuration.http_timeOut, 'checkPinPage')
        output   = re.search('state>([^<>]*)</state>', page, flags=re.IGNORECASE)
        if output is not None:
            state = output.group(1)
            logging.debug("pin Page Current state: "+state)
            if state == "stopped":
                return True
        return False

    def closePinPageOnTv(self):
        time.sleep(10)
        requests.delete(self.getFullUrl("/ws/apps/CloudPINPage/run"))

    #
    # --------------------------------------------------------------------------------------------------------------------------
    #
    # Modules de Pairing
    #
    #   --> StartPairing        affiche page pin Code on Tv
    #   --> FirstStepOfPairing  envoi requete etape I
    #   --> HelloExchange       echange du code pin
    #   --> AcknowledgeExchange
    # --------------------------------------------------------------------------------------------------------------------------
    #

    def showPinPage(self):

        self.lastRequestId = 0
        if self.checkPinPageOnTv():
            logging.debug("Pin NOT on TV")
            self.showPinPageOnTv()
            _thread.start_new_thread(self.closePinPageOnTv, ())
        else:
            logging.debug("Pin ON TV")
    
    def firstStepOfPairing(self):

        logging.debug('enter FirstStepOfPairing ')
        httpservice.HttpWrapper.get(self.getFullRequestUri(0)+"&type=1", self.configuration.http_timeOut, 'FirstStepOfPairing')

    def helloExchange(self):

        logging.debug('enter Helloexchange ')
        hello_output = crypto.generateServerHello(self.configuration.user_Id, self.configuration.pinCode)
        if not hello_output:
            logging.error('HelloExchange - hello_output: return False')
            raise smarterror.SmartTvError('HelloExchange - hello_output: return False')

        content = "{\"auth_Data\":{\"auth_type\":\"SPC\",\"GeneratorServerHello\":\"" + \
            hello_output['serverHello'].encode('hex').upper() + "\"}}"
        
        secondStepResponse = httpservice.HttpWrapper.post(self.getFullRequestUri(1), content, self.configuration.http_timeOut, 'Helloexchange')

        output = re.search(
            'request_id.*?(\d).*?GeneratorClientHello.*?:.*?(\d[0-9a-zA-Z]*)', secondStepResponse, flags=re.IGNORECASE) # pylint: disable=anomalous-backslash-in-string

        if output is None:
            logging.error('HelloExchange - output step2: return False')
            raise smarterror.SmartTvError('HelloExchange - output step2: return False')

        requestId           = output.group(1)
        clientHello         = output.group(2)
        self.lastRequestId  = int(requestId)

        return crypto.parseClientHello(clientHello, hello_output['hash'], hello_output['AES_key'], self.configuration.user_Id)

    def acknowledgeExchange(self, SKPrime):

        logging.debug('enter AcknowledgeExchange ')

        serverAckMessage = crypto.generateServerAcknowledge(SKPrime)
        content = "{\"auth_Data\":{\"auth_type\":\"SPC\",\"request_id\":\"" + \
            str(self.lastRequestId) + "\",\"ServerAckMsg\":\"" + \
            serverAckMessage + "\"}}"

        thirdStepResponse = httpservice.HttpWrapper.post(self.getFullRequestUri(2), content, self.configuration.http_timeOut, 'AcknowledgeExchange')

        if "secure-mode" in thirdStepResponse:
            logging.warning("AcknowledgeExchange - TODO: Implement handling of encryption flag!!!!")
            raise smarterror.SmartTvError('AcknowledgeExchange - Implement handling of encryption flag')

        output = re.search(
            'ClientAckMsg.*?:.*?(\d[0-9a-zA-Z]*).*?session_id.*?(\d)', thirdStepResponse, flags=re.IGNORECASE) # pylint: disable=anomalous-backslash-in-string
        if output is None:
            logging.error("AcknowledgeExchange -Unable to get session_id and/or ClientAckMsg!!!")
            raise smarterror.SmartTvError('AcknowledgeExchange - Unable to get session_id and/or ClientAckMsg')

        clientAck = output.group(1)
        if not crypto.parseClientAcknowledge(clientAck, SKPrime):
            logging.error('AcknowledgeExchange - Parse client ack message failed.')
            raise smarterror.SmartTvError('AcknowledgeExchange - Parse client ack message failed.')
        #
        # return session_id
        #
        return output.group(2)

    def pairTv(self):

        #
        # Cjeck pin code !
        #
        if self.configuration.pinCode == None:
            raise smarterror.SmartTvError('pairTv - code pin non fourni!')

        #
        # Get Tv device Id
        #
        tvProps = samsung.SamsungHttpService.getTvProperties(self.configuration)
        self.configuration.device_Id = tvProps.getDeviceId()

        self.firstStepOfPairing()
        output = self.helloExchange()
        logging.info("PairTv - Pin + Authorization successfull :)\n")
        identity_ = identity.Identity(output['ctx'], self.acknowledgeExchange(output['SKPrime']))
        return self.configuration.setIdentity(identity_)
    #
    # send key code command
    #
    def send_command(self, key_command):

        if self.configuration.identity == None or self.configuration.identity.aesKey is None:
            logging.debug('No context => call PairTv()')
            self.configuration.identity = self.pairTv()

        if (self.connexion == None ):
            logging.debug('connexion is None !!!!!!!!!!!!!!!')

        if (self.connexion != None and not self.connexion.isConnected()):
            logging.debug('connexion is not Connected !')

        if (self.connexion == None or not self.connexion.isConnected()):
            logging.debug('connexion is None pr connexion is not Connected !')
            self.connexion = connectors.Connector().open(self.configuration)

        if self.connexion_error != None:         \
            raise smarterror.SmartTvError('Unable to connect websocket Tv {0}' . format(str(self.connexion_error)))
        
        if self.connexion == None or not self.connexion.isConnected() :
            raise smarterror.SmartTvError('Unable to connect websocket Tv @{0}:{1}' .format (self.configuration.ip_tv, self.configuration.port_tv))
         
        #
        # send key code
        #
        self.connexion.sendKey(key_command)   
        return 'key transmitted OK'
                            
    #
    # Close connection
    #
    def close(self):
        if self.connexion != None:
            self.connexion.close()
            self.connexion = None
            
            
    