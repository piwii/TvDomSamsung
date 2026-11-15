<?php

/* This file is part of Jeedom.
 *
 * Jeedom is free software: you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * Jeedom is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along with Jeedom. If not, see <http://www.gnu.org/licenses/>.
 */


try {

    require_once dirname(__FILE__) . '/../../../../core/php/core.inc.php';

	include_file('core', 'Logger',  'class', 'TvDomSamsung');

    /*****
     *
     *
     *
     * Commande ajax pour envoyer une commande au TV Samsung
     *
     *
     *
     *
     */
 	if (init('action') == 'sendKey') {
 		
 		$_cmd = cmd::byEqLogicIdCmdName(init('eqLogicId'), 'SendKey');
 		if(!is_object($_cmd)){
 		    Logger::debug('ajax send keys', '$_cmd not found');
 		    ajax::error('KO', 'commande sendKey absente !');
 		} else {
 		    $communicationStatus = new CommunicationStatus(true, null, '');
 		    $_cmd->execCmd(array('slider'=> init('touche')));
 		    ajax::success(Utils::o2a($communicationStatus));
 		}
 		
 	} 
 	/*****
     *
     *
     *
     * Commande ajax pour envoyer une demande d'autorisation TV Samsung
     *
     *
     *
     *
     */
 	if (init('action') == 'auth') {

 	    $_cmd = cmd::byEqLogicIdCmdName(init('eqLogicId'), 'Auth');
 	    if(!is_object($_cmd)){
 	        Logger::debug('ajax Auth', '$_cmd not found');
 	        ajax::error('KO', 'commande Auth absente !');
 	    } else {
 	        $communicationStatus = $_cmd->execCmd();
 	        Logger::debug('ajax Auth $communicationStatus -> ', $communicationStatus.toString() );
 	        ajax::success(Utils::o2a($communicationStatus));
 	    }
 	}    
 	
 	/******
 	 * 
 	 * 
 	 * 
 	 * 
 	 * Commandes scpécifiques aux modèles SmartTv : J ou H
 	 * 
 	 *
 	 * 
 	 * 
 	 */
 	if(init('action') == 'showPinPageOnTv') {
 	    
 	    include_file('core', 'Telecommande/Connectors/TvDomSamsung.TvConnector',  'class', 'TvDomSamsung');
 	    $communicationStatus = ConnectorImpl_Tizen_Modeles_J::showPinPageOnTv();
 	    ajax::success(json_encode($communicationStatus));
 	}
 	
 	if(init('action') == 'pairTv')
 	{
 	    include_file('core', 'Telecommande/Connectors/TvDomSamsung.TvConnector',  'class', 'TvDomSamsung');
 	    Logger::debug('module ajax', 'showPinpageOntv , params TV, pinCode : ' . init('pinCode'));
 	    
 	    $communicationStatus = ConnectorImpl_Tizen_Modeles_J::pairTv(init('pinCode'));
 	    ajax::success(json_encode($communicationStatus));
    }
    
    if(init('action') == 'setDaemonInfos')
    {
         //Logger::debug('module ajax', 'setDaemonInfos, params TV ' . init('ipServer') . ' ' . init('portServer'));
         $_file = __DIR__ . '/../../resources/smartJHDaemon/smartJHDaemon.conf';
        
         $_conf_json = file_get_contents($_file);

         $_parametres                   = json_decode($_conf_json, true);
         
         $_parametres['ip_server']      = init('ipServer');
         $_parametres['port_server']    = intval(init('portServer'));
         $_parametres['http_timeOut']   = intval(init('http_timeOut'));
         $_parametres['cnx_timeOut']    = intval(init('cnx_timeOut'));
         $_parametres['log_level']      = init('log_level');
         
         file_put_contents($_file, json_encode($_parametres));
        
        ajax::success('OK');
    }

    throw new Exception(__('Aucune methode correspondante à ', __FILE__) . init('action'));

    /*     * *********Catch exeption*************** */
} catch (Exception $e) {
	Logger::error( __('module ajax', __FILE__) . ' ' . $e->getLine() . ' ' .  $e->getMessage());
    ajax::error(displayExeption($e), $e->getCode());
}
?>