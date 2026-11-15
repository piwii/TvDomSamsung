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
if (! isConnect()) {
    throw new Exception('401 -{{Accès non autorisé}}');
}

require_once dirname(__FILE__) . '/../../../../core/php/core.inc.php';

sendVarToJs('eqLogic_id', init('id'));

/* @var eqLogic eqLogic */
// récupere params du eqLogic
$eqLogic = eqLogic::byId(init('id'));

sendVarToJs('tv_size', $eqLogic->getConfiguration('size_tv')); // format d'affichage telecommande : mini | normal
sendVarToJs('fond_ecran', $eqLogic->getConfiguration('fond_ecran'));
sendVarToJs('couleur_label_tv', $eqLogic->getConfiguration('couleur_label_tv'));

// ~sendvar2Js tvparametres
echo '<script>' . PHP_EOL;
echo '     var eqLogicId_' . init('id')    . ' = ' . init('id') .  PHP_EOL;
//echo '  console.log("telecommande.php -> parametres_tv" + '  . "parametresTv_" . init('id') .');' . PHP_EOL; 
echo '  var md_modal_curseurs = "#md_modal_curseurs_' . init('id') . '";' . PHP_EOL;
echo '  var md_modal_pairing  = "#md_modal_pairing_' . init('id') . '";' . PHP_EOL;
echo '  var class_telecommande_keys    = "#telecommande_keys_' . init('id') . ' img";' . PHP_EOL;
echo '  var class_telecommande_keys_td = "#telecommande_keys_' . init('id') . ' td";' . PHP_EOL;
// echo ' var canal_tv = ".canal_tv_' . init('id') . '";' . PHP_EOL;
echo '  var chaines_tv_page_prec = ".chaines_tv_page_prec_' . init('id') . '";' . PHP_EOL;
echo '  var chaines_tv_page_suiv = ".chaines_tv_page_suiv_' . init('id') . '";' . PHP_EOL;
echo '  var page_1    = "#page_1_' . init('id') . '";' . PHP_EOL;
echo '  var page_2    = "#page_2_' . init('id') . '";' . PHP_EOL;
echo '  var page_3    = "#page_3_' . init('id') . '";' . PHP_EOL;
echo '  var page_4    = "#page_4_' . init('id') . '";' . PHP_EOL;
echo '</script>' . PHP_EOL;
?>
<script>
// Include CSS file
function addCSS(filename){
 var head = document.getElementsByTagName('head')[0];
 var style  = document.createElement('link');
 style.href = filename;
 style.type = 'text/css';
 style.rel  = 'stylesheet';
 head.append(style);
 
}
</script>

<script>
	var macro_record_on = false;
	var macro_sequence  = '';

	var btn_record 		= true;
	var btn_stop 		= false;
	var btn_save 		= false;
	
	var dlg_curseurs 	= false;
	var dlg_pairing 	= false;
	
<?php
$TvParametres = $eqLogic->getTvParametres();
if ($TvParametres->isLegacyTv()) {
    echo 'var id_auth 		= "#id_auth_' . init('id') . '";' . PHP_EOL;
} else {
    echo 'var id_auth 		= "";' . PHP_EOL;
}
if ($TvParametres->isTizenTvModeleJ()) {
    echo 'var id_pair 		= "#id_pair_' . init('id') . '";' . PHP_EOL;
} else {
    echo 'var id_pair 		= "";' . PHP_EOL;
}
echo "console.log('button auth is : ' + id_auth);" . PHP_EOL;
echo "console.log('button pair is : ' + id_pair);" . PHP_EOL;
?>
	/* inclure feuille de style pour PC|Tablette|Smartphone */
	if (window.screen.width < 600) {
		addCSS('./plugins/TvDomSamsung/desktop/modal/css/modal_telecommande_smartphone.css');
	} else {
		addCSS('./plugins/TvDomSamsung/desktop/modal/css/modal_telecommande.css');
	}
	
</script>

<div id="main_panel_telecommande" class="container">
				
        <?php
        
            if($TvParametres->isLegacytv()) {
                echo '<img id="id_auth_' .init('id')
                     . '" style="position: absolute; top: 10px; right: 6px; width:16px;height:16px;"'
                     . ' title="Authentification" src="plugins/TvDomSamsung/desktop/modal/images/authentification.png">';
            }
            if($TvParametres->isTizenTvModeleJ()) {
                echo '<img id="id_pair_' .init('id')
                    . '" style="position: absolute; top: 10px; right: 6px; width:16px;height:16px;"'
                    . ' title="Appairage" src="plugins/TvDomSamsung/desktop/modal/images/authentification.png">';
            }
            
        ?>
		<ul class="nav nav-pills">
			<li><a href="#panel_1_<?php echo init('id')?>"
				data-toggle="tab">Pavé</a></li>
			<li class="active"><a href="#panel_2_<?php echo init('id')?>"
				data-toggle="tab">TNT</a></li>
			<li><a href="#panel_3_<?php echo init('id')?>"
				data-toggle="tab">Cmds</a></li>
			<!-- 
			<li><a href="#panel_4_<?php echo init('id')?>"
				data-toggle="tab">Macros</a></li>
				-->
		</ul>

		<div class="tab-content clearfix" id='telecommande_keys_<?php echo init('id') ?>'>
			<div class="tab-pane" id="panel_1_<?php echo init('id') ?>">
				<table id='table_panel_1' class='panel'>
					<tr>
						<td class='pad'><img alt="" class="tele_key"
						<?php
						    if ($eqLogic->getConfiguration('modele_tv') === 'legacy') {
						        echo "id='KEY_POWEROFF'";
						    } else {
						      	echo "id='KEY_POWER'";
    						}
    					?>
						src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_power.png">
						</td>
						<td class='pad'></td>
						<td class='pad'></td>
						<td class='pad'><img alt="" class="tele_cmd" id='KEY_SOURCE'
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_source.png"></td>
					</tr>
					<tr>
						<td class='pad'><img alt="" id='KEY_1' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_1.png"></td>
						<td class='pad'><img alt="" id='KEY_2' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_2.png"></td>
						<td class='pad'><img alt="" id='KEY_3' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_3.png"></td>
						<td class='pad'><img alt="" id='KEY_VOLUP' class="tele_cmd"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_volume_plus.png"></td>
					</tr>
					<tr>
						<td class='pad'><img alt="" id='KEY_4' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_4.png"></td>
						<td class='pad'><img alt="" id='KEY_5' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_5.png"></td>
						<td class='pad'><img alt="" id='KEY_6' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_6.png"></td>
						<td class='pad'><img alt="" id='KEY_VOLDOWN' class="tele_cmd"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_volume_moins.png"></td>
					</tr>
					<tr>
						<td class='pad'><img alt="" id='KEY_7' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_7.png"></td>
						<td class='pad'><img alt="" id='KEY_8' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_8.png"></td>
						<td class='pad'><img alt="" id='KEY_9' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_9.png"></td>
						<td class='pad'><img alt="" id='KEY_CHUP' class="tele_cmd"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_next_ch.png"></td>
					</tr>
					<tr>
						<td class='pad'><img alt="" id='KEY_MUTE' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_mute.png"></td>
						<td class='pad'><img alt="" id='KEY_0' class="tele_key"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_0.png"></td>
						<td class='pad'><img alt="" id='KEY_PRECH' class="tele_cmd"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_pre_ch.png"></td>
						<td class='pad'><img alt="" id='KEY_CHDOWN' class="tele_cmd"
							src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_prev_ch.png"></td>
					</tr>
				</table>
			</div>

 			<div class="tab-pane active" <?php echo 'id="panel_2_' . init('id') . '"'?>> 
 				<table id='table_panel_2' class='panel_tnt'> 
 					<tr> 
 						<td class='chaines_tv_page_prec'>&nbsp;</td> 
 						<td >
							<table id='page_1_<?php echo init('id')?>' class="chaines_tv"> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/1_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/2_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/3_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/4_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/5_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/6_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/7_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/8_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/9_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								
 							</table> 

 							<table id='page_2_<?php echo init('id')?>' class="chaines_tv"> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/10_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/11_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/12_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/13_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/14_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/15_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/16_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/17_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/18_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 							</table> 
							<table id='page_3_<?php echo init('id')?>' class="chaines_tv"> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/19_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/20_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/21_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/22_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/23_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/24_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								<tr> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/25_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/26_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/27_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 							</table> 
 							<table id='page_4_<?php echo init('id')?>' class="chaines_tv"> 
 								<tr height="33%"> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/41_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/42_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/43_tv.png" 
 										class='canal_tv' /></td> 
 								</tr> 
 								<tr height="33%"> 
 									<td class='td_canal_tv'><img 
 										src="plugins/TvDomSamsung/desktop/modal/images/logo_tv/45_tv.png" 
 										class='canal_tv' /></td> 
 									<td class='td_canal_tv'></td> 
 									<td class='td_canal_tv'></td> 
 								</tr> 
 								<tr height="34%"> 
 									<td class='td_canal_tv'></td> 
 									<td class='td_canal_tv'></td> 
 									<td class='td_canal_tv'></td> 
 								</tr> 
 							</table> 
 						</td> 
 						<td class='chaines_tv_page_suiv'></td> 
 					</tr> 
 				</table> 
 			</div> 

			<div class="tab-pane" <?php echo 'id="panel_3_' . init('id') . '"'?>>
				<table id='table_panel_3' class='panel'>
					<tbody>
					<tr>
						<td style="background-color: black">
							<table style="width:100%">
								<tr>
									<td class='pad'  align='center'><img alt="" class='tele_cmd' id='KEY_MENU'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_menu.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_W_LINK'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_smart_hub.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_GUIDE'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_guide.png"></td>
								</tr>

								<tr>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_TOOLS'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_tools.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_TV'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_tv.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_INFO'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_infos.png"></td>
								</tr>
								<tr>
									<td class='pad'  align='center'><img alt="" class="tele_cmd"
										id='KEY_CONVERGENCE'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_internet.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_ESAVING'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_eco.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_AD'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_ad-subt.png"></td>
								</tr>
								<tr>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_SLEEP'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_veille.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_HOME'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_home.png"></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd"
										id='KEY_PIP_ONOFF'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_pip.png"></td>
								</tr>
								<tr>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_RETURN'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_return.png"></td>
									<td class='pad'  align='center'></td>
									<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_EXIT'
										src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_exit.png"></td>
								</tr>
							</table>
							</td>
					</tr>
					<tr>
						<td style="background-color: black">
						<table style="width:100%">
														<tr>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_RED'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_a.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_GREEN'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_b.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_YELLOW'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_c.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_BLUE'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_d.png"></td>
														</tr>
														<tr>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_TOPMENU'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_e-manual.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd"
																id='KEY_PANNEL_CHDOWN'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_3d.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_REC'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_rec.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_STOP'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_stop.png"></td>
														</tr>
														<tr>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_REWIND'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_rewind.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_PLAY'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_read.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_PAUSE'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_pause.png"></td>
															<td class='pad'  align='center'><img alt="" class="tele_cmd" id='KEY_FF'
																src="plugins/TvDomSamsung/desktop/modal/images/smg_bt_forward.png"></td>
														</tr>
							</table>
						</td>
					</tr>
				</table>
			</div>
<!--
			<div class="tab-pane" id="panel_4_<?php echo init('id') ?>">
						<table id='table_panel_4' class='panel'>
						 <tr><td>
							<div class='header'>
								<table width="100%" border='0' style="color: white; padding: 5px">
								<!-- Combo pour sélectionner macro existante ... -->
								<!--  bouton play 	-->
								<!--  bouton record -->
								<!--  bouton stop 	-->
								<!--  bouton save -->
								<!--  bouton nom macro -->
								<!--  indiquer dans le titre enreg en cours -->
								<thead>
									<tr>
										<th class="pad color" align="center">{{Macro}}</th>
									</tr>
								</thead>
								<tbody></tbody>
							</table>
						</div>
						<div class='body'
							style='height: 560px; overflow: auto; display: block'>
							<table width="100%" border='0' style="color: white; padding: 5px"
								id='table_macros'>
								<tbody></tbody>
							</table>
						</div>
					 </td></tr></table>				
		</div>
-->
</div>
<!-- sert à ouvrir une boite de dlg modal -->
<?php
echo '<div id="md_modal_curseurs_' . init('id') . '"/>';
echo '<div id="md_modal_pairing_' . init('id') . '"/>';
?>
</div>

<script>

$("#md_modal_tv_<?php echo init('id')?>").attr("class", "ui-dialog-content");

$('#id_auth_<?php echo init('id') ?>').click(function(e){
//	authentifier(parametresTv_<?php echo init('id') ?>);
	authentifier(eqLogicId_<?php echo init('id') ?>);
});

$(class_telecommande_keys).click(function(e){
	if($(this).attr("class") == 'canal_tv') return;
	if($(this).attr("class") == 'canal_tv') return;
//	teleButtonClick(e, $(this), parametresTv_<?php echo init('id') ?>);
	teleButtonClick(e, $(this), eqLogicId_<?php echo init('id') ?>);
	
});

$('.canal_tv').on('click', function (event) {

	var src 		 = $(this).attr('src')
    var tokens 		 = src.split('/');
    var canal_number = tokens[tokens.length - 1].split('_')[0];
    
	key = '';

	if(canal_number.length == 1) {
		key = 'KEY_' + canal_number;
	} else if(canal_number.length == 2) {
		key  =  'KEY_' + canal_number.substring(0,1);
		key += ' | '
		key +=  'KEY_' + canal_number.substring(1);
	} else {
		return;
	}

	key += ' | KEY_ENTER'
		
    console.log('canal_number#:' + canal_number);
    console.log('key:' + key);

//    sendKeyToTv(key, parametresTv_<?php echo init('id') ?>);
    sendKeyToTv(key, eqLogicId_<?php echo init('id') ?>);
});
</script>

<?php
include_file('desktop', 'TvDomSamsung.telecommande', 'js', 'TvDomSamsung');
include_file('desktop', 'TvDomSamsung.commons', 'js', 'TvDomSamsung');
?>
