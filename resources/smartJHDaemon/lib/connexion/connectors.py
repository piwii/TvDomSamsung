import logging
#import _thread
import threading
import time

import lib.connexion.connection    as connection

class ConnectionOpener(threading.Thread): # or time out !

        def __init__(self, connexion, stop_event) :
            threading.Thread.__init__(self)
            self.connexion   = connexion
            self.stop_event = stop_event

        def run(self):
            logging.debug('init Connexion async')
            try:
                self.connexion.connexion_error = None
                self.connexion.connect()

            except Exception as _e:
                logging.error('connexion error ' + str(_e))
                self.connexion.connexion_error = _e    
                self.stop_event.set()
#
#  Check connexion OK (reveived DUID !)
#
class  ConnectionChecker(threading.Thread): # or time out !

    def __init__(self,connexion, stop_event):
        threading.Thread.__init__(self)
        self.connexion = connexion
        self.stop_event = stop_event

    def run(self):
        logging.debug('check Connexion async')
        while not self.stop_event.isSet():
            logging.debug('checker: stop_event not set')    

            if self.connexion.isConnected():
                logging.debug('connexion is OK')  
                break
            if self.connexion.connexion_error != None:
                logging.debug('connexion is KO')  
                break

            time.sleep(0.5)
            logging.debug('check wait-for connexion ready, wait 0.5s')    
        
        if self.stop_event.isSet():
            logging.debug('ConnectionChecker:stop by stop_event signal')    


class Connector():
    
    def open(self, configuration):
        
        connexion = connection.Connection(configuration)

        stop_event = threading.Event()
        #
        # Open new websocket connexion
        #
        cnx_thread = ConnectionOpener(connexion,stop_event)
        cnx_thread.start()
        
        #
        # Check websocoket opened when DUID received
        #
        check_cnx_thread = ConnectionChecker(connexion, stop_event)
        check_cnx_thread.start()

        #
        # Wait end of thread limit to cnx_timeOut parameter
        #
        cnx_thread.join(configuration.cnx_timeOut) # wait 10" maxi
        logging.debug('end thread cnx opener ')  

        #
        # Wait end of thread limit to 10" sec
        #
        check_cnx_thread.join(configuration.cnx_timeOut) # wait 10" maxi
        stop_event.set()

        logging.debug('join async connectors connexion status ')  
        
        #
        # returns connexion
        #
        return connexion
