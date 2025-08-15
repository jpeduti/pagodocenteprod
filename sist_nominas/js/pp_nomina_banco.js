$(function(){
	$('#frmpp_nomina').validate({
		rules: {
			numero_nomina: {required: true},
			descripcion: {required: true},
			fecha_carga: {required: true},
			tipo_nomina: {required: true},
			mes_pago: {required: true},
			cant_registros: {required: true},
			total: {required: true},
			estado_nomina: {required: true},
			usuario: {required: true},
			fecha_actualizacion: {required: true},
	},
		messages: {
			numero_nomina:" Debe indicar numero_nomina",
			descripcion:" Debe indicar descripcion",
			fecha_carga:" Debe indicar fecha_carga",
			tipo_nomina:" Debe indicar tipo_nomina",
			mes_pago:" Debe indicar mes_pago",
			cant_registros:" Debe indicar cant_registros",
			total:" Debe indicar total",
			estado_nomina:" Debe indicar estado_nomina",
			usuario:" Debe indicar usuario",
			fecha_actualizacion:" Debe indicar fecha_actualizacion",
			}
	});
	$('#btnAgregarpp_nomina').on('click',function(){
		$('#btnGuardarpp_nomina').text('Guardar');
		$('#btnGuardarpp_nomina').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmpp_nomina').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmpp_nomina').on('submit',function(){
			return false;
	});
	$('#btnGuardarpp_nomina').on('click',function(){
		if($('#frmpp_nomina').valid()==false)
		{
			return false;
		}
		$('#btnGuardarpp_nomina').text('Guardando...');
		$('#btnGuardarpp_nomina').attr('disabled','disabled');
		var frm = $('#frmpp_nomina').serialize();
		$.ajax({
			type:'POST',
			url:'php/pp_nomina_admin.php',
			data:frm,
			success: function(data){
				try{
					response = JSON.parse(data);
					if(response.success)
					{
						$('#frmpp_nomina').trigger('reset');
						tabla.ajax.reload();
						$('#btnGuardarpp_nomina').text('Guardar');
						$('#btnGuardarpp_nomina').removeAttr('disabled');
						$('.close').click();
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
					}
				}catch(e){
					alert('Error : '+data);
					$('#btnGuardarpp_nomina').text('Guardar');
					$('#btnGuardarpp_nomina').removeAttr('disabled');
				}
			}
		});
	});
var tabla  ;
$(document).ready(function() {
tabla= $('#pp_nomina_admin-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'bDestroy': true,
		'ajax': 'php/pp_nomina_admin.php',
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
			url:'php/pp_nomina_admin.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#pp_nomina_admin-grd').DataTable().ajax.reload();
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
			url:'php/pp_nomina_admin.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#numero_nomina').val(response.res[0].numero_nomina);
					$('#descripcion').val(response.res[0].descripcion);
					$('#fecha_carga').val(response.res[0].fecha_carga);
					$('#tipo_nomina').val(response.res[0].tipo_nomina);
					$('#mes_pago').val(response.res[0].mes_pago);
					$('#cant_registros').val(response.res[0].cant_registros);
					$('#total').val(response.res[0].total);
					$('#estado_nomina').val(response.res[0].estado_nomina);
					$('#usuario').val(response.res[0].usuario);
					$('#fecha_actualizacion').val(response.res[0].fecha_actualizacion);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalpp_nomina').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

