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
?>
<link
	href='../../plugins/TvDomSamsung/desktop/modal/css/widgets_size.css' rel='stylesheet'>
<link
	href='../../plugins/TvDomSamsung/desktop/modal/css/modal_curseurs.css'	rel='stylesheet'>

<div style="background-color: black" align="center">
	<input type='button' id='id_err_retry' value='Ré-essayer' />
	<input type='button' id='id_close'     value='Fermer' />
	<div id='id_grp_pin' style='font-weight: bold'>
		Afficher la page de code Pin sur la TV ? <br> 
		<input type="button" value="OK" id="id_bt_show_pinpage" /> <br>
	</div>
	<div id='id_grp_pair' style='font-weight: bold'>
		pin code : <input type='text' id='id_codePin' style="width: 50px;"
			maxlength="4" /> <input type='button' id='id_bt_pair' value='appairer Tv' />
		<br> <br>
	</div>
	<textarea id="id_result" style="width: 220px; height: 150px; background-color: black; color:white; font-weight: bold"></textarea>
	

</div>


<?php
include_file('desktop', 'TvDomSamsung.pairing', 'js', 'TvDomSamsung');
?>
