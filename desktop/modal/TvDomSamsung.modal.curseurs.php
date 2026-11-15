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
 * but widthOUT ANY WARRANTY; widthout even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 *
 * You should have received a copy of the GNU General Public License
 * along width Jeedom. If not, see <http://www.gnu.org/licenses/>.
 */

	if (! isConnect ()) {
		throw new Exception ( '401 -{{Accès non autorisé}}' );
	}
	
	require_once dirname(__FILE__) . '/../../../../core/php/core.inc.php';
	
	// sendVarToJs ( 'eqLogic_id', init ( 'eqLogic_id' ) );
	$eqLogic = eqLogic::byId(init('id'));
	echo '<script>' . PHP_EOL;
	echo '     var eqLogicId_' . init('id')    . ' = ' .  PHP_EOL;
	
	echo '</script>' . PHP_EOL;
	
?>
<link href='../../plugins/TvDomSamsung/desktop/modal/css/widgets_size.css' rel='stylesheet'>
<link href='../../plugins/TvDomSamsung/desktop/modal/css/modal_curseurs.css' rel='stylesheet'>


	<div>
		<ul class="nav nav-tabs" role="tablist"> 
			<li role="presentation" class="active"><a href="#panel_curseurs" role="tab" data-toggle="tab"><span ><b>{{Curseurs}}</b></span></a></li> 
			<li role="presentation" 			  ><a href="#panel_macros" 	 role="tab" data-toggle="tab"><span ><b>{{Macros}}</b></span></a></li> 
		</ul> 
	</div> 
	
	<div class="tab-content"> 
		<div role="tabpanel" class="tab-pane active" id="panel_curseurs" > 
			<div id='telecommande_keys_cursors_<?php echo init('id') ?>'>
				<table width="100%" border='0' id='table_panel_2'> 
					<tr>
						<td class="pad" height='4px'></td>
					</tr>
				</table>
				<table width="100%" border="0" id='table_panel_2'> 
					<tr>
						<td></td>
						<td  align='center' ><img alt="" class="key_min" id='KEY_UP'  	src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_up.png" ></td>
						<td></td>
					</tr>
					<tr>
						<td align='right'><img 	alt="" class="key_min" id='KEY_LEFT'  	src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_left.png" ></td>
						<td align='center'><img alt="" class="key_min" id='KEY_ENTER'  	src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_enter.png" ></td>
						<td align='left'><img 	alt="" class="key_min" id='KEY_RIGHT'  	src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_right.png" ></td>
					</tr>
					<tr>
						<td height='11px'></td>
					</tr>	
					<tr>
						<td></td>
						<td class="bpad" align='center'><img alt="" class="key_min" id='KEY_DOWN'  	src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_down.png" ></td>
						<td></td>
					</tr>
				</table>
			</div>
		</div> 
			
		<div role="tabpanel" class="tab-pane" id="panel_macros" > 
			<table id='id_macro_commandes'>
				<tr>
					<td class="cmd_title" style='color:white'>{{Démarrer}}</td>	
					<td class="pad" align='right'><img class="cmd_min" title="{{Démarrer l'enregistrement}}" id='id_macro_start' src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_record.png" ></td>
				</tr>
				<tr>
					<td class="cmd_title" style='color:white'>{{Arrêter}}</td>
					<td class="cmd_title" class="pad" align='right'><img class="cmd_min" title="{{Arrêter l'enregistrement}}" id='id_macro_stop' src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_stop_disabled.png" ></td>
				</tr>
				<tr>
					<td class="cmd_title" style='color:white'>{{Sauvegarder}}</td>
					<td class="pad" align='right'><img class="cmd_min" title="{{Sauvegarder}}" id='id_macro_save' src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_save_disabled.png" ></td>
					<td><input class="macro_name" id="id_macro_filename" maxlength="8"></input> </td>
				</tr>
			</table>
		</div> 
	</div> 
<script>

$("#telecommande_keys_cursors_<?php echo init('id') ?> img").click(function(e){
//	teleButtonClick(e, $(this), parametresTv_<?php echo init('id') ?> );
	teleButtonClick(e, $(this), eqLogicId_<?php echo init('id') ?> );
});

</script>	

<?php 
//    include_file('desktop', 	'TvDomSamsung.curseurs', 	'js', 'TvDomSamsung');
  	include_file('desktop', 	'TvDomSamsung.commons', 	'js', 'TvDomSamsung'); 
?>
