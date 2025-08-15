$(function(){
	$('#frmpp_profesor').validate({
		rules: {
			rut: {required: true},
			nombre: {required: true},
			paterno: {required: true},
			materno: {required: true},
			id_banco: {required: true},
			cta_banco: {required: true},
			clave_umas: {required: true},
			fecha_actualizacion: {required: true},
			usuario: {required: true},
	},
		messages: {
			rut:" Debe indicar rut",
			nombre:" Debe indicar nombre",
			paterno:" Debe indicar paterno",
			materno:" Debe indicar materno",
			id_banco:" Debe indicar id_banco",
			cta_banco:" Debe indicar cta_banco",
			clave_umas:" Debe indicar clave_umas",
			fecha_actualizacion:" Debe indicar fecha_actualizacion",
			usuario:" Debe indicar usuario",
			}
	});
	$('#btnAgregarpp_profesor').on('click',function(){
		$('#btnGuardarpp_profesor').text('Guardar');
		$('#btnGuardarpp_profesor').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmpp_profesor').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});
	$('#frmpp_profesor').on('submit',function(){
			return false;
	});
	$('#rut').on('blur',function(){

		var rut = $('#rut').val();

		if(rut!=''){
			if(validarRut(rut)==false){
				alert('El rut ingresado no es valido.');
				$('#rut').val('');
				return false;
			}
			$.ajax({
				type:'GET',
				url:'php/pp_profesor.php',
				data:'buscar_rut='+rut,
				success: function(data){
					response = JSON.parse(data);
					if(response.success)
					{
						alert('El rut ingresado ya existe.');
						$('#rut').val('');
						return false;
					}
					else
					{
						//alert('Error');
					}
				}
			});
		}
	});
	$('#btnGuardarpp_profesor').on('click',function(){
		if($('#frmpp_profesor').valid()==false)
		{
			return false;
		}
		$('#btnGuardarpp_profesor').text('Guardando...');
		$('#btnGuardarpp_profesor').attr('disabled','disabled');
		var frm = $('#frmpp_profesor').serialize();
		$.ajax({
			type:'POST',
			url:'php/pp_profesor.php',
			data:frm,
			success: function(data){
				try{
					response = JSON.parse(data);
					if(response.success)
					{
						$('#frmpp_profesor').trigger('reset');
						tabla.ajax.reload();
						$('#btnGuardarpp_profesor').text('Guardar');
						$('#btnGuardarpp_profesor').removeAttr('disabled');
						$('.close').click();
					}
					else
					{
						$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
					}
				}catch(e){
					alert('Error : '+data);
					$('#btnGuardarpp_profesor').text('Guardar');
					$('#btnGuardarpp_profesor').removeAttr('disabled');
				}
			}
		});
	});
var tabla  ;
$(document).ready(function() {
tabla= $('#pp_profesor-grd').DataTable( {
		'processing': true,
		'serverSide': true,
		'ajax': 'php/pp_profesor.php',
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
			url:'php/pp_profesor.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#pp_profesor-grd').DataTable().ajax.reload();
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
			url:'php/pp_profesor.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#rut').val(response.res[0].rut);
					$('#nombre').val(response.res[0].nombre);
					$('#paterno').val(response.res[0].paterno);
					$('#materno').val(response.res[0].materno);
					$('#id_banco').val(response.res[0].id_banco);
					$('#cta_banco').val(response.res[0].cta_banco);
					$('#clave_umas').val(response.res[0].clave_umas);
					$('#fecha_actualizacion').val(response.res[0].fecha_actualizacion);
					$('#usuario').val(response.res[0].usuario);
					$('#accion').val('modificar');
					$('#id').val(id);
					$('#modalpp_profesor').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}
function validarRut(rutCompleto){
	if (!/^[0-9]+[-|‐]{1}[0-9kK]{1}$/.test( rutCompleto ))
		return false;
	var tmp 	= rutCompleto.split('-');
	var digv	= tmp[1]; 
	var rut 	= tmp[0];
	if ( digv == 'K' ) digv = 'k' ;
	return (dv(rut) == digv );
}
function dv(T){
	var M=0,S=1;
		for(;T;T=Math.floor(T/10))
			S=(S+T%10*(9-M++%6))%11;
		return S?S-1:'k';
}
