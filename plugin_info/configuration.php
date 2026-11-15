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
include_file('core', 'authentification', 'php');
if (!isConnect()) {
	include_file('desktop', '404', 'php');
	die();
}
$_levels = array(
	'DEBUG',
	'INFO',
	'WARNING',
	'ERROR'
);

$_init_level = (config::byKey('samsung_daemon_log_level', 'TvDomSamsung') !== '') ? config::byKey('samsung_daemon_log_level', 'TvDomSamsung') : 'INFO';

?>
<form class="form-horizontal" id="configuration_tvdomsamsung">
	<fieldset>
		<div class="form-group">
			<label class="col-lg-4  control-label">{{Dimension télécommande (largeur|hauteur)}}</label>
			<div class="col-lg-2">
				<input id='telecommande_largeur_hauteur' type="text"
					class="eqLogicAttr configuration form-control configKey" data-l1key="telecommande_largeur_hauteur"
					placeholder="450|500"
					title="{{Permet de préciser les dimensions d'affichage de la télécommande (largeur|hauteur).}}" />
			</div>
			<div><b>Dimension pour PC ou tablette.</b></div>
		</div>

		<div class="form-group">
			<label class="col-lg-4 control-label">{{Dimension télécommande (largeur|hauteur)}}</label>
			<div class="col-lg-2">
				<input id='telecommande_smartphone_largeur_hauteur' type="text"
					class="eqLogicAttr configuration form-control configKey"
					data-l1key="telecommande_smartphone_largeur_hauteur" placeholder="290|400"
					title="{{Permet de préciser les dimensions d'affichage de la télécommande pour un smartphone (largeur|hauteur).}}" />
			</div>
			<div><b>Dimension pour smartphone.</b></div>
		</div>

		<div class="form-group">
			<label class="col-lg-4 control-label">{{Daemon actif (modèles J)}}</label>
			<div class="col-lg-2">
				<input type='checkbox' class="configKey form-control" id="id_daemon_actif" data-l1key="samsung_daemon_actif" placeholder="actif" />
			</div>
		</div>

		<div id='id_grp_daemon'>

			<div class="form-group">
				<label class="col-lg-4 control-label">{{Port Daemon}}</label>
				<div class="col-lg-2">
					<input class="configKey form-control" id="id_daemon_port" data-l1key="samsung_daemon_port" placeholder="9100" />
				</div>
			</div>

			<div class="form-group">
				<label class="col-lg-4 control-label">{{Connexion time out}}</label> en secondes ([5,10])
				<div class="col-lg-2">
					<input class="configKey form-control" id="id_daemon_cnx_time_out" data-l1key="samsung_daemon_cnx_time_out" placeholder="10" />
				</div>
			</div>

			<div class="form-group">
				<label class="col-lg-4 control-label">{{Http time out}}</label> en secondes ([1,10])
				<div class="col-lg-2">
					<input class="configKey form-control" id="id_daemon_http_time_out" data-l1key="samsung_daemon_http_time_out" placeholder="2" />
				</div>
			</div>
			<div class="form-group">
				<label class="col-lg-4 control-label">{{Niveau de Log }}</label>
				<div class="col-lg-2">
					<select id="id_sel_plugin_log_level" class="form-control configKey" data-l1key="samsung_daemon_log_level">
						<?php
						foreach ($_levels as $_level) {
							$_selected = '';
							if ($_init_level === $_level) {
								$_selected = ' selected="true" ';
							}
							echo '<option value="' . $_level . '"' . $_selected . '>' . ucfirst(strtolower($_level)) . '</option><br/>';
						}
						?>
					</select>
				</div>
			</div>
		</div>
	</fieldset>
</form>

<script>

	$('#id_daemon_actif').change(function () {

	//console.log("daemon actif changes");

	var $checkbox = $(this);
	if ($checkbox.prop('checked')) {
		$('#id_grp_daemon').show();
		$('#id_sel_plugin_log_level option[value=Info]').prop('selected', true);
		if ($('#id_sel_plugin_log_level').val() == undefined) {
			$('#id_sel_plugin_log_level option[value=INFO]').prop('selected', true);
		}

		$("#div_plugin_dependancy").parent().parent().parent().show();
		$("#div_plugin_deamon").parent().parent().parent().show();
		$('#div_configLog').find('[data-l1key="heartbeat::restartDeamon::TvDomSamsung"]').show();

		// show label et demon restart niveau log
		this_ = $('#div_configLog').find('[data-l1key="heartbeat::restartDeamon::TvDomSamsung"]').parent().parent().find('label')[1];
		$(this_).show();
	
	} else {

		$('#id_grp_daemon').hide();
		$('#id_daemon_port').val('');

		$("#div_plugin_dependancy").parent().parent().parent().hide();
		$("#div_plugin_deamon").parent().parent().parent().hide();

		// hide label et demon restart niveau log
		$('#div_configLog').find('[data-l1key="heartbeat::restartDeamon::TvDomSamsung"]').hide();
		$('#div_configLog').find('[data-l1key="heartbeat::restartDeamon::TvDomSamsung"]').prop('checked', false);
		this_ = $('#div_configLog').find('[data-l1key="heartbeat::restartDeamon::TvDomSamsung"]').parent().parent().find('label')[1];
		$(this_).hide();

		}
	});

	$("#bt_savePluginConfig").on('click', function (event) {

		// check dimension télécommandes ...
		if (!checkTelecommandeDimension('#telecommande_largeur_hauteur')) {
			event.stopImmediatePropagation();
			return;
		}

		if (!checkTelecommandeDimension('#telecommande_smartphone_largeur_hauteur')) {
			event.stopImmediatePropagation();
			return;
		}


		if (!$('#id_daemon_actif').prop('checked')) {
			return;
		}

		if (!checkPlage('#id_daemon_port', 'port daemon', 1000, 50000)) {
			event.stopImmediatePropagation();
			return;
		}

		if (!checkPlage('#id_daemon_cnx_time_out', 'Connexion time out', 5, 10)) {
			event.stopImmediatePropagation();
			return;
		}

		if (!checkPlage('#id_daemon_http_time_out', 'Http time out', 1, 10)) {
			event.stopImmediatePropagation();
			return;
		}
		/*
		* Pas d'erreur ==> sauvegarde saisie !
		*/
		$.ajax({
			type: "POST",
			url: "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
			data: {
				action: "setDaemonInfos",
				ipServer: 'localhost',
				portServer: $('#id_daemon_port').val(),
				cnx_timeOut: $('#id_daemon_cnx_time_out').val(),
				http_timeOut: $('#id_daemon_http_time_out').val(),
				log_level: $('#id_sel_plugin_log_level').val()
			},
			dataType: 'json',
			error: function (request, status, error) {
				console.log('error');
				handleAjaxError(request, status, error);
			},
			success: function (data) {
				try {
					console.log(JSON.stringify(data))
					if (data.state != 'ok') { }
				} catch (error) {
				}
			}
		});

		// 
		$("#div_plugin_dependancy").parent().parent().parent().show();
		$("#div_plugin_deamon").parent().parent().parent().show();

	});

	function checkTelecommandeDimension(id) {

		console.log('dim ->' + $(id).val());

		if ($(id).val() === '') {
			$('#div_alert').showAlert({
				message: '{{Erreur:  dimension télécommande non saisie! Configuraton non sauvegardée}}',
				level: 'danger'
			});
			$(id).focus();
			return false;
		}

		var dimensions = $(id).val().split('|');

		if (dimensions.length !== 2) {
			$('#div_alert').showAlert({
				message: '{{Erreur:  format de saisie incorrect doit être nnn|nnn! Configuraton non sauvegardée}}',
				level: 'danger'
			});
			$(id).focus();
			return false;
		}
		var largeur = dimensions[0].trim();
		if (largeur == '' | isNaN(largeur) | largeur <= 0) {
			$('#div_alert').showAlert({
				message: '{{Erreur:  format de saisie incorrect : largeur non numérique ou <= à 0! Configuraton non sauvegardée}}',
				level: 'danger'
			});
			$(id).focus();
			return false;
		}
		var longueur = dimensions[1].trim();

		if (longueur == '' | isNaN(longueur) | longueur <= 0) {
			$('#div_alert').showAlert({
				message: '{{Erreur:  format de saisie incorrect : longueur non numérique ou <= 0! Configuraton non sauvegardée}}',
				level: 'danger'
			});
			$(id).focus();
			return false;
		}

		return true;
	}

	function checkPlage(id, name, plage_min, plage_max) {

		if ($(id).val() === '') {
			event.stopImmediatePropagation();
			$('#div_alert').showAlert({
				message: 'Erreur: ' + name + ' non saisi! Configuraton non sauvegardée',
				level: 'danger'
			});
			$(id).focus();
			return false;
		}

		if ($(id).val() < plage_min || $(id).val() > plage_max) {
			event.stopImmediatePropagation();
			$('#div_alert').showAlert({
				message: 'Erreur: ' + name + ' non compris entre ' + plage_min + ' et ' + plage_max + '! Configuraton non sauvegardée',
				level: 'danger'
			});
			$(id).focus();
			return false;
		}
		return true;
	}

	$('#bt_savePluginConfig').each(function () {

		var
			elementData = jQuery._data(this),
			events = elementData.events;

		var onClickHandlers = events['click'];

		// Only one handler. Nothing to change.
		if (onClickHandlers.length == 1) {
			return;
		}

		onClickHandlers.splice(0, 0, onClickHandlers.pop());
	}); 
</script>