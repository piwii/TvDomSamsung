import logging
import os.path
from   logging.handlers import TimedRotatingFileHandler

def initialize_logger(output_dir, logger_level, service):   # service daemon | standalone
    
    logger = logging.getLogger()
    logger.setLevel(logger_level)

    if service == 'standalone':
        # create console handler and set level to info
        handler = logging.StreamHandler()
        #handler.setLevel(logger_level)
        formatter = logging.Formatter("%(asctime)s [%(threadName)-12.12s] [%(filename)s:%(lineno)s - %(funcName)20s() ] [%(levelname)-5.5s]  %(message)s")
        handler.setFormatter(formatter)
        logger.addHandler(handler)

    
    # create debug file handler and set level to debug
    handler     = TimedRotatingFileHandler(os.path.join(output_dir, "smartJHDaemon.log"), "H", 8, 6)
    #handler.setLevel(logger_level)
    formatter   = logging.Formatter("%(asctime)s [%(threadName)-12.12s] [%(filename)s:%(lineno)s - %(funcName)20s() ] [%(levelname)-5.5s]  %(message)s")
    handler.setFormatter(formatter)
    logger.addHandler(handler)