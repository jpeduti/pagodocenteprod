$(function(){
	$('#frmpp_tipo_nomina').validate({
		rules: {
			tipo_nomina: {required: true},	},
		messages: {
			tipo_nomina:" Debe indicar tipo_nomina",			}
	});
	$('#btnAgregarpp_tipo_nomina').on('click',function(){
		$('#btnGuardarpp_tipo_nomina').text('Guardar');
		$('#btnGuardarpp_tipo_nomina').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmpp_tipo_nomina').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmpp_tipo_nomina').on('submit',function(){
			return false;
	});
	$('#btnGuardarpp_tipo_nomina').on('click',function(){
		if($('#frmpp_tipo_nomina').valid()==false)
		{
			return false;
		}
		$('#btnGuardarpp_tipo_nomina').text('Guardando...');
		$('#btnGuardarpp_tipo_nomina').attr('disabled','disabled');
		var frm = $('#frmpp_tipo_nomina').serialize();
		$.ajax({
			type:'POST',
			url:'php/pp_tipo_nomina.php',
			data:frm,
			success: function(data){
				try{
					response = JSON.parse(data);
					if(response.success)
					{
						$('#frmpp_tipo_nomina').trigger('reset');
						tabla.ajax.reload();
						$('#btnGuardarpp_tipo_nomina').text('Guardar');
						$('#btnGuardarpp_tipo_nomina').removeAttr('disabled');
						$('.close').click();
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
					}
				}catch(e){
					alert('Error : '+data);
					$('#btnGuardarpp_tipo_nomina').text('Guardar');
					$('#btnGuardarpp_tipo_nomina').removeAttr('disabled');
				}
			}
		});
	});
var tabla  ;
$(document).ready(function() {
tabla= $('#pp_tipo_nomina-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/pp_tipo_nomina.php',
		'language': {
			'sProcessing':     'Procesando...',
			'sLengthMenu':     'Mostrar _MENU_ registros',
			'sZeroRecords':    'No se encontraron resultados',
			'sEmptyTable':     'Ningún dato disponible en esta tabla',
			'sInfo':           'Mostrando registros del _START_ al _END_ de un total de _TOTAL_ registros',
			'sInfoEmpty':      'Mostrando registros del 0 al 0 de un total de 0 registros',
			'sInfoFiltered':   '(filtrado de un total de _MAX_ registros)',
			'sInfoPostFix':    '',
			'sSearch':         'Buscar:',
			'sUrl':            '',
			'sInfoThousands':  ',',
			'sLoadingRecords': 'Cargando...',
			'oPaginate': {
				'sFirst':    'Primero',
				'sLast':     'Último',
				'sNext':     'Siguiente',
				'sPrevious': 'Anterior'
			},
			'oAria': {
				'sSortAscending':  ': Activar para ordenar la columna de manera ascendente',
				'sSortDescending': ': Activar para ordenar la columna de manera descendente'
			}
		}
		} );
});
});
function eliminar(id){
	if(confirm('¿Esta seguro de eliminar este registro?')){
	$.ajax({
			type:'GET',
			url:'php/pp_tipo_nomina.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#pp_tipo_nomina-grd').DataTable().ajax.reload();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
				}
			}
		});
	}
}
function modificar(id){
	$.ajax({
			type:'GET',
			url:'php/pp_tipo_nomina.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#tipo_nomina').val(response.res[0].tipo_nomina);					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalpp_tipo_nomina').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

