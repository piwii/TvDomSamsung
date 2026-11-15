from aenum import Enum
 
class SocketConnectionStatus(Enum):
    CONNECTED, DISCONNECTED, CONNECTING, ERROR, INITIALIZED = 1,2,3,4,5
