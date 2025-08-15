$(function(){
	$('#frmtipo_presupuesto').validate({
		rules: {
			tipo_presupuesto: {required: true},	},
		messages: {
			tipo_presupuesto:" Debe indicar tipo_presupuesto",			}
	});
	$('#btnAgregartipo_presupuesto').on('click',function(){
		$('#btnGuardartipo_presupuesto').text('Guardar');
		$('#btnGuardartipo_presupuesto').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmtipo_presupuesto').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmtipo_presupuesto').on('submit',function(){
			return false;
	});
	$('#btnGuardartipo_presupuesto').on('click',function(){
		if($('#frmtipo_presupuesto').valid()==false)
		{
			return false;
		}
		$('#btnGuardartipo_presupuesto').text('Guardando...');
		$('#btnGuardartipo_presupuesto').attr('disabled','disabled');
		var frm = $('#frmtipo_presupuesto').serialize();
		$.ajax({
			type:'POST',
			url:'php/tipo_presupuesto.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmtipo_presupuesto').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardartipo_presupuesto').text('Guardar');
					$('#btnGuardartipo_presupuesto').removeAttr('disabled');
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
tabla= $('#tipo_presupuesto-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/tipo_presupuesto.php',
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
			url:'php/tipo_presupuesto.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#tipo_presupuesto-grd').DataTable().ajax.reload();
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
			url:'php/tipo_presupuesto.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#tipo_presupuesto').val(response.res[0].tipo_presupuesto);					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modaltipo_presupuesto').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

