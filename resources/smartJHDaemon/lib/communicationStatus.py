class CommunicationStatus:

    @staticmethod
    def errorMsg(status, message):
        return { "status": status , "message": message}
    @staticmethod
    def pinPageMsg(status, message):
        return { "status": status , "message": message}
    @staticmethod
    def enregistrerTvMsg(status, message):
        return { "status": status , "message": message}
    @staticmethod
    def pairMsg(status, message, aeskey, session_Id):
        return { "status": status , "message": message, 'aeskey' : aeskey , 'sessionId' : session_Id }
    @staticmethod
    def sendMsg(status, message, key):
        return { "status": status , "message": message, 'key' : key}
