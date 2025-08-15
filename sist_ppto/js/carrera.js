$(function(){
	$('#frmcarrera').validate({
		rules: {
			codigo_carrera: {required: true},
			nombre_carrera: {required: true},
			jornada: {required: true},
			sede: {required: true},
	},
		messages: {
			codigo_carrera:" Debe indicar codigo_carrera",
			nombre_carrera:" Debe indicar nombre_carrera",
			jornada:" Debe indicar jornada",
			sede:" Debe indicar sede",
			}
	});
	$('#btnAgregarcarrera').on('click',function(){
		$('#btnGuardarcarrera').text('Guardar');
		$('#btnGuardarcarrera').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmcarrera').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmcarrera').on('submit',function(){
			return false;
	});
	$('#btnGuardarcarrera').on('click',function(){
		if($('#frmcarrera').valid()==false)
		{
			return false;
		}
		$('#btnGuardarcarrera').text('Guardando...');
		$('#btnGuardarcarrera').attr('disabled','disabled');
		var frm = $('#frmcarrera').serialize();
		$.ajax({
			type:'POST',
			url:'php/carrera.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmcarrera').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardarcarrera').text('Guardar');
					$('#btnGuardarcarrera').removeAttr('disabled');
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
tabla= $('#carrera-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/carrera.php',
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
			url:'php/carrera.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#carrera-grd').DataTable().ajax.reload();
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
			url:'php/carrera.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#codigo_carrera').val(response.res[0].codigo_carrera);
					$('#nombre_carrera').val(response.res[0].nombre_carrera);
					$('#jornada').val(response.res[0].jornada);
					$('#sede').val(response.res[0].sede);
					$('#monto_arancel').val(response.res[0].monto_arancel);
					$('#monto_arancel_referencial').val(response.res[0].monto_arancel_referencial);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalcarrera').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

