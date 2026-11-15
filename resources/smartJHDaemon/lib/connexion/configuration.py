import ipaddress
import json
import logging
import os
import sys
import string

import lib.connexion.identity as identity
import lib.smarterror as _smartError

class Configuration(object):

    def __init__(
        self,
        ip_server,
        port_server,
        pinCode,
        aesKey,
        session_Id,
        application_Id,
        user_Id,
        device_Id,
        ip_tv,
        port_tv,
        http_timeOut,
        cnx_timeOut,
        log_level,
        service   
    ):
        self.ip_server      = ip_server
        self.port_server    = port_server
        self.pinCode        = pinCode
        self.application_Id = application_Id
        self.user_Id        = user_Id
        self.device_Id      = device_Id
        self.ip_tv          = ip_tv
        self.port_tv        = port_tv       
        self.http_timeOut   = int(http_timeOut)
        self.cnx_timeOut    = int(cnx_timeOut)
        self.log_level      = str(log_level).upper()
        self.service        = service

        if aesKey != None:
            try:
                self.identity   = identity.Identity(aesKey.decode('hex'), session_Id)
            except Exception as _e:
                raise _smartError.ConfigurationError('aesKey \'{0}\' is not hexa string' .format( aesKey))
        else:
            self.identity = identity.Identity(None, 0)

    def setPinCode(self, pinCode):
        self.pinCode = pinCode
        # pinCode changed
        self.identity = identity.Identity(None, 0)
        self.save()
        self.log('save, pinCode, reset Identity')

    def setTv(self, ip_tv, port_tv):
        logging.info('Tv params (ip, port) changed by user')
        self.ip_tv      = ip_tv
        self.port_tv    = port_tv
        # reset pinCode
        self.setPinCode(None)

    def setIdentity(self, identity):
        logging.info('Tv params identity changed by user')
        self.identity  = identity
        self.save()
        self.log('save, pinCode, reset Identity')
        return self.identity

    @staticmethod
    def getPath():
        return os.path.abspath(os.path.dirname(sys.argv[0]))

    @staticmethod
    def getConfigPath():
        path =  Configuration.getPath()  + '/smartJHDaemon.conf'
        return path

    @staticmethod
    def load():
        conf = None
        with open(Configuration.getConfigPath()) as json_file:  
            try:
                data = json.load(json_file)
            except ValueError as _e:
                raise _smartError.ConfigurationError(_e.args[0])
            
            if 'aesKey' not in data:
                data['aesKey']      = None
                data['session_Id']  = 0

            if 'log_level' not in data:
                data['log_level']   = 'info'
                
            if 'service' not in data:
                data['service']   = 'daemon'

            if 'pinCode' not in data:
                data['pinCode']   = None
                
            conf = Configuration(**data)
            conf.log('load from smartJHDaemon.conf')
            conf.check()    

        return conf

    def log(self, message):

        logging.info('configuration smartJHDaemon {0}'. format(message))
        logging.info('\tconfiguration.ip_server         = "{0}"'.format(self.ip_server))
        logging.info('\tconfiguration.port_server       = {0}'  .format(str(self.port_server)))
        logging.info('\tconfiguration.ip_tv             = "{0}"'.format(self.ip_tv))
        logging.info('\tconfiguration.port_tv           = {0}'  .format(str(self.port_tv)))
        logging.info('\tconfiguration.pinCode           = {0}'  .format(self.pinCode))

        if self.identity != None:
            if self.identity.aesKey != None:
                logging.info('\tconfiguration.aesKey            = "{0}"' .format(self.identity.aesKey.encode('hex')))
            else:
                logging.info('\tconfiguration.aesKey            = None')
            if self.identity.session_Id != None:
                logging.info('\tconfiguration.session_Id        = {0}' .format(str(self.identity.session_Id)))
            else:
                logging.info('\tconfiguration.session_Id        = None')
        else:
            logging.info('\tconfiguration.identity          = None')

        logging.info('\tconfiguration.http_timeOut      = {0}'   .format(str(self.http_timeOut)))
        logging.info('\tconfiguration.cnx_timeOut       = {0}'   .format(str(self.cnx_timeOut)))
        logging.info('\tconfiguration.application_Id    = "{0}"' .format(self.application_Id))
        logging.info('\tconfiguration.user_Id           = "{0}"' .format(self.user_Id))
        logging.info('\tconfiguration.device_Id         = "{0}"' .format(self.device_Id))
        logging.info('\tconfiguration.log_level         = "{0}"' .format(self.log_level))
        logging.info('\tconfiguration.service           = "{0}"' .format(self.service))
            
    def save(self):
        with open(Configuration.getConfigPath(), 'w') as outfile:
            outfile.write('{\n')
            outfile.write('\t"ip_server"        : "{0}",\n' .format(self.ip_server))
            outfile.write('\t"port_server"      : {0},\n'   .format(str(self.port_server)))
            outfile.write('\t"ip_tv"            : "{0}",\n' .format(self.ip_tv))
            outfile.write('\t"port_tv"          : {0},\n'   .format(str(self.port_tv)))
            if self.pinCode != None:
                outfile.write('\t"pinCode"          : {0},\n'   .format(str(self.pinCode)))
            if self.identity != None and self.identity.aesKey != None:
                outfile.write('\t"aesKey"           : "{0}",\n' .format(self.identity.aesKey.encode('hex')))
                outfile.write('\t"session_Id"       : {0},\n'   .format(str(self.identity.session_Id)))
            outfile.write('\t"http_timeOut"     : {0},\n'  .format(str(self.http_timeOut)))
            outfile.write('\t"cnx_timeOut"      : {0},\n'  .format(str(self.cnx_timeOut)))
            outfile.write('\t"application_Id"   : "{0}",\n' .format(self.application_Id ))
            outfile.write('\t"user_Id"          : "{0}",\n' .format(self.user_Id))
            outfile.write('\t"device_Id"        : "{0}",\n' .format(self.device_Id))
            outfile.write('\t"log_level"        : "{0}",\n' .format(self.log_level))
            outfile.write('\t"service"          : "{0}"\n'  .format(self.service))
            outfile.write('}')

    def check(self):
        #
        # check ip_server
        #
        if self.ip_server == None:
            raise _smartError.ConfigurationError('daemon ip address server not present')
        try:
            if self.ip_server != 'localhost':
                ipaddress.ip_address(self.ip_server)
        except Exception:
            raise _smartError.ConfigurationError('daemon ip adresse \'{0}\' format incorrect' .format(self.ip_server))
        #
        # check server port
        #
        if self.port_server == None:
            raise _smartError.ConfigurationError('daemon port server not present')
        try:
            value = int(self.port_server)   # pylint: disable=unused-variable
        except ValueError:
            raise _smartError.ConfigurationError('daemon port \'{0}\' is not numeric'.format(self.port_server))
        if self.port_server < 1 or self.port_server > 55000:
            raise _smartError.ConfigurationError('daemon port \'{0}\' is <1 or > 55000' . format(self.port_server))
        #
        # check ip_tv
        #
        if self.ip_tv == None:
            raise _smartError.ConfigurationError('Ip Tv not present')
        try:
            ipaddress.ip_address(self.ip_tv)
        except Exception:
            raise _smartError.ConfigurationError('Ip Tv adresse \'{0}\' format incorrect' .format(self.ip_tv))
        #
        # check Tv port
        #
        if self.port_tv == None:
            raise _smartError.ConfigurationError('Tv port server not present')
        try:
            value = int(self.port_server)
        except ValueError:
            raise _smartError.ConfigurationError('Tv port \'{0}\' is not numeric' . format(self.port_tv))
        if self.port_tv < 1 or self.port_tv > 55000:
            raise _smartError.ConfigurationError('Tv port \'{0}\' is <1 or > 55000' . format(self.port_tv))
        #
        # check pinCode
        #
        if self.pinCode != None:
            try:
                value = int(self.pinCode)
            except ValueError:
                raise _smartError.ConfigurationError('pinCode \'{0}\' is not numeric' . format(self.pinCode))
            if len(str(self.pinCode)) != 4:
                raise _smartError.ConfigurationError('pinCode \'{0}\' must be 4 digits' . format(self.pinCode))
        #
        # check identity
        #
        if self.identity != None:
            if self.identity.aesKey != None:
                aesKey_hexa = self.identity.aesKey.encode('hex')
                if len(aesKey_hexa) != 32:
                    raise _smartError.ConfigurationError('aesKey \'{0}\' must be 32 chars' . format(aesKey_hexa))
                try:
                # check each char is '0' ... '9' 'a' ...'z'
                    all(c in string.hexdigits for c in aesKey_hexa)
                except Exception:
                    raise _smartError.ConfigurationError('aesKey \'{0}\' is not hexa string' . format(aesKey_hexa))
        #
        # check application_id
        #
        if self.application_Id == None:
            raise _smartError.ConfigurationError('appication_id not present')
        if not isinstance(self.application_Id, str):
            raise _smartError.ConfigurationError('application_id \'{0}\' is not a string' . format(self.application_Id))
        #
        # check user_id
        #
        if self.user_Id == None:
            raise _smartError.ConfigurationError('user_id not present')

        #
        # check device_id
        #
        if self.device_Id == None:
            raise _smartError.ConfigurationError('device_id not present')
        
        #
        # check time_out_connexion
        #
        if self.cnx_timeOut == None:
            raise _smartError.ConfigurationError('Time out connexion not present')
        try:
            value = int(self.cnx_timeOut)
        except ValueError:
            raise _smartError.ConfigurationError('Time out connexion \'{0}\' is not numeric' . format(self.cnx_timeOut))
        if self.cnx_timeOut < 2 or self.cnx_timeOut > 10:
            raise _smartError.ConfigurationError('Time out  \'{0}\' is < 5 or > 10' . format(self.cnx_timeOut))
        #
        # check time_out_http
        #
        if self.http_timeOut == None:
            raise _smartError.ConfigurationError('Time out http not present')
        try:
            value = int(self.http_timeOut)
        except ValueError:
            raise _smartError.ConfigurationError('Time out http \'{0}\' is not numeric' . format(self.http_timeOut))
        if int(self.http_timeOut) < 2 or int(self.http_timeOut) > 10:
            raise _smartError.ConfigurationError('Time out http \'{0}\' is < 2 or > 10' . format(self.http_timeOut))                
        
        #
        # Check service
        #
        if self.service != None and self.service != 'daemon' and self.service != 'standalone':
            raise _smartError.ConfigurationError('service must be "daemon" or "standalone"')
        