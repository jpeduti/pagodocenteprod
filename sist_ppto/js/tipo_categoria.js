$(function(){
	$('#frmtipo_categoria').validate({
		rules: {
			nombre_tipo_categoria: {required: true},	},
		messages: {
			nombre_tipo_categoria:" Debe indicar nombre_tipo_categoria",			}
	});
	$('#btnAgregartipo_categoria').on('click',function(){
		$('#btnGuardartipo_categoria').text('Guardar');
		$('#btnGuardartipo_categoria').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmtipo_categoria').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmtipo_categoria').on('submit',function(){
			return false;
	});
	$('#btnGuardartipo_categoria').on('click',function(){
		if($('#frmtipo_categoria').valid()==false)
		{
			return false;
		}
		$('#btnGuardartipo_categoria').text('Guardando...');
		$('#btnGuardartipo_categoria').attr('disabled','disabled');
		var frm = $('#frmtipo_categoria').serialize();
		$.ajax({
			type:'POST',
			url:'php/tipo_categoria.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmtipo_categoria').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardartipo_categoria').text('Guardar');
					$('#btnGuardartipo_categoria').removeAttr('disabled');
					$('.close').click();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
				}
			}
		});
	});
var tabla  ;
$(document).ready(function() {
tabla= $('#tipo_categoria-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/tipo_categoria.php',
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
			url:'php/tipo_categoria.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#tipo_categoria-grd').DataTable().ajax.reload();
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
			url:'php/tipo_categoria.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#nombre_tipo_categoria').val(response.res[0].nombre_tipo_categoria);					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modaltipo_categoria').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

