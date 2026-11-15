import logging

#
# Communication avec la Tv sr le port 8080
#
class TvProperties(object):
    
    def __init__ (
        self,
        Capabilities,
        CountryCode,
        DUID,
        DeviceID,
        DeviceName,
        DialURI,
        FirmwareVersion,
        IP,
        Model,
        ModelDescription,
        ModelName,
        NetworkType,
        Resolution,
        SSID,
        ServiceURI,
        SmartHubAgreement,
        UDN
        ):

        self.Capabilities     = Capabilities
        self.CountryCode      = CountryCode
        self.DUID             = DUID
        self.DeviceID         = DeviceID
        self.DeviceName       = DeviceName
        self.DialURI          = DialURI
        self.FirmwareVersion  = FirmwareVersion
        self.IP               = IP
        self.Model            = Model
        self.ModelDescription = ModelDescription
        self.ModelName        = ModelName
        self.NetworkType      = NetworkType
        self.Resolution       = Resolution
        self.SSID             = SSID
        self.ServiceURI       = ServiceURI
        self.SmartHubAgreement= SmartHubAgreement
    
    def getDeviceId(self):
        #return str(self.DeviceID.split(':')[1]).encode('utf8')
        ''' 
        Modif du 30.05.2023, pas d'encodage utf-8
        '''
        device_Id =  str(self.DeviceID.split(':')[1])
        logging.debug('device_Id as str : ' + device_Id)
        return device_Id

    def log(self):
        logging.info(80 *'-')
        logging.info('Tv properties')
        logging.info(80 *'-')
        logging.info('\tCapabilities      : "{0}"'.format(self.Capabilities     ))
        logging.info('\tCountryCode       : "{0}"'.format(self.CountryCode      ))
        logging.info('\tDUID              : "{0}"'.format(self.DUID             ))
        logging.info('\tDeviceID          : "{0}"'.format(self.DeviceID         ))
        logging.info('\tDeviceName        : "{0}"'.format(self.DeviceName       ))
        logging.info('\tDialURI           : "{0}"'.format(self.DialURI          ))
        logging.info('\tFirmwareVersion   : "{0}"'.format(self.FirmwareVersion  ))
        logging.info('\tIP                : "{0}"'.format(self.IP               ))
        logging.info('\tModel             : "{0}"'.format(self.Model            ))
        logging.info('\tModelDescription  : "{0}"'.format(self.ModelDescription ))
        logging.info('\tModelName         : "{0}"'.format(self.ModelName        ))
        logging.info('\tNetworkType       : "{0}"'.format(self.NetworkType      ))
        logging.info('\tResolution        : "{0}"'.format(self.Resolution       ))
        logging.info('\tSSID              : "{0}"'.format(self.SSID             ))
        logging.info('\tServiceURI        : "{0}"'.format(self.ServiceURI       ))
        logging.info('\tSmartHubAgreement : "{0}"'.format(self.SmartHubAgreement))
        logging.info(80 *'-')
