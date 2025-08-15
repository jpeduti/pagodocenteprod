$(function(){
	$('#frmpp_banco').validate({
		rules: {
			nombre_banco: {required: true},
			codigo_banco: {required: true},	},
		messages: {
			nombre_banco:" Debe indicar nombre_banco",
			codigo_banco:" Debe indicar codigo_banco",			}
	});
	$('#btnAgregarpp_banco').on('click',function(){
		$('#btnGuardarpp_banco').text('Guardar');
		$('#btnGuardarpp_banco').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmpp_banco').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmpp_banco').on('submit',function(){
			return false;
	});
	$('#btnGuardarpp_banco').on('click',function(){
		if($('#frmpp_banco').valid()==false)
		{
			return false;
		}
		$('#btnGuardarpp_banco').text('Guardando...');
		$('#btnGuardarpp_banco').attr('disabled','disabled');
		var frm = $('#frmpp_banco').serialize();
		$.ajax({
			type:'POST',
			url:'php/pp_banco.php',
			data:frm,
			success: function(data){
				try{
					response = JSON.parse(data);
					if(response.success)
					{
						$('#frmpp_banco').trigger('reset');
						tabla.ajax.reload();
						$('#btnGuardarpp_banco').text('Guardar');
						$('#btnGuardarpp_banco').removeAttr('disabled');
						$('.close').click();
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
					}
				}catch(e){
					alert('Error : '+data);
					$('#btnGuardarpp_banco').text('Guardar');
					$('#btnGuardarpp_banco').removeAttr('disabled');
				}
			}
		});
	});
var tabla  ;
$(document).ready(function() {
tabla= $('#pp_banco-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/pp_banco.php',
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
			url:'php/pp_banco.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#pp_banco-grd').DataTable().ajax.reload();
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
			url:'php/pp_banco.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#nombre_banco').val(response.res[0].nombre_banco);
					$('#codigo_banco').val(response.res[0].codigo_banco);					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalpp_banco').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

