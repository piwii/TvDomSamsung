import  logging
from    lib.connexion.messages import *
import  json
#from    Crypto.Cipher  import AES

import  time

class MessageHandler():
    def __init__ (self, name):
        self.name = name
        #self.message = message
        #self.socket  = socket
        #def shouldHandleMessage(self, message):
        pass

    def shouldHandleMessage(self):
        pass
    
    def handleMessage(self, message, socket):
        pass

class InitialMessageHandler(MessageHandler):
    
    #def __init(self, message, socket):
    #    super(InitialMessageHandler, self).__init__(message, socket)
        #self.message = message
        #self.socket  = socket
    def __init__ (self, name):
        self.name = name

    def shouldHandleMessage(self, message):

        return message == '1::'
        
    def handleMessage(self, message, socket):

        logging.debug('Handling initial message -> ' + message)        
        socket.send( { "topic": '1::/com.samsung.companion' })

        return None

class ConnectMessageHandler(MessageHandler):
    
    #def __init(self, message, socket):
    #    super(InitialMessageHandler, self).__init__(message, socket)
        #self.message = message
        #self.socket  = socket
    def __init__ (self, name):
        self.name = name

    def shouldHandleMessage(self, message):

        return message == '1::/com.samsung.companion'
        
    def handleMessage(self, message, socket):

        logging.debug('Handling connect message -> ' + message)        
        
        socket.send({
            "topic": '5::/com.samsung.companion',
            "message": PushMessage('SecondTV')
            })
        time.sleep(0.04)

        socket.send({
            "topic": '5::/com.samsung.companion',
            "message": PushMessage('RemoteControl')
            })
        time.sleep(0.04)

        socket.send({
            "topic": '5::/com.samsung.companion',
            "message": GetDUIDMessage()
            })
        time.sleep(0.04)
        return None

class KeepAliveMessageHandler(MessageHandler):

    def __init__ (self, name):
        self.name = name

    def shouldHandleMessage(self, message):
            return message == '2::'
    
    def handleMessage(self, message, socket):
        logging.debug('Handling keep alive  message')        
        socket.send( { "topic": '2::' })
        return None

class CommandsMessageHandler(MessageHandler):

    def __init__ (self, name):
        self.name = name

    def shouldHandleMessage(self, message):

        return str(message).startswith('5::/com.samsung.companion:') 
    
    def handleMessage(self, message, socket):
        
        logging.debug('5::/ -> ' + message)
        
        aesLib = socket.getCipher()
        payload   = json.loads(message [len('5::/com.samsung.companion:'):]) 
      
        payload_decrypted   = aesLib.decrypt(aesLib.encode_ascii(eval(payload['args'])).decode('hex'))
        logging.debug ('decryptedMessage:' + payload_decrypted)

        payload_decrypted   = json.loads(payload_decrypted)
        if payload['name'] == 'receiveCommon' and payload_decrypted['plugin'] == 'NNavi' and payload_decrypted['api'] == 'GetDUID':
            logging.info ('*** received DUID:' + payload_decrypted['result'])
            return { "DUID": payload_decrypted['result'] }
        else:
            return None
        