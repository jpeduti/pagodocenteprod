$(function(){
	$('#frmceco').validate({
		rules: {
			codigo_ceco: {required: true},
			nombre_ceco: {required: true},
	},
		messages: {
			codigo_ceco:" Debe indicar codigo_ceco",
			nombre_ceco:" Debe indicar nombre_ceco",
			}
	});
	$('#btnAgregarceco').on('click',function(){
		$('#btnGuardarceco').text('Guardar');
		$('#btnGuardarceco').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmceco').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$(document).on('click','.chk_ceco',function(){
		
		var id_categoria = $(this).attr('data-id');
		var id_ceco = $('#id_categoria_ceco').val();
		$.ajax({
			type:'GET',
			url:'php/ceco_categoria.php',
			data:'id_ceco='+id_ceco+'&id_categoria='+id_categoria,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					
					//$('#cuenta_contable_categoria-grd').DataTable().ajax.reload();
					ceco_categoria.ajax.reload();
					ceco_categoria_asociada.ajax.reload();
					//$('#cuenta_contable_categoria_asociada-grd').DataTable().ajax.reload();
					console.log(0);
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
	});
	$('#frmceco').on('submit',function(){
			return false;
	});
	$('#btnGuardarceco').on('click',function(){
		if($('#frmceco').valid()==false)
		{
			return false;
		}
		$('#btnGuardarceco').text('Guardando...');
		$('#btnGuardarceco').attr('disabled','disabled');
		var frm = $('#frmceco').serialize();
		$.ajax({
			type:'POST',
			url:'php/ceco.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmceco').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardarceco').text('Guardar');
					$('#btnGuardarceco').removeAttr('disabled');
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
tabla= $('#ceco-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/ceco.php',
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
tabla_cecos= $('#cecos-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'paging': true,
		'ajax': 'php/cecos.php',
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
var id_ceco = $('#id_categoria_ceco').val();
ceco_categoria= $('#ceco_categoria-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/ceco_categoria.php?asociada=0&id_ceco=0',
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
ceco_categoria_asociada= $('#ceco_categoria_asociada-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/ceco_categoria.php?asociada=1&id_ceco=0',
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
			url:'php/ceco.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#ceco-grd').DataTable().ajax.reload();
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
			url:'php/ceco.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#codigo_ceco').val(response.res[0].codigo_ceco);
					$('#nombre_ceco').val(response.res[0].nombre_ceco);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalceco').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}
function categorias(id,nombre){
	$('#id_categoria_ceco').val(id);
	$('#titulo_modal_categorias').text('Categorias asociadas a : '+nombre);
	$('#ceco_categoria-grd').DataTable().ajax.url('php/ceco_categoria.php?asociada=0&id_ceco='+id,).load();
	$('#ceco_categoria_asociada-grd').DataTable().ajax.url('php/ceco_categoria.php?asociada=1&id_ceco='+id,).load();
	$('#modal_categorias').modal('show');
}
