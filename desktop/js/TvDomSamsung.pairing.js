$(document).ready(function() {
	// change color
	$("#id_result").val();
	$("#id_result").hide();
	$('#id_grp_pair').hide();
	$("#id_bt_pair").css("background-color", "red");
	$("#id_err_retry").hide();
	$("#id_close").hide();
});

$('#id_codePin').on(
		'propertychange change click keyup input paste blur',
		function() {

			$("#id_bt_pair").attr("disabled", true);

			$("#id_bt_pair").css("background-color", "red");
			$("#id_bt_pair").css("color", 			 "white");

			var value = $('#id_codePin').val();
			if (value.length != 4)			return;
			if (isNaN(value))				return;

			$("#id_bt_pair").css("background-color", "green");
			$("#id_bt_pair").removeAttr("disabled");
			$("#id_result").val('Cliquer sur le bouton \'appairer Tv\' pour démarrer le processus d\'appairage.');

		});

$('#id_bt_show_pinpage').click(function(e) {

	$('#id_grp_pin').hide();
	$("#id_result").val(showPinPageOnTv());
	$('#id_grp_pair').show();
	$("#id_bt_pair").attr("disabled", true);
	$("#id_result").val('Entrer le code Pin affiché sur la Tv.');
	$("#id_result").show();

});

$("#id_bt_pair").click(function(e) {

	$("#id_result").val('Patience !\n\n Processus d\'appairage en cours ...');
	console.log('call pairTv');
	pairTv();
});

$("#id_err_retry").click(function(e) {

	$("#id_result").val('Patience !\n\n Processus d\'appairage en cours ...');

	$("#id_result").val();
	$("#id_result").hide();
	$('#id_grp_pair').hide();
	$('#id_grp_pin').show();
	$("#id_bt_pair").css("background-color", "red");
	$("#id_err_retry").hide();
	//$("#id_result").css("background-color", "white");

});

$("#id_close").click(function(e) {
	$(md_modal_pairing).dialog('close');
});


function showPinPageOnTv() {
	$.ajax({
		type : "POST",
		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
		data : { action : "showPinPageOnTv" },
		dataType : 'json',
		error : function(request, status, error) {
			console.log('error');
			handleAjaxError(request, status, error);
		},
		success : function(data) {
			try {
				console.log(JSON.stringify(data))
				if (data.state != 'ok') {
					$("#id_result").val(data.result);
					$("#id_result").show();
				}
				if (data.state == 'ok') {
					var result = JSON.parse(data.result);
					if (result.status == 0) { // ok ...
						if (result.commande_type == 'daemon_cmd') {
							console.log(result.commande_message);
							var daemon_message = JSON
									.parse(result.commande_message);
							if (daemon_message.status == 'KO') {
								$("#id_result").val(
										'Erreur :\n' + daemon_message.message);
								//$("#id_result").css("background-color", "red");
								$('#id_grp_pair').hide();
								$('#id_err_retry').show();
							}
						}

					} else {
						$("#id_result").val('Erreur :\n' + result.commande_type + '\n'
												+ result.socket_err_code + ':'
												+ result.socket_err_message);
						//$("#id_result").css("background-color", "red");
						$('#id_grp_pair').hide();
						$('#id_err_retry').show();
					}
					$("#id_result").show();
				}
			} catch (error) {
				$("#id_result").val('Erreur :\n' + error);
				//$("#id_result").css("background-color", "red");
				$('#id_grp_pair').hide();
				$('#id_err_retry').show();
			}
		}
	});
}

function pairTv() {
	$.ajax({
		type : "POST",
		url : "plugins/TvDomSamsung/core/ajax/TvDomSamsung.ajax.php",
		data : { action : "pairTv", pinCode : $('#id_codePin').val() },
		dataType : 'json',
		error : function(request, status, error) {
			console.log('error');
			handleAjaxError(request, status, error);
		},
		success : function(data) {
			try {
				console.log(JSON.stringify(data))
				if (data.state != 'ok') {
					$("#id_result").val(data.result);
					$("#id_result").show();
				}
				if (data.state == 'ok') {
					var result = JSON.parse(data.result);
					if (result.status == 0) { // ok ...
						if (result.commande_type == 'daemon_cmd') {
							console.log(result.commande_message);
							var daemon_message = JSON
									.parse(result.commande_message);

							$('#id_grp_pair').hide();
							$("#id_result").css("color", "white");
							
							if (daemon_message.status == 'KO') {
								$("#id_result").val(
										'Erreur :\n' + daemon_message.message);
								//$("#id_result").css("background-color", "red");
								$('#id_err_retry').show();
							} else {
								$("#id_result").css("background-color", "green");
								$("#id_result").val("Appairage réussi !\n\nVous pouvez utiliser, maintenant, la télécommande du plugin pour envoyer des commandes.");
								$("#id_close").show();
							}
						}

					} else {
						$("#id_result").val('Erreur :\n' + result.commande_type + '\n'
												+ result.socket_err_code + ':'
												+ result.socket_err_message);
						//$("#id_result").css("background-color", "red");
						$('#id_grp_pair').hide();
						$('#id_err_retry').show();
					}
					$("#id_result").show();
				}
			} catch (error) {
				$("#id_result").val('Erreur :\n' + error);
				//$("#id_result").css("background-color", "red");
				$('#id_grp_pair').hide();
				$('#id_err_retry').show();
			}
		}
	});
}