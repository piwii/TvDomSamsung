
<?php

/*
 * This file is part of Jeedom.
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
require_once dirname(__FILE__) . '/../../../core/php/core.inc.php';
include_file('core', 'Logger', 'class', 'TvDomSamsung');

function TvDomSamsung_install()
{
    Logger::info('Install plugin (en fait activer), #count TvDomSamnsung ' . count(eqLogic::byType('TvDomSamsung')));
    initPlugin();
}

function TvDomSamsung_update()
{
    Logger::info('Update plugin (depuis market ou archive), #count TvDomSamnsung ' . count(eqLogic::byType('TvDomSamsung')));
    initPlugin();
    /*
     *
     * Traitement tous �quipements
     *
     */
    foreach (eqLogic::byType('TvDomSamsung') as $eqLogic) {
        Logger::debug('1');
        // pour les anciens modèles ajouter modele_tv si absent!
        if ($eqLogic->getConfiguration('modele_tv') === '') {
            Logger::info("Ajout modèle TV ('legacy') sur " . $eqLogic->getName());
            $eqLogic->setConfiguration('modele_tv', 'legacy');
            $eqLogic->save();
        } else if ($eqLogic->getConfiguration('modele_tv') === 'tizen') {
            if ($eqLogic->getConfiguration('app_tv') === '') {
                Logger::info("Ajout app_tv  sur " . $eqLogic->getName());
                $eqLogic->setConfiguration('app_tv', $eqLogic->getConfiguration('app_tv', 'jeedom.tizen.app.samsung'));
                $eqLogic->save();
            }
        }

        Logger::debug('1-1');
        if ($eqLogic->getConfiguration('sub_modele_tv') === '') {
            Logger::info("Ajout sub_modele_tv  sur " . $eqLogic->getName());
            $eqLogic->setConfiguration('sub_modele_tv', $eqLogic->getConfiguration('sub_modele_tv', 0));
            $eqLogic->save();
        }

        // ajout commande off si absente ! // v1.0.L
        Logger::debug('v1.0.l -> ajout commande off');
        $_cmd = $eqLogic->getCmd(null, 'off');
        if (! is_object($_cmd)) {
            Logger::info("Ajout cmd SendKey sur " . $eqLogic->getName());
            $_cmd = new TvDomSamsungCmd();
            $_cmd->setLogicalId('off');
            $_cmd->setIsVisible(0);
            $_cmd->setName('off');
            $_cmd->setOrder(4);
            $_cmd->setType('action');
            $_cmd->setSubType('other');
            $_cmd->seteqType('TvDomSamsung');
            $_cmd->setEqLogic_id($eqLogic->getId());
            $_cmd->save();
        }
        
        // wol_direct ? v1.0.l
        Logger::debug('v1.0.l -> maj à jour wol mode');
        Logger::debug('v1.0.l -> modele tizen '  . $eqLogic->getConfiguration('modele_tv') . ' TvName ' . $eqLogic->getName());
        
        if ($eqLogic->getConfiguration('modele_tv') === 'tizen') {
            Logger::debug('v1.0.l -> is wol on ? '  . $eqLogic->getConfiguration('wol_tv', 0));
            if ($eqLogic->getConfiguration('wol_tv', '0') === '1' ) { // WOL is on
                // test si broadcast présent
                Logger::debug('v1.0.l -> wol_tv_broadcast présent ? '  . $eqLogic->getConfiguration('wol_tv_broadcast', '0'));
                if($eqLogic->getConfiguration('wol_tv_broadcast', '0') === '0'){
                    // positionner wol -> direct
                    Logger::debug('wol_direct forçage direct = 1');
                    $eqLogic->setConfiguration('wol_tv_direct', '1');
                    $eqLogic->save();
                }
            }
        }
        // ajout commande SendKey si absente !
        Logger::debug('1-3');
        $_cmd = $eqLogic->getCmd(null, 'sendkey');
        if (! is_object($_cmd)) {
            Logger::info("Ajout cmd SendKey sur " . $eqLogic->getName());
            $_cmd = new TvDomSamsungCmd();
            $_cmd->setLogicalId('sendkey');
            $_cmd->setIsVisible(0);
            $_cmd->setName('SendKey');
            $_cmd->setOrder(4);
            $_cmd->setType('action');
            $_cmd->setSubType('slider');
            $_cmd->seteqType('TvDomSamsung');
            $_cmd->setEqLogic_id($eqLogic->getId());
            $_cmd->save();
        }
        
        // ajout commande auth si absente !
        Logger::debug('1-4');
        $_cmd = $eqLogic->getCmd(null, 'auth');
        if (! is_object($_cmd)) {
            Logger::info("Ajout cmd Auth sur " . $eqLogic->getName());
            $_cmd = new TvDomSamsungCmd();
            $_cmd->setLogicalId('auth');
            $_cmd->setIsVisible(0);
            $_cmd->setName('Auth');
            $_cmd->setOrder(5);
            $_cmd->setType('action');
            $_cmd->setSubType('other');
            $_cmd->seteqType('TvDomSamsung');
            $_cmd->setEqLogic_id($eqLogic->getId());
            $_cmd->save();
        }

        // v1.0.i ajout temps de latence
        Logger::debug('v1.0.i');
        if (config::byKey('samsung_daemon_tps_pause', 'TvDomSamsung') !== '') {
            Logger::info("init latence from config::key " . config::byKey('samsung_daemon_tps_pause', 'TvDomSamsung'));
            $eqLogic->setConfiguration('scenario_tps_pause', config::byKey('samsung_daemon_tps_pause', 'TvDomSamsung'));
            $eqLogic->setConfiguration('scenario_tps_pause_num', config::byKey('samsung_daemon_tps_pause', 'TvDomSamsung'));
            $eqLogic->save();
        } else {
            Logger::info("init latence 50/200 " . $eqLogic->getName());
            $eqLogic->setConfiguration('scenario_tps_pause', 50);
            $eqLogic->setConfiguration('scenario_tps_pause_num', 500);
            $eqLogic->save();
        }
        
        // wol_direct ? v1.0.m
        Logger::debug('v1.0.m -> maj à jour wol ip direct');
        Logger::debug('v1.0.m -> modele tizen '  . $eqLogic->getConfiguration('modele_tv') . ' TvName ' . $eqLogic->getName());
        
        if ($eqLogic->getConfiguration('modele_tv') === 'tizen') {
            Logger::debug('v1.0.m -> forecer ip direct � "" ');
            $eqLogic->setConfiguration('wol_broadcast_ip_direct', '');
            $eqLogic->save();
        }
    }
    // remove unused key
    config::remove('samsung_daemon_tps_pause', 'TvDomSamsung');
}

function TvDomSamsung_remove()
{
    Logger::info('Remove (en fait action désactiver le  plugin, #count TvDomSamnsung ' . count(eqLogic::byType('TvDomSamsung')));
}

function presetKey($_key_id, $_key_value)
{
    if (config::byKey($_key_id, 'TvDomSamsung') === '') {
        Logger::info('plugin install :', 'set ' . $_key_id . '=' . $_key_value);
        config::save($_key_id, $_key_value, 'TvDomSamsung');
    }
}

function initPlugin()
{
    presetKey('samsung_daemon_ip', 'localhost');
    presetKey('samsung_daemon_tps_pause', 500);
    
    // forcer le daemon à 0, non modèle J par défaut
    Logger::info('preset daemon actif');
    presetKey('samsung_daemon_actif', 0); // par défaut non modèle J

    // forcer la gestion des dépendances à inactif
    //presetKey('dependancyAutoMode', 0);
    config::save('dependancyAutoMode', 0, 'TvDomSamsung');

    // forcer le mode auto du demon
    //presetKey('deamonAutoMode', 0);
    config::save('deamonAutoMode', 0, 'TvDomSamsung');

    
    
    $_dir = dirname(__FILE__) . '/../resources/smartJHDaemon/logs';
    if (! file_exists($_dir)) {
        mkdir($_dir);
    }

    $_cmd = system::getCmdSudo() . ' chmod 777 -R ' . $_dir;
    exec($_cmd);

    $_cmd = system::getCmdSudo() . ' chown www-data:www-data -R ' . $_dir;
    exec($_cmd);

    $_conf_file = dirname(__FILE__) . '/../resources/smartJHDaemon/smartJHDaemon.conf';
    $_cmd = system::getCmdSudo() . ' chmod 777 -R ' . $_conf_file;
    exec($_cmd);
}
?>
