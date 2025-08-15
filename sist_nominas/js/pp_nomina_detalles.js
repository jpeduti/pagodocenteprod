$(function(){
	$('#frmpp_nomina_detalle').validate({
		rules: {
			//id_nomina: {required: true},
			//n_contrato: {required: true},
			//tipo_programa: {required: true},
			//modalidad: {required: true},
			//jornada: {required: true},
			//facultad: {required: true},
			//escuela: {required: true},
			//carrera: {required: true},
			idcartola: {required: true},
			rut: {required: true},
			nombres: {required: true},
			ap_paterno: {required: true},
			ap_materno: {required: true},
			asignaturas: {required: true},
			cod_asig: {required: true},
			seccion: {required: true},
			//alumnos: {required: true},
			//categoria: {required: true},
			//fecha_inicio: {required: true},
			//fecha_termino: {required: true},
			//costo_total: {required: true},
			//clases_dictadas: {required: true},
			monto_cuota: {required: true},
			//observacion_escuela: {required: true},
			//observacion_docencia: {required: true},
			//observacion_rrhh: {required: true},
			//id_boleta: {required: true},
			//monto_pago: {required: true},
			//fecha_actualizacion: {required: true},
	},
		messages: {
			id_nomina:" Debe indicar id_nomina",
			n_contrato:" Debe indicar n_contrato",
			tipo_programa:" Debe indicar tipo_programa",
			modalidad:" Debe indicar modalidad",
			jornada:" Debe indicar jornada",
			facultad:" Debe indicar facultad",
			escuela:" Debe indicar escuela",
			carrera:" Debe indicar carrera",
			idcartola:" Debe indicar idcartola",
			rut:" Debe indicar rut",
			nombres:" Debe indicar nombres",
			ap_paterno:" Debe indicar ap_paterno",
			ap_materno:" Debe indicar ap_materno",
			asignaturas:" Debe indicar asignaturas",
			cod_asig:" Debe indicar cod_asig",
			seccion:" Debe indicar seccion",
			alumnos:" Debe indicar alumnos",
			categoria:" Debe indicar categoria",
			fecha_inicio:" Debe indicar fecha_inicio",
			fecha_termino:" Debe indicar fecha_termino",
			costo_total:" Debe indicar costo_total",
			clases_dictadas:" Debe indicar clases_dictadas",
			monto_cuota:" Debe indicar monto_cuota",
			observacion_escuela:" Debe indicar observacion_escuela",
			observacion_docencia:" Debe indicar observacion_docencia",
			observacion_rrhh:" Debe indicar observacion_rrhh",
			id_boleta:" Debe indicar id_boleta",
			monto_pago:" Debe indicar monto_pago",
			fecha_actualizacion:" Debe indicar fecha_actualizacion",
			}
	});
	$('#btnAgregarpp_nomina_detalle').on('click',function(){
		$('#btnGuardarpp_nomina_detalle').text('Guardar');
		$('#btnGuardarpp_nomina_detalle').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmpp_nomina_detalle').trigger('reset');
		$('#id').val('');

		var id = $('#nid').val();
		$('#id_nomina').val(id);
		$('#content').css('display','block');
	});
	$('#frmpp_nomina_detalle').on('submit',function(){
			return false;
	});
	$('#btnGuardarpp_nomina_detalle').on('click',function(){
		if($('#frmpp_nomina_detalle').valid()==false)
		{
			return false;
		}
		$('#btnGuardarpp_nomina_detalle').text('Guardando...');
		$('#btnGuardarpp_nomina_detalle').attr('disabled','disabled');
		
		var frm = $('#frmpp_nomina_detalle').serialize();

		$.ajax({
			type:'POST',
			url:'php/pp_nomina_detalle.php',
			data:frm,
			success: function(data){
				try{
					response = JSON.parse(data);
					if(response.success)
					{
						$('#frmpp_nomina_detalle').trigger('reset');
						tabla.ajax.reload();
						$('#btnGuardarpp_nomina_detalle').text('Guardar');
						$('#btnGuardarpp_nomina_detalle').removeAttr('disabled');
						//filtrar_detalle($('#nid').val());
						$('.close').click();
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
					}
				}catch(e){
					alert('Error : '+data);
					$('#btnGuardarpp_nomina_detalle').text('Guardar');
					$('#btnGuardarpp_nomina_detalle').removeAttr('disabled');
				}
			}
		});
	});

$(document).ready(function() {
tablas= $('#pp_nomina_detalle-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/pp_nomina_detalle.php',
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
			url:'php/pp_nomina_detalle.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#pp_nomina_detalle-grd').DataTable().ajax.reload();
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
			url:'php/pp_nomina_detalle.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#id_nomina').val(response.res[0].id_nomina);
					$('#n_contrato').val(response.res[0].n_contrato);
					$('#tipo_programa').val(response.res[0].tipo_programa);
					$('#modalidad').val(response.res[0].modalidad);
					$('#jornada').val(response.res[0].jornada);
					$('#facultad').val(response.res[0].facultad);
					$('#escuela').val(response.res[0].escuela);
					$('#carrera').val(response.res[0].carrera);
					$('#idcartola').val(response.res[0].idcartola);
					$('#rut').val(response.res[0].rut);
					$('#nombres').val(response.res[0].nombres);
					$('#ap_paterno').val(response.res[0].ap_paterno);
					$('#ap_materno').val(response.res[0].ap_materno);
					$('#asignaturas').val(response.res[0].asignaturas);
					$('#cod_asig').val(response.res[0].cod_asig);
					$('#seccion').val(response.res[0].seccion);
					$('#alumnos').val(response.res[0].alumnos);
					$('#categoria').val(response.res[0].categoria);
					$('#fecha_inicio').val(response.res[0].fecha_inicio);
					$('#fecha_termino').val(response.res[0].fecha_termino);
					$('#costo_total').val(response.res[0].costo_total);
					$('#clases_dictadas').val(response.res[0].clases_dictadas);
					$('#monto_cuota').val(response.res[0].monto_cuota);
					$('#observacion_escuela').val(response.res[0].observacion_escuela);
					$('#observacion_docencia').val(response.res[0].observacion_docencia);
					$('#observacion_rrhh').val(response.res[0].observacion_rrhh);
					$('#id_boleta').val(response.res[0].id_boleta);
					$('#monto_pago').val(response.res[0].monto_pago);
					$('#fecha_actualizacion').val(response.res[0].fecha_actualizacion);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalpp_nomina_detalle').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

