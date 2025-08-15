$(function(){
	$('#frmcuenta_contable').validate({
		rules: {
			codigo_cuenta_contable: {required: true},
			nombre_cuenta_contable: {required: true},
			descripcion_cuenta_contable: {required: true},
			vigencia_cuenta_contable: {required: true},
	},
		messages: {
			codigo_cuenta_contable:" Debe indicar codigo_cuenta_contable",
			nombre_cuenta_contable:" Debe indicar nombre_cuenta_contable",
			descripcion_cuenta_contable:" Debe indicar descripcion_cuenta_contable",
			vigencia_cuenta_contable:" Debe indicar vigencia_cuenta_contable",
			}
	});
	$('#btnAgregarcuenta_contable').on('click',function(){
		$('#btnGuardarcuenta_contable').text('Guardar');
		$('#btnGuardarcuenta_contable').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmcuenta_contable').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmcuenta_contable').on('submit',function(){
			return false;
	});
	$('#btnGuardarcuenta_contable').on('click',function(){
		if($('#frmcuenta_contable').valid()==false)
		{
			return false;
		}
		$('#btnGuardarcuenta_contable').text('Guardando...');
		$('#btnGuardarcuenta_contable').attr('disabled','disabled');
		var frm = $('#frmcuenta_contable').serialize();
		$.ajax({
			type:'POST',
			url:'php/cuenta_contable.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmcuenta_contable').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardarcuenta_contable').text('Guardar');
					$('#btnGuardarcuenta_contable').removeAttr('disabled');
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
tabla= $('#cuenta_contable-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/cuenta_contable.php',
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
			url:'php/cuenta_contable.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#cuenta_contable-grd').DataTable().ajax.reload();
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
			url:'php/cuenta_contable.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#codigo_cuenta_contable').val(response.res[0].codigo_cuenta_contable);
					$('#nombre_cuenta_contable').val(response.res[0].nombre_cuenta_contable);
					$('#descripcion_cuenta_contable').val(response.res[0].descripcion_cuenta_contable);
					$('#vigencia_cuenta_contable').val(response.res[0].vigencia_cuenta_contable);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalcuenta_contable').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

