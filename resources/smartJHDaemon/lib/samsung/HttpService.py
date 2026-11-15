import lib.connexion.httpservice    as httpservice
#import lib.connexion.configuration  as configuration

#import lib.smarterror               as smartError
import lib.samsung.TvProperties     as tvProperties

import json

class SamsungHttpService:

    @staticmethod
    def getTvProperties(configuration):
        url     = 'http://{0}:{1}/ms/1.0/'. format(configuration.ip_tv, '8001')
        tvProps   = httpservice.HttpWrapper.get(url, configuration.http_timeOut ,'getTvProperties')        
        return tvProperties.TvProperties(**json.loads(tvProps))

    @staticmethod
    def getTvProperties():
        url     = 'http://{0}:{1}/ms/1.0/'. format('192.168.1.11', '8001')
        tvProps   = httpservice.HttpWrapper.get(url, 2 ,'getTvProperties')        
        return tvProperties.TvProperties(**json.loads(tvProps))
