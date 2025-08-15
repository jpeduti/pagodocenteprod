$(function(){
	$('#frmdescripcion').validate({
		rules: {
			id_descripcion: {required: true},
			nombre_descripcion: {required: true},

	},
		messages: {
			id_descripcion:" Debe indicar id_descripcion",
			nombre_descripcion:" Debe indicar nombre_descripcion",

			}
	});
	$(document).on('click','.chk_cuenta_contable',function(){
		
		var id_cuenta_contable = $(this).attr('data-id');
		var id_categoria = $('#id_categoria_cuenta_contable').val();
		$.ajax({
			type:'GET',
			url:'php/descripcion.php',
			data:'id_cuenta_contable='+id_cuenta_contable+'&id_categoria='+id_categoria,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					
					$('#cuenta_contable_categoria-grd').DataTable().ajax.reload();
					$('#cuenta_contable_categoria_asociada-grd').DataTable().ajax.reload();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
	});
	$('#btnAgregardescripcion').on('click',function(){
		$('#btnGuardardescripcion').text('Guardar');
		$('#btnGuardardescripcion').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmdescripcion').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmdescripcion').on('submit',function(){
			return false;
	});
	$('#btnGuardardescripcion').on('click',function(){
		if($('#frmdescripcion').valid()==false)
		{
			return false;
		}
		$('#btnGuardardescripcion').text('Guardando...');
		$('#btnGuardardescripcion').attr('disabled','disabled');
		var frm = $('#frmdescripcion').serialize();
		$.ajax({
			type:'POST',
			url:'php/descripcion.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmdescripcion').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardardescripcion').text('Guardar');
					$('#btnGuardardescripcion').removeAttr('disabled');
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
tabla= $('#descripcion-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/descripcion.php',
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
var id_categoria = $('#id_categoria_cuenta_contable').val();
cuenta_contable_categoria= $('#cuenta_contable_categoria-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/cuenta_contable_categoria.php?asociada=0&id_categoria=0',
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
cuenta_contable_categoria_asociada= $('#cuenta_contable_categoria_asociada-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/cuenta_contable_categoria.php?asociada=1&id_categoria=0',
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
function eliminar_categoria(id){
	if(confirm('¿Esta seguro de eliminar este registro?')){
	$.ajax({
			type:'GET',
			url:'php/descripcion.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#descripcion-grd').DataTable().ajax.reload();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
				}
			}
		});
	}
}
function modificar_categoria(id){
	$.ajax({
			type:'GET',
			url:'php/descripcion.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#id_descripcion').val(response.res[0].id_descripcion);
					$('#nombre_descripcion').val(response.res[0].nombre_descripcion);
					$('#tipo_categoria').val(response.res[0].tipo_categoria);
					$('#descripcion_descripcion').val(response.res[0].descripcion_descripcion);
					$('#vigencia_descripcion').val(response.res[0].vigencia_descripcion);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modaldescripcion').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}
function cuentas_contables(id,nombre){
	$('#id_categoria_cuenta_contable').val(id);
	$('#titulo_modal_cuentas_contables').text('Cuentas asociadas a : '+nombre);
	$('#cuenta_contable_categoria-grd').DataTable().ajax.url('php/cuenta_contable_categoria.php?asociada=0&id_categoria='+id,).load();
	$('#cuenta_contable_categoria_asociada-grd').DataTable().ajax.url('php/cuenta_contable_categoria.php?asociada=1&id_categoria='+id,).load();
	$('#modal_cuentas_contables').modal('show');
}

