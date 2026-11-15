import json
import logging
import _thread
import websocket

import lib.connexion.configuration       as configuration
import lib.connexion.identity            as identity
import lib.connexion.service             as service
import lib.encryption.encryption         as AESCipher
import lib.events.observer               as observer
import lib.events.SocketConnectionStatus as status

class WebSocketConnection:
    #
    # Constructeur
    #
    ws = None

    def __init__(self, configuration, observer):

        websocket.enableTrace = True

        self.configuration      = configuration
        self.observer           = observer
        self.observer.dispatch('cnxStatus', status.SocketConnectionStatus.INITIALIZED)
        self.messageHandlers    = []
        self.thread_id          = None
    
    def getBaseUrlWithMask(self):
        
        return  'ws://' + self.configuration.ip_tv  + ':8000/socket.io/1/websocket/' + self.handshake()

    '''
    def getBaseUrlWithMask(self):
        return self.getBaseUrl() + self.handshake()
    '''
    def handshake(self):

        socketService   = service.SocketService(self.configuration.ip_tv)
        socketService.startService()
        handshake       = socketService.handshake()
        mask            = str(handshake.text).split(':')[0]
        logging.debug('handshake mask:' + str(mask))
        return mask

    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    #
    # Trigger websocket events
    #
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    def on_message(self, message):

        logging.debug('received:' + str(message))
        handler_found = False
        for handler in self.messageHandlers:
            if handler.shouldHandleMessage(message):
                payload = handler.handleMessage(message,self)
                if payload is not None  and  payload['DUID'] is not None:
                    self.observer.dispatch('cnxStatus', status.SocketConnectionStatus.CONNECTED, payload['DUID'])
                handler_found = True
                break
        if(handler_found == False):
            logging.error('no handler found for message:' + message)
        
    def on_error(self, error):

        logging.error('websocket error:' + str(error))
        self.observer.dispatch('cnxStatus', status.SocketConnectionStatus.ERROR)

    def on_close(self):

        logging.info('websocket is closed')
        
        if self.observer:
            self.observer.dispatch('cnxStatus', status.SocketConnectionStatus.DISCONNECTED)

    def on_open(self):

        logging.info('websocket is open' + str(self.ws))
        self.observer.dispatch('cnxStatus', status.SocketConnectionStatus.CONNECTING)
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    #
    # Connect web Socket
    # init web socket and handlers,
    # start loop receive messages from Tv
    #
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    def connect(self):

        url_mask = self.getBaseUrlWithMask()

        logging.debug('connect websocket on ' + url_mask)

        ws = websocket.WebSocketApp(url_mask,
                              on_message = self.on_message,
                              on_error   = self.on_error,
                              on_close   = self.on_close,
                              on_open    = self.on_open)
        
        self.ws = ws
        websocket.setdefaulttimeout(3)
        _thread.start_new_thread(self.waitForEvent, () )
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    #
    #  boucle de trt des requetes
    #
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    def waitForEvent(self, *args):

        self.ws.run_forever()        
        logging.info('fin boucle websocket run_forever')
        
        
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    #
    # Enregistrement des handlers de message
    #
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------

    def register(self, messageHandler):

        self.messageHandlers.append(messageHandler)
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    #
    # helper, get AESCipher initialized
    #
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    def getCipher(self):

        return AESCipher.AESCipher(self.configuration.identity.aesKey, self.configuration.identity.session_Id)
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    # send : sennd command to Tv
    # send_message -> { topic, message }
    #
    #---------------------------------------------------------------------------------------------------------------------------------------------------------------
    def send (self, send_message):

        logging.debug('send() msg:' + json.dumps(send_message))

        if ( 'message' in send_message  and  'name' in send_message['message']  and 'payload' in send_message['message']):
            encryptedBody       = self.getCipher().encryptToInt(send_message['message']['payload'])
            encryptedMessage    = send_message['topic']  + ':{"name":"' + send_message['message']['name']  + '","args":[{"body":"[' + encryptedBody + ']","Session_Id":' + str(self.configuration.identity.session_Id) + '}]}'
            logging.debug ('encryptedMessage:' + encryptedMessage)
            self.ws.send(encryptedMessage)
            
        else:
            self.ws.send(send_message['topic'])
    #-----------------------------------------------------------------------------------------------------------------------------------------------------------------
    #
    # close ...
    #
    # Force la fermeture de la socket ...
    #
    #-----------------------------------------------------------------------------------------------------------------------------------------------------------------
    def close(self):
        logging.info('fermeture de la websocket')
        if self.ws != None:
            logging.info('suppresion observer websocket events')
            self.observer = None  # plus d'émission d'événements
            '''
            close websocket connexion
            '''        
            self.ws.close()

            
