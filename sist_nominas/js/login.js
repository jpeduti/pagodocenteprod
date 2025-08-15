$(function(){

	$('#clave').on("keypress", function(e) {
        /* ENTER PRESSED*/
        if (e.keyCode == 13) {
            /* FOCUS ELEMENT */
            $('#btnIngreso').click();
            return false;
        }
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
		
		$.ajax({
			type:'POST',
			url:'php/ingreso_login.php',
			data:'u='+usuario+'&clave='+clave,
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


