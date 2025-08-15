$(function(){
	$('#frmingreso').validate({
		rules: {
			id_carrera: {required: true},
			cantidad: {required: true},
			monto_total: {required: true},
			sede: {required: true},
			jornada: {required: true},
			modalidad: {required: true},
			usuario_ingresa: {required: true},
			fecha_ingreso: {required: true},
	},
		messages: {
			id_carrera:" Debe indicar id_carrera",
			cantidad:" Debe indicar cantidad",
			monto_total:" Debe indicar monto_total",
			sede:" Debe indicar sede",
			jornada:" Debe indicar jornada",
			modalidad:" Debe indicar modalidad",
			usuario_ingresa:" Debe indicar usuario_ingresa",
			fecha_ingreso:" Debe indicar fecha_ingreso",
			}
	});
	$('#btnBuscarCarrera').on('click',function(){
		filtrarCarrera($('#id_ceco').val());
		$('#modal_busca_carrera').modal('show');
		
	});
	$('#modal_busca_carrera').on('shown.bs.modal', function () {
    	$('#buscar-carrera-grd_filter :input').focus();
	})
	$("#id_version").blur(function(){
		var id_version = $('#id_version').val();
		var id_ceco = $('#id_ceco').val();
		filtrarTabla(id_version,id_ceco);
	});
	$("#id_ceco").blur(function(){
		var id_version = $('#id_version').val();
		var id_ceco = $('#id_ceco').val();
		filtrarTabla(id_version,id_ceco);
	});
	$("#ano").blur(function(){
        if($("#ano").val()==''){
            return 0;
        }
        $.ajax({
          url: "php/presupuesto.php?getVersion="+$(this).val(),
          cache: false,
          dataType: 'json',
          success: function(response){
            $('#id_version').children('option').remove();
            if(response.success){
                $.each( response.res, function(i, obj){
                  $('#id_version').append( '<option value="'+obj.id_version+'">'+obj.id_version+' - '+obj.descripcion+' - '+obj.tipo_presupuesto+'</option>' );
                });
            }else{
                alert("No hay versiones para el año ingresado.");
                $("#ano").val('');
                $("#ano").focus();
            }
            /*$('#id_proyecto').children('option').remove();
            $('#id_proyecto').append('<option value="1">1</option>');

            $('#id_descripcion').children('option').remove();
            $('#id_descripcion').append('<option value="1">1</option>');*/
          }
        });
    });
	$('#frmingreso').on('submit',function(){
			return false;
	});
	$('#btnGuardaringreso').on('click',function(){
		if($('#frmingreso').valid()==false)
		{
			return false;
		}
		$('#btnGuardaringreso').text('Guardando...');
		$('#btnGuardaringreso').attr('disabled','disabled');
		var ano = $('#ano').val();
		var frm = $('#frmingreso').serialize();
		$.ajax({
			type:'POST',
			url:'php/ingreso.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					/*
					$('#frmingreso').trigger('reset');
					$('#ano').val(ano);
					$('#lblCarrera').text("Carrera :");
					$('#lblMonto_arancel').text("$0");
					$('#lblMonto_arancel_referencial').text(" $0");
					tabla.ajax.reload();*/
					var id_version = $('#id_version').val();
					var id_ceco = $('#id_ceco').val();
					filtrarTabla(id_version,id_ceco);
					$('#btnGuardaringreso').text('+ Agregar');
					$('#btnGuardaringreso').removeAttr('disabled');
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
tabla= $('#ingreso-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'bDestroy': true,
		'ajax': 'php/ingreso.php?id_version=0&id_ceco=0',
		columnDefs:[
			{targets:[0,1,2,3,4,7],className:"cta-cte"},
            {targets:[4,5,12,8,9,10,11,13],className:"dt-body-right tbl-numeros"}
        ],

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
tabla_buscar_carrera= $('#buscar-carrera-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		"order": [[ 4, "desc" ]],
		'ajax': 'php/carrera_buscar.php?id_ceco=0',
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
			url:'php/ingreso.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					//$('#ingreso-grd').DataTable().ajax.reload();
					var id_version = $('#id_version').val();
					var id_ceco = $('#id_ceco').val();
					filtrarTabla(id_version,id_ceco);
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
				}
			}
		});
	}
}
function seleccionar_carrera(id,descripcion,descripcion2,monto_arancel,monto_arancel_referencial,valor_matricula){
	$('#id_carrera').val(id);
	$('#codigo_carrera').val(descripcion2);
	$('#lblCarrera').text("" + descripcion);
	$('#lblMonto_arancel').text(monto_arancel);
	$('#lblMonto_arancel_referencial').text(monto_arancel_referencial);
	$('#valor_matricula').val(valor_matricula);
	$('.close').click();
}
function modificar(id){
	$.ajax({
			type:'GET',
			url:'php/ingreso.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#id_carrera').val(response.res[0].id_carrera);
					$('#cantidad').val(response.res[0].cantidad);
					$('#monto_total').val(response.res[0].monto_total);
					$('#sede').val(response.res[0].sede);
					$('#jornada').val(response.res[0].jornada);
					$('#modalidad').val(response.res[0].modalidad);
					$('#usuario_ingresa').val(response.res[0].usuario_ingresa);
					$('#fecha_ingreso').val(response.res[0].fecha_ingreso);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalingreso').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

function filtrarTabla(id_version,id_ceco){
	$('#ingreso-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'bDestroy': true,
		'ajax': 'php/ingreso.php?id_version='+id_version+'&id_ceco='+id_ceco,
		columnDefs:[
			{targets:[0,1,2,3,4,7],className:"cta-cte"},
            {targets:[4,5,12,8,9,10,11,13],className:"dt-body-right tbl-numeros"}
        ],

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
}

function filtrarCarrera(id_ceco){
	$('#buscar-carrera-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'bDestroy': true,
		"order": [[ 4, "desc" ]],
		'ajax': 'php/carrera_buscar.php?id_ceco='+id_ceco,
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
}