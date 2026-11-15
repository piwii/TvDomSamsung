
from lib.connexion.requestUrl import *

import requests

class SocketService:

    def __init__(self, adresse_ip):
        self.baseUrl = "http://" + adresse_ip + ":8000"
        self._timeout = 3

    def handshake(self):
        url = self.baseUrl + HandshakeRequest()
        return requests.get(url, timeout=self._timeout)

    def startService(self):
        url = self.baseUrl + StartServiceRequest()
        return requests.get(url, timeout=self._timeout)
    
