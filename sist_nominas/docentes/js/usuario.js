$(function(){
	$('#frmusuario').validate({
		rules: {
			id_usuario: {required: true},
			nombre_usuario: {required: true},

	},
		messages: {
			id_usuario:" Debe indicar id_usuario",
			nombre_usuario:" Debe indicar nombre_usuario",

			}
	});
	$(document).on('click','.chk_ceco_usuario',function(){
		
		var id_ceco = $(this).attr('data-id');
		var id_usuario = $('#id_usuario_ceco').val();
		var tipo = $('#tipo_ceco').val();
		$.ajax({
			type:'GET',
			url:'php/usuario.php',
			data:'id_ceco='+id_ceco+'&id_usuario='+id_usuario+'&tipo='+tipo,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					
					//$('#cecos-grd').DataTable().ajax.reload();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
	});
	$('#btnAgregarusuario').on('click',function(){
		$('#btnGuardarusuario').text('Guardar');
		$('#btnGuardarusuario').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmusuario').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmusuario').on('submit',function(){
			return false;
	});
	$('#btnGuardarusuario').on('click',function(){
		if($('#frmusuario').valid()==false)
		{
			return false;
		}
		$('#btnGuardarusuario').text('Guardando...');
		$('#btnGuardarusuario').attr('disabled','disabled');
		var frm = $('#frmusuario').serialize();
		$.ajax({
			type:'POST',
			url:'php/usuario.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmusuario').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardarusuario').text('Guardar');
					$('#btnGuardarusuario').removeAttr('disabled');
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

tabla= $('#usuario-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/usuario.php',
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
var id_usuario = $('#id_usuario_ceco').val();
tabla_usuario_ceco= $('#cecos-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/ceco_usuario.php?id_usuario='+id_usuario,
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
/*
tabla_usuario_categoria= $('#categorias-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/ceco_usuario.php?asociada=0&id_usuario=0',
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
		} );*/
});
});
function eliminar(id){
	if(confirm('¿Esta seguro de eliminar este registro?')){
	$.ajax({
			type:'GET',
			url:'php/usuario.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#usuario-grd').DataTable().ajax.reload();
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
			url:'php/usuario.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#id_usuario').val(response.res[0].id_usuario);
					$('#nombre_usuario').val(response.res[0].nombre_usuario);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalusuario').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}
function agregar_ceco(id){
	var id_usuario = $('#id_usuario_ceco').val();
	$.ajax({
			type:'GET',
			url:'php/usuario.php',
			data:'agregar_ceco='+id+'&id_usuario='+id_usuario,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#ceco_usuario-grd').DataTable().ajax.reload();
				}
				else
				{
					if(response.res==0){
						alert("El usuario ya tiene este ceco asociado.");
					}else{
						$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
					}
				}
			}
		});
}

function ceco(id,nombre){
	$('#id_usuario_ceco').val(id);
	$('#titulo_modal_ceco').text('Centros de costos de :'+nombre);
	$('#cecos-grd').DataTable().ajax.url('php/ceco_usuario.php?id_usuario='+id,).load();
	$('#modal_ceco').modal('show');
	
}

