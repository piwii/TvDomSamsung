<?php
    if (! isConnect ( 'admin' )) {
    	throw new Exception ( '{{401 - Accès non autorisé}}' );
    }
    
    $plugin         = plugin::byId ( 'TvDomSamsung' );
    sendVarToJS ( 'eqType', 'TvDomSamsung' );
    $eqLogics 		= eqLogic::byType ( 'TvDomSamsung' );
    // infos daemon
    sendVarToJs('daemon_ip',    config::byKey('samsung_daemon_ip', 'TvDomSamsung'));
    sendVarToJs('daemon_port',  config::byKey('samsung_daemon_port','TvDomSamsung'));
    sendVarToJs('__class__',  __CLASS__);
?>

<style>
.tv_image {
	position: relative;
	float: left; /* optional */
}

.tv_image .tv_label_couleur {
	position: absolute;
	top: 5px;
	/* in conjunction with left property, decides the text position */
	left: 5px;
}
</style>

<div class="row row-overflow">
	<div class="col-lg-2 col-md-3 col-sm-4">
		<div class="bs-sidebar">
			<ul id="ul_eqLogic" class="nav nav-list bs-sidenav">
				<li>
					<a class="btn btn-default eqLogicAction" 
						style="width: 100%; margin-top: 5px; margin-bottom: 5px;"
						data-action="addLegacy"><i class="fa fa-plus-circle"></i> {{Ajouter Legacy Tv-1}}</a>
				</li>
				<li>
					<a class="btn btn-default eqLogicAction" 
						style="width: 100%; margin-top: 5px; margin-bottom: 5px;"
						data-action="addTizen"><i class="fa fa-plus-circle"></i> {{Ajouter Tizen Tv-1}}</a>
				</li>
				<li class="filter" style="margin-bottom: 5px;"><input
					class="filter form-control input-sm" placeholder="{{Rechercher}}"
					style="width: 100%" /></li>
                <?php
					foreach ( $eqLogics as $eqLogic ) {
						$opacity = ($eqLogic->getIsEnable ()) ? '' : jeedom::getConfiguration ( 'eqLogic:style:noactive' );
						echo '<li class="cursor li_eqLogic" data-eqLogic_id="' . $eqLogic->getId () . '" style="' . $opacity . '"><a>' . $eqLogic->getHumanName ( true ) . '</a></li>';
					}
				?>
           </ul>
		</div>
	</div>

	<div class="col-lg-10 col-md-9 col-sm-8 eqLogicThumbnailDisplay"
		style="border-left: solid 1px #EEE; padding-left: 25px;">
		<legend>
			<i class="icon loisir-two28"></i> {{Mes TvDomSamsung}}
		</legend>
		<div class="eqLogicThumbnailContainer">
			<div class="cursor eqLogicAction" data-action="addLegacy"
				style="text-align: center; background-color: #ffffff; height: 200px; margin-bottom: 10px; padding: 5px; border-radius: 2px; width: 160px; margin-left: 10px;">
				<i class="fa fa-plus-circle" style="font-size: 7em; color: #94ca02;"></i>
				<br> <span
					style="font-size: 1.1em; position: relative; top: 23px; word-break: break-all; white-space: pre-wrap; word-wrap: break-word; color: #94ca02">{{Ajouter}} Legacy Tv</span>
			</div>
			<div class="cursor eqLogicAction" data-action="addTizen"
				style="text-align: center; background-color: #ffffff; height: 200px; margin-bottom: 10px; padding: 5px; border-radius: 2px; width: 160px; margin-left: 10px;">
				<i class="fa fa-plus-circle" style="font-size: 7em; color: #94ca02;"></i>
				<br> <span
					style="font-size: 1.1em; position: relative; top: 23px; word-break: break-all; white-space: pre-wrap; word-wrap: break-word; color: #94ca02">{{Ajouter}} Tizen Tv</span>
			</div>
    		<?php
				foreach ( $eqLogics as $eqLogic ) {
					$opacity = ($eqLogic->getIsEnable ()) ? '' : jeedom::getConfiguration ( 'eqLogic:style:noactive' );
					echo '<div class="eqLogicDisplayCard cursor" data-eqLogic_id="' . $eqLogic->getId () . '" style="text-align: center; background-color : #ffffff; height : 200px;margin-bottom : 10px;padding : 5px;border-radius: 2px;width : 160px;margin-left : 10px;' . $opacity . '" >';
					echo '<img src="' . $plugin->getPathImgIcon () . '" height="105" width="95" />';
					echo "<br>";
					echo '<span style="font-size : 1.1em;position:relative; top : 15px;word-break: break-all;white-space: pre-wrap;word-wrap: break-word;">' . $eqLogic->getHumanName ( true, true ) . '</span>';
					echo '</div>';
				}
			?>
</div>
	</div>

	<div class="col-lg-10 col-md-9 col-sm-8 eqLogic"
		style="border-left: solid 1px #EEE; padding-left: 25px; display: none;">
		<a class="btn btn-success eqLogicAction pull-right" data-action="save"><i
			class="fa fa-check-circle"></i> {{Sauvegarder}}</a> 
		<a
			class="btn btn-danger eqLogicAction pull-right" data-action="remove"><i
			class="fa fa-minus-circle"></i> {{Supprimer}}</a> <a
			class="btn btn-default eqLogicAction pull-right"
			data-action="configure"><i class="fa fa-cogs"></i> {{Configuration avancée}}</a> <a class="btn btn-default eqLogicAction pull-right"
			data-action="copy"><i class="fa fa-files-o"></i> {{Dupliquer}}</a> <a
			class="btn btn-default pull-right" id="bt_importEqLogic"><i
			class="fa fa-share"></i> {{Importer équipement}}</a>
		<ul class="nav nav-tabs" role="tablist">
			<li role="presentation"><a href="#" class="eqLogicAction"
				aria-controls="home" role="tab" data-toggle="tab"
				data-action="returnToThumbnailDisplay"><i
					class="fa fa-arrow-circle-left"></i></a></li>
			<li role="presentation" class="active"><a href="#eqlogictab"
				aria-controls="home" role="tab" data-toggle="tab"><i
					class="fa fa-tachometer"></i> {{Equipement}}</a></li>
			<li role="presentation"><a href="#commandtab" aria-controls="profile"
				role="tab" data-toggle="tab"><i class="fa fa-list-alt"></i>
					{{Commandes}}</a></li>
		</ul>
		<div class="tab-content"
			style="height: calc(100% - 50px); overflow: auto; overflow-x: hidden;">
			<div role="tabpanel" class="tab-pane active" id="eqlogictab">
				<br />
				<form class="form-horizontal">
					<fieldset>
						<div class="form-group">
							<label class="col-sm-2 control-label">{{Nom de l'équipement}}</label>
							<div class="col-sm-3">
								<input type="text" class="eqLogicAttr form-control"
									data-l1key="id" style="display: none;" /> <input type="text"
									class="eqLogicAttr form-control" data-l1key="name"
									placeholder="{{Nom de l'équipement}}" />
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">{{Objet parent}}</label>
							<div class="col-sm-3">
								<select class="form-control eqLogicAttr" data-l1key="object_id">
									<option value="">{{Aucun}}</option>
                            		<?php
										foreach ( jeeObject::all () as $object ) {
											echo '<option value="' . $object->getId () . '">' . $object->getName () . '</option>';
										}
									?>
                       			</select>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label">{{Catégorie}}</label>
							<div class="col-sm-8">
                    <?php
						foreach ( jeedom::getConfiguration ( 'eqLogic:category' ) as $key => $value ) {
							echo '<label class="checkbox-inline">';
							echo '<input type="checkbox" class="eqLogicAttr" data-l1key="category" data-l2key="' . $key . '" />' . $value ['name'];
							echo '</label>';
						}
					?>
               </div>
						</div>
						<div class="form-group">
							<label class="col-sm-2 control-label"></label>
							<div class="col-sm-9">
								<label class="checkbox-inline"><input type="checkbox"
									class="eqLogicAttr" data-l1key="isEnable" checked />{{Activer}}</label>
								<label class="checkbox-inline"><input type="checkbox"
									class="eqLogicAttr" data-l1key="isVisible" checked />{{Visible}}</label>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">{{Modèle TV}}</label>
							<div class="col-sm-3">
								<input type="text"
									class="eqLogicAttr configuration form-control"
									data-l1key="configuration" data-l2key="modele_tv"
									placeholder="modele_tv"  readonly
									id="modele_tv" />
							</div>
						</div>

						<div class="form-group" id="id_sub_modele_tv_group">
							<label class="col-sm-3 control-label">{{Série}}</label>
							<div class="col-sm-3">
								<select id="id_sel_sub_modele" class="form-control eqLogicAttr" data-l1key="configuration" data-l2key="sub_modele_tv">
    							</select>
    						</div>
						</div>
						<div class="form-group" id="id_sub_modele_delay">
								<label class="col-sm-3 control-label">{{Délai TV Samsung Modèle K}}</label>
								<div class="col-sm-3">
									<input type="text" class="eqLogicAttr configuration"
										data-l1key="configuration" data-l2key="sub_modele_tv_delay"
										placeholder="délai" /> {{en millisecondes (500-1000)}}
								</div>
						</div>
						
						<div class="form-group">
							<label class="col-sm-3 control-label">{{Adresse IP TV}}</label>
							<div class="col-sm-3">
								<input type="text"
									class="eqLogicAttr configuration form-control"
									data-l1key="configuration" data-l2key="ip_tv"
									placeholder="ip_tv" />
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">{{Port TV}}</label>
							<div class="col-sm-3">
								<input type="text" id="id_port_tv"
									class="eqLogicAttr configuration form-control"
									data-l1key="configuration" data-l2key="port_tv"
									placeholder="port_tv" />
							</div>
						</div>

						<div class="form-group" id="ssl_tv">
							<label class="col-sm-3 control-label">{{SSL}}</label>
							<div class="col-sm-3">
								<input type="checkbox"
									class="eqLogicAttr configuration"
									data-l1key="configuration" data-l2key="ssl_tv"
									placeholder="ssl_tv" />
							</div>
						</div>
						<div class="form-group" id="wol_tv">
								<label class="col-sm-3 control-label">{{WOL}}</label>
								<div class="col-sm-8" >
									<input type="checkbox" id="chk_wol_tv"
										class="eqLogicAttr configuration" data-l1key="configuration"
										data-l2key="wol_tv" placeholder="wol_tv" />
										&nbsp;
									<input type="radio" id="radio_wol_direct" name="wol_type"
										class="eqLogicAttr configuration" data-l1key="configuration"
										data-l2key="wol_tv_direct" placeholder="wol_tv_direct" />
										<label id="lbl_wol_direct" for="radio_wol_direct">Direct</label>
										&nbsp;
									<label id="lbl_broadcast_ip_direct">IP</label>
									<input type="text" id="wol_broadcast_ip_direct" 
										class="eqLogicAttr configuration" data-l1key="configuration"
										data-l2key="wol_broadcast_ip_direct" placeholder="192.168.1.255" style="width:130px" />
										
									<input type="radio" id="radio_wol_broadcast" name="wol_type"
										class="eqLogicAttr configuration" data-l1key="configuration"
										data-l2key="wol_tv_broadcast" placeholder="wol_tv_broadcast" />
										<label id="lbl_wol_broadcast" for="radio_wol_broadcast">Broadcast</label>

									<label id="lbl_broadcast_subnet" for="wol_broadcast_subnet">Subnet</label>
									<input type="text" id="wol_broadcast_subnet" 
										class="eqLogicAttr configuration" data-l1key="configuration"
										data-l2key="wol_broadcast_subnet" placeholder="255.255.255.0" style="width:130px" />
								</div>		
								
						</div>
						<div class="form-group" id="adresse_mac_tv">
								<label class="col-sm-3 control-label">{{Adresse mac TV}}</label>
								<div class="col-sm-3">
									<input type="text"
										class="eqLogicAttr configuration form-control"
										data-l1key="configuration" data-l2key="adresse_mac_tv"
										placeholder="10:EA:BC:24:7F:0A" />
								</div>
						</div>
						<div class="form-group" id="id_app_tv_group"> 
							<label class="col-sm-3 control-label">{{Application TV}}</label> 
							<div class="col-sm-3">
								<input type="text"
								id="app_tv"
								class="eqLogicAttr configuration form-control"
								data-l1key="configuration" data-l2key="app_tv"
								placeholder="app_tv" />
							</div>
						</div>
						
						<div class="form-group">
							<label class="col-sm-3 control-label">{{Fond d'écran}}</label>
							<div class="col-sm-5">
								<table>
									<tr>
										<td><select id="sel_background_image"
											class="eqLogicAttr configuration form-control"
											data-l1key="configuration" data-l2key="fond_ecran">
            			                <?php
											$files = scandir ( dirname(__FILE__) . '/../modal/images/background' );
											foreach ( $files as $file ) {
												if (0 === strpos($file, '.')) {
													continue;
												}
												echo '<option value="' . $file . '">' . $file . '</option>';
											}
										?>
                        			</select></td>
										<td width="20px"></td>
										<td>
											<table border='1'>
												<tr>
													<td>
														<div class="tv_image">
															<img id='id_show_background'
																src='./plugins/TvDomSamsung/desktop/modal/images/background/default.gif'
																width='32' height='32' />
															<div class="tv_label_couleur">
																<p>test</p>
															</div>
														</div>
													</td>
												</tr>
											</table>
										</td>
									</tr>
								</table>
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">{{Couleur label}}</label>
							<div class="col-sm-3">
								<input id='couleur_label_tv' type="text"
									class="eqLogicAttr configuration form-control"
									data-l1key="configuration" data-l2key="couleur_label_tv"
									placeholder="couleur_label_tv" />
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">{{Temps de latence en ms}}</label>
							<div class="col-sm-3">
								<input id='scenario_tps_pause' type="text"
									class="eqLogicAttr configuration form-control"
									data-l1key="configuration" data-l2key="scenario_tps_pause"
									placeholder="100"
									title='{{Délai pour les touches non numériques, compris entre 0 et 2000 ms. Utilisé par un scénario}}' />
							</div>
						</div>
						<div class="form-group">
							<label class="col-sm-3 control-label">{{Temps de latence (NUM)}}</label>
							<div class="col-sm-3">
								<input id='scenario_tps_pause_num' type="text"
									class="eqLogicAttr configuration form-control"
									data-l1key="configuration" data-l2key="scenario_tps_pause_num"
									placeholder="500"
									title='{{Délai pour les touches numériques, compris entre 0 et 2000 ms. Utilisé par un scénario.}}' />
							</div>
						</div>
					</fieldset>
				</form>

			</div>
			<div role="tabpanel" class="tab-pane" id="commandtab">
				<table id="table_cmd" class="table table-bordered table-condensed">
					<thead>
						<tr>
							<th style="width: 50px;">#</th>
							<th style="width: 230px;">{{Nom}}</th>
							<th style="width: 110px;">{{Info}}</th>
							<th>{{Action}}</th>
						</tr>
					</thead>
					<tbody>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<?php include_file('desktop', 	'TvDomSamsung', 	'js', 'TvDomSamsung'); ?>
<?php include_file('core', 		'plugin.template', 	'js'); ?>
