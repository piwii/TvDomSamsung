class ErrorMessage:
   
    def __init__(self, errorMessage):
        self.message = errorMessage

class SmartTvError(Exception):
    
    def __init__(self, errorMessage):
        self.message = ErrorMessage(errorMessage)

class ConfigurationError(Exception):

    def __init__(self, errorMessage):
        self.message = 'Fatal error in smartJHDaemon.conf : {0}' .format(errorMessage)

class ConnexionError(Exception):

    def __init__(self, errorMessage):
        self.message = 'Tv connexion error : {0}' .format(errorMessage)

