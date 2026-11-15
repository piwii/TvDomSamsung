	
	$(document).ready(function () {
			
		$('#main_panel_telecommande img').each(function() {
	        if ( $(this).hasClass('tele_cmd') ) {
	            $(this).removeClass('tele_cmd').addClass('cmd_min');
	        } else if($(this).hasClass('tele_key')) {
	            $(this).removeClass('tele_key').addClass('key_min');
	        }
	    });
	 });
	
//	$('a').click(function() {
//			
//		if (this.id == 'id_tab_panel_5') {
//			getAllMacros();
//		}	
//	});


	$('#md_modal_tv').on('dialogclose', function(event) {
			if(dlg_curseurs == false) return;
			dlg_curseurs 	= false;
			$(md_modal_curseurs).dialog('close');
	});

	$(md_modal_curseurs).on('dialogclose', function(event) {
		dlg_curseurs = false;
	});

	$(class_telecommande_keys_td).click(function(e){
		
		// console.log('eqLogic_id ' + eqlogic_id);
		
		var class_ = $(this).attr("class");
		var type_  = $(this).is("td");
		
		if($(this).attr("class") == 'chaines_tv_page_prec') return;
		if($(this).attr("class") == 'chaines_tv_page_suiv') return;
		if($(this).attr("class") == 'td_canal_tv') 			return;
		if($(this).attr("class") == 'td_canal_tv') 			return;
		if($(this).attr("class") ==  undefined) 			return;

		var elta = $("#telecommande_keys_" + eqLogic_id + " div.tab-pane.active");
		var panel_id = elta[0].id;
		if(!panel_id.startsWith("panel_1") && !panel_id.startsWith("panel_3") )	return;
		
		/*
		console.log($("#tabs div.ui-tabs-panel[aria-hidden='false']").attr('class'));
		console.log('click tele keys dialog cursor open ? ' + dlg_curseurs);
		*/
    	 
		if (dlg_curseurs == true) {
			$(md_modal_curseurs).dialog('moveToTop');
			return;
		}
		//console.log('click tele keys dialog cursor open ?');
		dlg_curseurs = true;
				
		$(md_modal_curseurs).dialog({
			modal: true,
			autoOpen: false,
			title: 'Samsung Smart Tv', 
			width:	260, 
			height: 300,
			resizable: false,
			position: { my: "center center", at: "center center"},
			closeText : '',
			open: function (event, ui) {
			    $(md_modal_curseurs).css('overflow', 'hidden'); //this line does the actual hiding
	
			  },
			close: function (event, ui) {
				dlg_curseurs = false;
			  }
			});
	    	
			$(md_modal_curseurs).load('index.php?v=d&plugin=TvDomSamsung&modal=TvDomSamsung.modal.curseurs&id=' + eqLogic_id).dialog('open');
	});

	$(id_pair).click(function(e){
		
		//console.log('open pair modal !');
	 
		if (dlg_pairing == true) {
			$(md_modal_pairing).dialog('moveToTop');
			return;
		}

		dlg_pairing = true;
		$(md_modal_pairing).dialog({
			autoOpen: false,
			modal: true,
			title: 'Smart Tv Appairage', 
			width:	270, 
			height: 300,
			resizable: false,
			backgroundcolor: 'black',
			position: { my: "center center", at: "center center"},
			closeText : '',
			open: function (event, ui) {
				$(md_modal_pairing).css('overflow', 'hidden'); //this line does the actual hiding
			},
			close: function (event, ui) {
				dlg_pairing = false;
			}
		});
		
		$(md_modal_pairing).css('background-color', 'black');
		$(md_modal_pairing).css('color', 'white');
		$(md_modal_pairing).load('index.php?v=d&plugin=TvDomSamsung&modal=TvDomSamsung.modal.pairing').dialog('open');
		
	});

// demande auth via ajax
/***
 * 
 * 
 * Module communication Ajax -> Tv
 * 
 * 
 * 
 */

function authentifier(eqLogicId) {	
	$.ajax({
		type : "POST",
		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
		data : { action : "auth", eqLogicId : eqLogicId },
		dataType : 'json',
		error : function(request, status, error) {
			handleAjaxError(request, status, error);
		},
		success : function(data) {
			if (data.state != 'ok') {
				$('#div_alert').showAlert({
					message : 'ajax::auth() ,' + data.result,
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
				//console.log(JSON.stringify(data.result));
				$('#div_alert').showAlert(	
						{message : '{{autorisation accès Tv}} : '	
						  + data.result.auth_code	
						  + ' '
						  + data.result.commande_message, level : 'info'});
			}
			} catch (exception) {
				$('#div_alert').showAlert(	{message : '{{Erreur authentification()}} : '	+ exception, level : 'danger'});
			}
		}
	});
} 
 /*
  * 
  * pavé graphique chaines 
  */
 var index_page     = 1;
 var index_page_max = 4;

 show_page();
 
 $('.chaines_tv_page_prec').on('click', function (event) {
     if (index_page == 1) return;
     index_page--;
     show_page();
 });

 $('.chaines_tv_page_suiv').on('click', function (event) {
     if (index_page == index_page_max) return;
     index_page++;
     show_page();
 });

 function show_page()
 {
     if (index_page == 1) {
         $(page_1).css('visibility', '');
         $(page_2).css('visibility', 'hidden');
         $(page_3).css('visibility', 'hidden');
         $(page_4).css('visibility', 'hidden');
     } else if (index_page == 2) {
         $(page_1).css('visibility', 'hidden');
         $(page_2).css('visibility', '');
         $(page_3).css('visibility', 'hidden');
         $(page_4).css('visibility', 'hidden');
     } else if (index_page == 3) {
    	 $(page_1).css('visibility', 'hidden');
         $(page_2).css('visibility', 'hidden');
         $(page_3).css('visibility', '');
         $(page_4).css('visibility', 'hidden');
     } else  {
    	 $(page_1).css('visibility', 'hidden');
         $(page_2).css('visibility', 'hidden');
         $(page_3).css('visibility', 'hidden');
         $(page_4).css('visibility', '');
     }
 }