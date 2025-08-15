$(function(){
	$('#frmpp_boleta').validate({
		rules: {
			id_nomina: {required: true},
			fecha_boleta: {required: true},
			numero_boleta: {required: true},
			total: {required: true},
			impuesto: {required: true},
			liquido: {required: true},
			con_sin_impuesto: {required: true},
			estado_boleta: {required: true},
			usuario: {required: true},
			fecha_actualizacion: {required: true},
	},
		messages: {
			id_nomina:" Debe indicar id_nomina",
			fecha_boleta:" Debe indicar fecha_boleta",
			numero_boleta:" Debe indicar numero_boleta",
			total:" Debe indicar total",
			impuesto:" Debe indicar impuesto",
			liquido:" Debe indicar liquido",
			con_sin_impuesto:" Debe indicar con_sin_impuesto",
			estado_boleta:" Debe indicar estado_boleta",
			usuario:" Debe indicar usuario",
			fecha_actualizacion:" Debe indicar fecha_actualizacion",
			}
	});
	$('#btnAgregarpp_boleta').on('click',function(){
		$('#btnGuardarpp_boleta').text('Guardar');
		$('#btnGuardarpp_boleta').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmpp_boleta').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmpp_boleta').on('submit',function(){
			return false;
	});
	$('#btnGuardarpp_boleta').on('click',function(){
		if($('#frmpp_boleta').valid()==false)
		{
			return false;
		}
		$('#btnGuardarpp_boleta').text('Guardando...');
		$('#btnGuardarpp_boleta').attr('disabled','disabled');
		$('#impuesto').removeAttr('disabled');
		$('#liquido').removeAttr('disabled');
		$('#total').removeAttr('disabled');
		var frm = $('#frmpp_boleta').serialize();
		var nid = $('#nid').val();
		$('#liquido').attr('disabled','disabled');
		$('#impuesto').attr('disabled','disabled');
		$('#total').attr('disabled','disabled');
		$.ajax({
			type:'POST',
			url:'php/pp_boleta.php',
			data:frm,
			success: function(data){
				try{
					response = JSON.parse(data);
					if(response.success)
					{
						$('#frmpp_boleta').trigger('reset');
						alert("Boleta Ingresada.");
						//
						location.href='carga_boleta_detalle.php?nid='+nid;
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
					}
				}catch(e){
					alert('Error : '+data);
					$('#btnGuardarpp_boleta').text('Guardar');
					$('#btnGuardarpp_boleta').removeAttr('disabled');
				}
			}
		});
	});
var tabla  ;
$(document).ready(function() {
tabla= $('#pp_boleta-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/pp_boleta.php',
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
			url:'php/pp_boleta.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#pp_boleta-grd').DataTable().ajax.reload();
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
			url:'php/pp_boleta.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#id_nomina').val(response.res[0].id_nomina);
					$('#fecha_boleta').val(response.res[0].fecha_boleta);
					$('#numero_boleta').val(response.res[0].numero_boleta);
					$('#total').val(response.res[0].total);
					$('#impuesto').val(response.res[0].impuesto);
					$('#liquido').val(response.res[0].liquido);
					$('#con_sin_impuesto').val(response.res[0].con_sin_impuesto);
					$('#estado_boleta').val(response.res[0].estado_boleta);
					$('#usuario').val(response.res[0].usuario);
					$('#fecha_actualizacion').val(response.res[0].fecha_actualizacion);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalpp_boleta').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

