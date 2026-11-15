import sys

from   lib.utils.smartJHLogger      import * # pylint: disable=unused-import

import lib.connexion.configuration  as configuration
import lib.smarterror               as smartError
import lib.tcphandler               as TCP_Handler

if __name__ == "__main__":

    version     = 'V.1.G on 05/23/2023 @ 12:00 '
    log_dir     = configuration.Configuration.getPath() + '/logs/'
    
    initialize_logger(log_dir, 'INFO', 'standalone')

    # init configuration
    try:
        configuration = configuration.Configuration.load()
    except smartError.ConfigurationError as _e:
        print (_e.message)
        sys.exit()

    logging.getLogger().setLevel(configuration.log_level)

    logging.info('*' + 80 *'-')
    logging.info('smartJHDaemon [' + version + '] Initialisation daemon ...')
    logging.info('*' + 80 *'-')

    logging.info('smartJHDaemon starting ... @' + configuration.ip_server + ':' + str(configuration.port_server))
    
    # Init the TCP server object, bind it to the localhost on port_server
    tcp_server = TCP_Handler.TcpServer( (configuration.ip_server, configuration.port_server), TCP_Handler.Handler_TCPServer, configuration )
    logging.info('smartJHDaemon [' + version + '] listening on port ' + str(configuration.port_server))
    configuration.log('paramètres au démarrage')
    
    # Activate the TCP server.
    # To abort the TCP server, press Ctrl-C.
    tcp_server.serve_forever()

    logging.info('*' + 80 *'-')
    logging.info('server shutdown')
    logging.info('*' + 80 *'-')
