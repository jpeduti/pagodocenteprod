$(function(){

	$('#clave').on("keypress", function(e) {
        /* ENTER PRESSED*/
        if (e.keyCode == 13) {
            /* FOCUS ELEMENT */
            $('#btnIngreso').click();
            return false;
        }
    });
    $('#frmCambio').on('submit',function(){
			return false;
	});
	$('#btnCambio').on('click',function(){
		var clave = $('#clave_nueva').val();
		var clave_repite = $('#clave_repite').val();
		if(clave!=clave_repite){
			alert("Las claves no coinciden.");
			return false;
		}
		$('#btnCambio').text('Guardando...');
		$('#btnCambio').attr('disabled','disabled');
		var frm = $('#frmCambio').serialize();
		$.ajax({
			type:'POST',
			url:'php/ingreso.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmCambio').trigger('reset');
					alert("Clave cambiada");
					$('#btnCambio').text('Guardar');
					$('#btnCambio').removeAttr('disabled');
					
				}
				else
				{
					alert("Error al cambiar clave.");
					$('#frmCambio').trigger('reset');
					$('#btnCambio').text('Guardar');
					$('#btnCambio').removeAttr('disabled');
				}
			}
		});
	});
	$('#btnIngreso').on('click',function(){
		if($('#usuario').val()=='')
		{
			return false;
		}
		if($('#clave').val()=='')
		{
			return false;
		}
		var usuario = $('#usuario').val();
		var clave= $('#clave').val();

		$('#btnIngreso').text('Ingresando...');
		$('#btnIngreso').attr('disabled','disabled');
		var frm = $('#frmLogin').serialize();
		$.ajax({
			type:'POST',
			url:'php/ingreso.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					location.href='index.php';
				}
				else
				{
					//$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
					alert("Usuario / Clave erroneos.")
					$('#btnIngreso').text('Ingresar');
					$('#btnIngreso').removeAttr('disabled');
				}
			}
		});
	});
	//window.setInterval("obtenerAlertas()",(60000*5)); // cada 5 min
});


