/***
 * 
 * 
 * capture des clics / images
 * 
 * 
 */
function teleButtonClick(e, button_img, eqLogicId)
{
	e.stopPropagation();
	
    var source	= button_img.attr('src');
    var key		= button_img.attr('id');

    if(macro_record_on == true)
	{
    	if(macro_sequence != '')
		{
			macro_sequence += '|';
		}
    	
		_duree  = 0;
		_now 	= new Date().getTime();
		
    	if(!(typeof _previousTime === 'undefined'))
		{
			_duree 	= _now -  _previousTime;
		}
    	macro_sequence += key + '~' + _duree;
	}

    make_image_flash(button_img);
    sendKeyToTv(key, eqLogicId);
    //console.log('teleButonClick , params -> ' + parametresTv);
	_previousTime = new Date().getTime();
}

/**
 * 
 * 
 *  Flash des boutons
 * 
 */
 
function make_image_flash(img)
{
	var count	 = 4;
	var interval = window.setInterval(blink, 100);
	
	function blink ()
	{
	    if(img.css('visibility')  == 'hidden'){
	    	img.css('visibility','visible');
	    }else{
	    	img.css('visibility','hidden');
	    }
	    count--;
	    if(count == 0) clearInterval(interval);
	}
}

/***
 * 
 * 
 * Module communictaion Ajx -> Tv
 * 
 * @param key
 * 
 * 
 * 
 */
function sendKeyToTv(key, eqLogicId) {
	//console.log('sendKeyToTv , params : ' + JSON.stringify(parametresTv));
	$.ajax({
		type : "POST",
		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
		data : {
			action 	   : "sendKey",
			touche 	   : key,
			eqLogicId  : eqLogicId
		},
		dataType : 'json',
		error : function(request, status, error) {
			handleAjaxError(request, status, error);
		},
		success : function(data) {
			//
			// Test code retour ajax
			//
			//console.log('retour send key ' +  JSON.stringify(data));
			
			if (data.state != 'ok') {
				$('#div_alert').showAlert({
					message : 'ajax::sendKeyToTv() ,' + data.result,
					level : 'danger'
				});
	
				return;
			}
			
			try {
				
				if(data.result.status != 0)
				{
					$('#div_alert').showAlert(	
							{message : '{{Erreur de communication Tv}} : '	
							  + data.result.socket_err_code	
							  + ' '
							  + data.result.socket_err_message , level : 'info'});
					
				} else {
					if(data.result.commande_type == 'daemon_cmd') {
						if(data.result.commande_message != null && data.result.commande_message.status != 'OK') {
							$('#div_alert').showAlert(	
									{message : '{{Erreur de communication Tv}} : '	
									  + data.result.commande_message.message , level : 'danger'});
						}
					}
				}
				} catch (exception) {
					$('#div_alert').showAlert(	{message : '{{Erreur script dans sendKeyToTv()}} : '	+ exception, level : 'danger'});
				}
		}
	});
}

//function createMacroFile(fichier, macro_commande) {
//	
//	$.ajax({
//		type : "POST",
//		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
//		data : {
//			action : "macroCreateFile",
//			fichier : fichier,
//			macro_commande  : macro_commande,
//		},
//		dataType : 'json',
//		error : function(request, status, error) {
//			handleAjaxError(request, status, error);
//		},
//		success : function(data) {
//			//
//			// Test code retour ajax
//			//
//			if (data.state != 'ok') {
//				$('#div_alert').showAlert({	message : 'ajax::macroCreateFile() ,' + data.result,level : 'danger'});
//				return;
//			} else {
//				$('#div_alert').showAlert({	message : '{{Sauvegarde effectuée}}' ,level : 'success'});
//			}
//		}
//	});
//}

//function getMacro(fichier)
//{
//	$.ajax({
//		type : "POST",
//		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
//		data : {
//			action : "macroGet",
//			fichier : fichier
//		},
//		dataType : 'json',
//		error : function(request, status, error) {
//			handleAjaxError(request, status, error);
//		},
//		success : function(data) {
//			//
//			// Test code retour ajax
//			//
//			
//			if (data.state != 'ok') {
//				$('#div_alert').showAlert({	message : 'ajax::macroGet() ,' + data.result,level : 'danger'});
//				return '';
//			}
//			
//			if(data.result[0] == 'OK')
//			{
//				commandes = data.result[2].split('|');
//				
//				str  = 'PAUSE  |  KEY \r\n';
//				str += '______________\r\n';
//				
//				for(i = 0; i < commandes.length;i++)
//				{
//					token = commandes[i].split('~');
//					var pause = token[1];
//					str += pause.lpad('0', 5) + '   ' + token[0] + "\r\n"; 
//				}
//				//alert(str);
//			
//			} else {
//				alert('{{Erreur dans le fichier de commande près de}} ' + data.result[1] + '\r\n'+ '\r\n' + data.result[2]);
//			}
//			
//			
//			
//		}
//	});
//}
//
////pads left
//String.prototype.lpad = function(padString, length) {
//	var str = this;
//    while (str.length < length)
//        str = padString + str;
//    return str;
//}
//
//function execMacro(fichier)
//{
//	$.ajax({
//		type : "POST",
//		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
//		data : {
//			action  	: "macroExec",
//			fichier 	: fichier,
//			parametres  : parametresTv
////			ip_tv   	: tv_ip_addr,
////			port_tv 	: tv_port,
////			app_tv  	: tv_app,
////			modele_tv   : modele_tv
//		},
//		dataType : 'json',
//		error : function(request, status, error) {
//			handleAjaxError(request, status, error);
//		},
//		success : function(data) {
//			//
//			// Test code retour ajax
//			//
//			if (data.state != 'ok') {
//				$('#div_alert').showAlert({	message : 'ajax::macroGet() ,' + data.result,level : 'danger'});
//				return;
//			}
//		}
//	});
//}
//
//function deleteMacro(fichier)
//{
//	$.ajax({
//		type : "POST",
//		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
//		data : {
//			action : "macroDelete",
//			fichier : fichier
//		},
//		dataType : 'json',
//		error : function(request, status, error) {
//			handleAjaxError(request, status, error);
//		},
//		success : function(data) {
//
//			if (data.state != 'ok') {
//				$('#div_alert').showAlert({	message : 'ajax::macroGet() ,' + data.result,level : 'danger'});
//				return;
//			} else {
//				$('#div_alert').showAlert({	message : '{{Suppression réalisée}}',level : 'success'});
//			}
//		}
//	});
//}

//function getAllMacros() {
//	
//	$.ajax({
//		type : "POST",
//		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
//		data : {
//			action : "macroGetAll"
//		},
//		dataType : 'json',
//		error : function(request, status, error) {
//			handleAjaxError(request, status, error);
//		},
//		success : function(data) {
//			//
//			// Test code retour ajax
//			//
//			if (data.state != 'ok') {
//				$('#div_alert').showAlert({	message : 'ajax::macroCreateFile() ,' + data.result,level : 'danger'});
//				return;
//			} 
//			
//			macros = json_decode(data.result);
//			
//			try {
//				
//				//$('#table_macros').find('tr:first()').remove();
//				$('#table_macros > tbody').html('');
//				//
//				// Liste des scenarios
//				//
//				htmlRow  = '';
//				for(i = 0; i < macros.length; i++)
//				{
//		 			htmlRow += '<tr>';
//		 			htmlRow += '	<td class="macro color macro_name" align="right">' + macros[i] + '</td>';
//		 			htmlRow += '	<td class="macro color" align="center">'
//		 			     + '<a class="btn btn-success"><i class="fa"></i>Exéc.</a>'
//		    			   + '</td>';
//		 			htmlRow += '	<td class="macro color" align="center">'
////		 			     + '<a class="btn btn-danger"><i class="fa fa-minus-circle"></i>Suppr.</a>'
//		 			     + '<a class="btn btn-danger"><i class="fa"></i>Suppr.</a>'
//		  		         + '</td>';
//		 			htmlRow += '	<td class="macro color" align="center">'
//		 			     + '<a class="btn btn-success"><i class="fa"></i>Voir</a>'
//		 			    + '</td>';
//		    		htmlRow += '</tr>';
//				}
//
//				$('#table_macros').append(htmlRow);
//				$('#table_macros').trigger("update", [ true ]);
//				
//				$("#table_macros td").each(function () {
//					$(this).css('color', couleur_label_tv);
//				});
//				
//				$("#telecommande_keys a").click(function(e){
//				
//					e.stopPropagation();
//					
//					fichier = $(this).parent().siblings(":first").text();
//					
//					switch($(this).text())
//					{
//						case 'Exéc.':
//							execMacro(fichier);
//							break;
//							
//						case 'Suppr.' :
//							if (confirm('{{Confirmer la suppression}}')) {
//								deleteMacro(fichier);
//								$(this).parent().parent().remove();
//							} 
//							break;
//
//						case 'Voir' :
//							getMacro (fichier);
//							break;
//					}
//				});
//				
//			} catch (exception) {
//				$('#div_alert').showAlert(	{message : '{{Erreur de script dans displayScenarios()}} : '	+ exception, level : 'danger'});
//			}
//		}
//	});
//}

