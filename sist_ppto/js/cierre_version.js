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
	$('#fecha_inicio_modificacion').datepicker({
				autoclose: true,
				format: "dd-mm-yyyy",
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			});
	$('#fecha_termino_modificacion').datepicker({
				autoclose: true,
				format: "dd-mm-yyyy",
				months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			});
	$('#frmversion').validate({
		rules: {
			ano: {required: true},
			descripcion: {required: true},
			fecha_inicio: {required: true},
			fecha_termino: {required: true},
			fecha_inicio_modificacion: {required: true},
			fecha_termino_modificacion: {required: true},
			version_final: {required: true},
			id_tipo_presupuesto: {required: true},
	},
		messages: {
			ano:" Debe indicar ano",
			descripcion:" Debe indicar descripcion",
			fecha_inicio:" Debe indicar fecha_inicio",
			fecha_termino:" Debe indicar fecha_termino",
			fecha_inicio_modificacion:" Debe indicar fecha_inicio_modificacion",
			fecha_termino_modificacion:" Debe indicar fecha_termino_modificacion",
			version_final:" Debe indicar version_final",
			id_tipo_presupuesto:" Debe indicar id_tipo_presupuesto",
			}
	});
	$('#btnAgregarversion').on('click',function(){
		$('#btnGuardarversion').text('Guardar');
		$('#btnGuardarversion').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmversion').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmversion').on('submit',function(){
			return false;
	});
	$('#btnGuardarversion').on('click',function(){
		if($('#frmversion').valid()==false)
		{
			return false;
		}
		$('#btnGuardarversion').text('Guardando...');
		$('#btnGuardarversion').attr('disabled','disabled');
		var frm = $('#frmversion').serialize();
		$.ajax({
			type:'POST',
			url:'php/version.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#frmversion').trigger('reset');
					tabla.ajax.reload();
					$('#btnGuardarversion').text('Guardar');
					$('#btnGuardarversion').removeAttr('disabled');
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
tabla= $('#cierre_version-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/cierre_version.php',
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
			url:'php/version.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#version-grd').DataTable().ajax.reload();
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
			url:'php/version.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#ano').val(response.res[0].ano);
					$('#descripcion').val(response.res[0].descripcion);
					$('#fecha_inicio').val(response.res[0].fecha_inicio);
					$('#fecha_termino').val(response.res[0].fecha_termino);
					$('#fecha_inicio_modificacion').val(response.res[0].fecha_inicio_modificacion);
					$('#fecha_termino_modificacion').val(response.res[0].fecha_termino_modificacion);
					$('#version_final').val(response.res[0].version_final);
					$('#id_tipo_presupuesto').val(response.res[0].id_tipo_presupuesto);
					
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalversion').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

