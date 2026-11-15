#!/usr/bin/env python
# -*- coding: utf-8 -*-

import logging


import lib.connexion.messages           as messages

import lib.connexion.handlers             as handlers
import lib.events.observer               as observer
import lib.events.SocketConnectionStatus as status
import lib.smarterror                    as smarterror
import lib.connexion.WebSocketConnection as WebSocketConnection

class Connection:

    def __init__(self, config):
        self.DUID               = None
        self.configuration      = config
        self.observer           = observer.Publisher(['cnxStatus'])
        self.socketConnection   = None
        self.error              = None

    #def connect (self, identity):
    #-----------------------------------------------------------------------------------------------------------------------------------------
    #
    # Gestion événements connexion webSocket 
    # init web socket connexion and connect !
    #
    #-----------------------------------------------------------------------------------------------------------------------------------------
    def connect (self):

        self.observer.register('cnxStatus', self)
        self.socketConnection = WebSocketConnection.WebSocketConnection(self.configuration, self.observer)

        self.socketConnection.register(handlers.InitialMessageHandler('initial'))
        self.socketConnection.register(handlers.ConnectMessageHandler('connect'))
        self.socketConnection.register(handlers.KeepAliveMessageHandler('keepAlive'))
        self.socketConnection.register(handlers.CommandsMessageHandler('Commands'))

        self.socketConnection.connect()

    def close(self):
        if self.socketConnection != None:
            self.socketConnection.close()
            self.socketConnection = None
            
    #-----------------------------------------------------------------------------------------------------------------------------------------
    #
    # Gestion événements connexion webSocket 
    #
    #-----------------------------------------------------------------------------------------------------------------------------------------
    def onStateChanged(self, state, duid):
        
        if state == status.SocketConnectionStatus.CONNECTED:
            self.DUID = duid
            logging.info('websocket connected to ws , received DUID')

        elif state == status.SocketConnectionStatus.CONNECTING:
            logging.debug('websocket connecting ...')

        elif state == status.SocketConnectionStatus.DISCONNECTED:
            logging.info('websocket disconnected !')
            self.DUID             = None
            self.socketConnection = None

        elif state == status.SocketConnectionStatus.ERROR:
            logging.error('websocket error !')
            self.DUID             = None
            self.socketConnection = None

        elif state == status.SocketConnectionStatus.INITIALIZED:
            logging.info('websocket initialized !')

        else:
            logging.error('websocket unknown state : {0}' . format(state))
    #-----------------------------------------------------------------------------------------------------------------------------------------
    #
    # check tv connected 
    #
    #-----------------------------------------------------------------------------------------------------------------------------------------
    def isConnected(self):
        #logging.debug('ws == None ? '   + str(self.socketConnection == None))            
        #logging.debug('DUID == None ?'  + str(self.DUID == None))   
        return self.DUID != None

    def isConnecting(self):
        return self.socketConnection != None
    #-----------------------------------------------------------------------------------------------------------------------------------------
    #
    # Envoi d'une commande KEY_* au Smart Tv
    #
    #-----------------------------------------------------------------------------------------------------------------------------------------
    def sendKey( self, key ):

        if self.isConnected():            
            self.socketConnection.send( { "topic": "5::/com.samsung.companion", 'message': messages.SendKeyMessage( key, self.DUID) } )
        else:
            logging.error('unable to connect to Tv (websocket')
            raise smarterror.SmartTvError('connection.sendKey - Tv not connected!')
