$(function(){
	$('#fecha_inicio').datepicker({
				autoclose: true,
				format: "dd-mm-yyyy",
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			});
	$('#fecha_termino').datepicker({
				autoclose: true,
				format: "dd-mm-yyyy",
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			});
	$('#frmproyecto').validate({
		rules: {
			nombre: {required: true},
			descripcion: {required: true},
			ano: {required: true},
			fecha_inicio: {required: true},
			fecha_termino: {required: true},
	},
		messages: {
			nombre:" Debe indicar nombre",
			descripcion:" Debe indicar descripcion",
			ano:" Debe indicar ano",
			fecha_inicio:" Debe indicar fecha_inicio",
			fecha_termino:" Debe indicar fecha_termino",
			}
	});
	$('#btnBuscarUsuario').on('click',function(){
		$('#modal_usuario').modal('show');
	
	});
	$('#btnAgregarproyecto').on('click',function(){
		$('#btnGuardarproyecto').text('Guardar');
		$('#btnGuardarproyecto').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmproyecto').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$(document).on('click','.chk_ceco',function(){
		
		var id_ceco = $(this).attr('data-id');
		var id_proyecto = $('#id_proyecto_ceco').val();
		$.ajax({
			type:'GET',
			url:'php/proyecto_ceco.php',
			data:'id_proyecto='+id_proyecto+'&id_ceco='+id_ceco,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					
					//$('#cuenta_contable_categoria-grd').DataTable().ajax.reload();
					$('#proyecto_ceco-grd').DataTable().ajax.reload();
					$('#proyecto_ceco_asociado-grd').DataTable().ajax.reload();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
	});
	$(document).on('click','.chk_descripcion',function(){
		
		var id_ceco = $(this).attr('data-id');
		var id_proyecto = $('#id_proyecto_categoria').val();
		$.ajax({
			type:'GET',
			url:'php/proyecto_categoria.php',
			data:'id_proyecto='+id_proyecto+'&id_categoria='+id_ceco,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					
					//$('#cuenta_contable_categoria-grd').DataTable().ajax.reload();
					$('#proyecto_categoria-grd').DataTable().ajax.reload();
					$('#proyecto_categoria_asociado-grd').DataTable().ajax.reload();

				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
	});
	$('#frmproyecto').on('submit',function(){
			return false;
	});
	$('#btnGuardarproyecto').on('click',function(){
		if($('#frmproyecto').valid()==false)
		{
			return false;
		}
		$('#btnGuardarproyecto').text('Guardando...');
		$('#btnGuardarproyecto').attr('disabled','disabled');
		var frm = $('#frmproyecto').serialize();
		$.ajax({
			type:'POST',
			url:'php/proyecto.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmproyecto').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardarproyecto').text('Guardar');
					$('#btnGuardarproyecto').removeAttr('disabled');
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
tabla= $('#proyecto-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/proyecto.php',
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
var id_proyecto = $('#id_proyecto_ceco').val();
proyecto_ceco= $('#proyecto_ceco-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/proyecto_ceco.php?asociada=0&id_proyecto=0',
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
proyecto_ceco_asociado= $('#proyecto_ceco_asociado-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/proyecto_ceco.php?asociada=1&id_proyecto=0',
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
proyecto_categoria= $('#proyecto_categoria-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/proyecto_categoria.php?asociada=0&id_proyecto=0',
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
proyecto_categoria_asociado= $('#proyecto_categoria_asociado-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/proyecto_categoria.php?asociada=1&id_proyecto=0',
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
usuario_proyecto= $('#usuario-proyecto-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/usuario_proyecto.php',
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
			url:'php/proyecto.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#proyecto-grd').DataTable().ajax.reload();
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
			url:'php/proyecto.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#nombre').val(response.res[0].nombre);
					$('#descripcion').val(response.res[0].descripcion);
					$('#ano').val(response.res[0].ano);
					$('#fecha_inicio').val(response.res[0].fecha_inicio);
					$('#fecha_termino').val(response.res[0].fecha_termino);
					$('#estado_proyecto').val(response.res[0].estado_proyecto);
					if(response.res[0].tipo_proyecto==null){
						$('#tipo_proyecto').val(1);
					}else{
						$('#tipo_proyecto').val(response.res[0].tipo_proyecto);
					}
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#id_usuario_asigna').val(response.res[0].id_usuario);
					$('#nombre_usuario').val(response.nombre_usuario);
					$('#modalproyecto').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}
function p_ceco(id,nombre){
	$('#id_proyecto_ceco').val(id);
	$('#titulo_modal_cecos').text('Cecos asociados a : '+nombre);
	$('#proyecto_ceco-grd').DataTable().ajax.url('php/proyecto_ceco.php?asociada=0&id_proyecto='+id,).load();
	$('#proyecto_ceco_asociado-grd').DataTable().ajax.url('php/proyecto_ceco.php?asociada=1&id_proyecto='+id,).load();
	$('#modal_cecos').modal('show');
}
function p_categoria(id,nombre){
	$('#id_proyecto_categoria').val(id);
	$('#titulo_modal_categorias').text('Categorias asociadas a : '+nombre);
	$('#proyecto_categoria-grd').DataTable().ajax.url('php/proyecto_categoria.php?asociada=0&id_proyecto='+id,).load();
	$('#proyecto_categoria_asociado-grd').DataTable().ajax.url('php/proyecto_categoria.php?asociada=1&id_proyecto='+id,).load();

	$('#modal_categorias').modal('show');
}

function seleccionar_usuario(id,nombre){
	$('#id_usuario_asigna').val(id);
	$('#nombre_usuario').val(nombre);
	$('#cerrar_modal_usuario').click();

}