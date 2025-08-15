$(function(){
	$('#frmceco_usuario').validate({
		rules: {
			id_ceco: {required: true},
			id_usuario: {required: true},
	},
		messages: {
			id_ceco:" Debe indicar id_ceco",
			id_usuario:" Debe indicar id_usuario",
			}
	});
	$('#btnAgregarceco_usuario').on('click',function(){
		$('#btnGuardarceco_usuario').text('Guardar');
		$('#btnGuardarceco_usuario').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmceco_usuario').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmceco_usuario').on('submit',function(){
			return false;
	});
	$('#btnGuardarceco_usuario').on('click',function(){
		if($('#frmceco_usuario').valid()==false)
		{
			return false;
		}
		$('#btnGuardarceco_usuario').text('Guardando...');
		$('#btnGuardarceco_usuario').attr('disabled','disabled');
		var frm = $('#frmceco_usuario').serialize();
		$.ajax({
			type:'POST',
			url:'php/ceco_usuario.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmceco_usuario').trigger('reset');
					tabla_ceco_usuario.ajax.reload();
					$('#btnGuardarceco_usuario').text('Guardar');
					$('#btnGuardarceco_usuario').removeAttr('disabled');
					$('.close').click();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
				}
			}
		});
	});
var tabla_ceco_usuario  ;
$(document).ready(function() {
tabla_ceco_usuario= $('#ceco_usuario-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		"bDestroy": true,
		'ajax': 'php/ceco_usuario.php',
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
			url:'php/ceco_usuario.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#ceco_usuario-grd').DataTable().ajax.reload();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
				}
			}
		});
	}
}
function eliminar_ceco_usuario(id){
	if(confirm('¿Esta seguro de eliminar este registro?')){
	$.ajax({
			type:'GET',
			url:'php/ceco_usuario.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#ceco_usuario-grd').DataTable().ajax.reload();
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
			url:'php/ceco_usuario.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#id_ceco').val(response.res[0].id_ceco);
					$('#id_usuario').val(response.res[0].id_usuario);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalceco_usuario').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}