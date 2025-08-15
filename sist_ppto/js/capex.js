$(function(){

	
	$('#frmpresupuesto').validate({
		rules: {
			//id_tipo_presupuesto: {required: true},
			tipo: {required: true},
			categoria: {required: true},
			id_ceco: {required: true},
			id_cuenta: {required: true},
			id_descripcion: {required: true},
			id_proyecto: {required: true},
			id_version: {required: true},
			ano: {required: true},
			total: {required: true},
			enero: {required: true},
			febrero: {required: true},
			marzo: {required: true},
			abril: {required: true},
			mayo: {required: true},
			junio: {required: true},
			julio: {required: true},
			agosto: {required: true},
			septiembre: {required: true},
			octubre: {required: true},
			noviembre: {required: true},
			diciembre: {required: true},
			id_usuario: {required: true},
			fecha_actualizacion: {required: true},
	},
		messages: {
			//id_tipo_presupuesto:" Debe indicar id_tipo_presupuesto",
			tipo:" Debe indicar tipo",
			categoria:" Debe indicar categoria",
			id_ceco:" Debe indicar id_ceco",
			id_cuenta:" Debe indicar id_cuenta",
			id_descripcion:" Debe indicar id_descripcion",
			id_proyecto:" Debe indicar id_proyecto",
			id_version:" Debe indicar id_version",
			ano:" Debe indicar ano",
			total:" Debe indicar total",
			enero:" Debe indicar enero",
			febrero:" Debe indicar febrero",
			marzo:" Debe indicar marzo",
			abril:" Debe indicar abril",
			mayo:" Debe indicar mayo",
			junio:" Debe indicar junio",
			julio:" Debe indicar julio",
			agosto:" Debe indicar agosto",
			septiembre:" Debe indicar septiembre",
			octubre:" Debe indicar octubre",
			noviembre:" Debe indicar noviembre",
			diciembre:" Debe indicar diciembre",
			id_usuario:" Debe indicar id_usuario",
			fecha_actualizacion:" Debe indicar fecha_actualizacion",
			}
	});
	$("#id_proyecto").blur(function(){
		//var id_proyecto = $("#id_proyecto").val();
		//$('#presupuesto-capex-grd').DataTable().ajax.url('php/presupuesto_capex_opex.php?tipo=capex&id_proyecto='+id_proyecto,).load();
		//$('#presupuesto-opex-grd').DataTable().ajax.url('php/presupuesto_capex_opex.php?tipo=opex&id_proyecto='+id_proyecto,).load();
//		$('#cecos-grd').DataTable().ajax.url('php/ceco_usuario.php?id_usuario='+id,).load();
		var id_version = $('#id_version').val();
        var id_proyecto = $(this).val();
        var id_ceco = $('#id_ceco').val();
        var id_categoria = $('#id_descripcion').val();
        tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
        filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria);
        filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria);
	});
	$("#id_ceco").blur(function(){
		
		var id_version = $('#id_version').val();
        var id_proyecto = $('#id_ceco').val();
        var id_ceco = $('#id_ceco').val();
        var id_categoria = $('#id_descripcion').val();
        tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
        filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria);
        filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria);
	});
	$("#id_version").blur(function(){
        if($("#id_version").val()=='0'){
            return 0;
        }
        $.ajax({
          url: "php/presupuesto.php?getVersionDetalle="+$(this).val(),
          cache: false,
          dataType: 'json',
          success: function(response){
         
            if(response.success){
                    $('#lblfecha_inicio').text(response.res[0].fecha_inicio);
                    $('#lblfecha_termino').text(response.res[0].fecha_termino);
                    $('#divFechas').css("display","block");

            }else{

            }
          }
        });
        var id_version = $('#id_version').val();
        var id_proyecto = $('#id_proyecto').val();
        var id_ceco = $('#id_ceco').val();
        var id_categoria = $('#id_descripcion').val();
        tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
        filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria);
        filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria);
    });
	$("#glosa_pr").blur(function(){
		$("#glosa").val($("#glosa_pr").val());
	});
	$("#tipo_pr").blur(function(){
		$("#tipo").val($("#tipo_pr").val());
	});
	$("#tipo").blur(function(){
		var nombre_tipo = $("#tipo").val();
		var id_proyecto = $("#id_proyecto").val();
		var id_tipo_categoria =0;
		if(nombre_tipo=='COPEX'){
			id_tipo_categoria =2;
		}
		if(nombre_tipo=='CAPEX'){
			id_tipo_categoria =1;
		}
		$.ajax({
		  url: "php/presupuesto.php?getCategoriasByTipo="+id_tipo_categoria+'&id_proyecto='+id_proyecto,
		  cache: false,
		  dataType: 'json',
		  success: function(response){
		  	$('#id_descripcion').children('option').remove();
		  	if(response.success){
			    $.each( response.res, function(i, obj){
				  $('#id_descripcion').append( '<option value="'+obj.id_descripcion+'">'+obj.nombre_descripcion+'</option>' );
				  
				});
		  	}else{
		  		alert("No hay  categorias para el proyecto seleccionado.");
		  		return false;
		  	}
		  }
		});

	});
	/*$("#monto_total").blur(function(){
		var mes_desde=$("#mes_desde").val();
		var mes_hasta=$("#mes_hasta").val();
		var monto_total=$("#monto_total").val().replace(/\,/g,'');
		$("#id_cuenta").val($("#id_cuenta_pr").val());
		$("#tipo").val($("#tipo_pr").val());
		if(parseInt(mes_hasta)<parseInt(mes_desde)){
			alert("El mes final no puede ser inferior al mes inicial.");
			//$("#mes_hasta").val(12);
			//$("#mes_hasta").focus();
			return false;
		}
		var cantidad_meses=parseInt(mes_hasta)-parseInt(mes_desde);
		var monto_mensual = parseInt(monto_total) / parseInt(cantidad_meses+1);
		$("#cuota_mensual").text("$"+formatNumber(monto_mensual));
		var i;

		i=1;
		$('.txtValor').each(function(i,n){
      		//monto=$(n).val().replace(/\,/g,'');
        	if(i>=parseInt(mes_desde) || i<=parseInt(mes_desde)){
        		$(n).val(monto_mensual);
        	}
        	i++;
      	});
	});*/

	$("#monto_total").blur(function(){
        //*** OBJETIVO **
        //DIVIDIR LA CANTIDAD TOTAL EN N MESES

        //PROBLEMA
        //al dividir 2.000.000 en 12 meses, da 166.667 mensual lo que al final suma 2.000.004

        //SOLUCION
        // al dividir 2.000.000 en 12 que cada cuota quede de 166.666 y que la ultima tenga los 8 pesos faltantes (166.674)
        var mes_desde=$("#mes_desde").val();
        var mes_hasta=$("#mes_hasta").val();
        var monto_total=$("#monto_total").val().replace(/\,/g,'');
        $("#id_cuenta").val($("#id_cuenta_pr").val());
        if(parseInt(mes_hasta)<parseInt(mes_desde)){
            alert("El mes final no puede ser inferior al mes inicial.");
            //$("#mes_hasta").val(12);
            //$("#mes_hasta").focus();
            return false;
        }
        var cantidad_meses=parseInt(mes_hasta)-parseInt(mes_desde);
        var monto_mensual = parseFloat(monto_total) / parseFloat(cantidad_meses+1);
        $("#cuota_mensual").text("$"+formatNumber(monto_mensual));
        var x=1;
        var suma = 0;
        $('.txtValor').each(function(i,n){
            //monto=$(n).val().replace(/\,/g,'');

            if(x>=parseInt(mes_desde) && x<=parseInt(mes_hasta)){
                if(x == parseInt(mes_hasta)){
                    $(n).val(monto_total - suma);
                }else{
                    $(n).val(Math.trunc(monto_mensual));
                    suma = suma + Math.trunc(monto_mensual);
                }
                
            }else{
                $(n).val('');
            }
            x++;
        });
    });
	$(".txtValor").blur(function(){
		
		var total = 0;
		var monto=0;
      	$('.txtValor').each(function(i,n){
      		monto=$(n).val().replace(/\,/g,'');
      		if(monto==''){

      		}else{
        		total += parseFloat(monto); 
        	}
        	
      	});
      	
      	$("#lblTotal").text(total);
      	$('#lblTotal').autoNumeric('init',{
			leadingZero: 'deny',
			allowDecimalPadding : 'false',
			decimalPlacesOverride:0,
			decimalCharacter : '.'
		});
		$('#lblTotal').autoNumeric('set', total);
      	return false;
	});
	$("#id_descripcion").blur(function(){
		if($("#id_descripcion").val()=='0'){
			return 0;
		}
		$.ajax({
		  url: "php/presupuesto_capex_opex.php?getCuentasContables="+$(this).val(),
		  cache: false,
		  dataType: 'json',
		  success: function(response){
		  	$('#id_cuenta').children('option').remove();
		  	$('#id_cuenta_pr').children('option').remove();
		  	if(response.success){
			    $.each( response.res, function(i, obj){
				  $('#id_cuenta').append( '<option value="'+obj.id_cuenta_contable+'">'+obj.codigo_cuenta_contable+' - '+obj.nombre_cuenta_contable+'</option>' );
				  $('#id_cuenta_pr').append( '<option value="'+obj.id_cuenta_contable+'">'+obj.codigo_cuenta_contable+' - '+obj.nombre_cuenta_contable+'</option>' );
				});
				/*
				if(response.tipo=='OPEX'){
					$("#tipo").val("COPEX");
					$("#tipo_pr").val("COPEX");
				}*/
		  	}else{
		  		alert("No hay cuentas contables para la categoria seleccionada.");
		  		$("#id_descripcion").val('');
		  		$("#id_descripcion").focus();
		  	}
		  }
		});
		var id_version = $('#id_version').val();
        var id_proyecto = $('#id_proyecto').val();
        var id_ceco = $('#id_ceco').val();
        var id_categoria = $('#id_descripcion').val();
        tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
        filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria);
        filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria);
	});
	$("#id_proyecto").blur(function(){
		if($("#id_proyecto").val()=='0'){
			return 0;
		}
		//se pide que se muestren todas
		/*"$.ajax({
				  url: "php/presupuesto.php?getCategoriasProyecto="+$(this).val(),
				  cache: false,
				  dataType: 'json',
				  success: function(response){
				  	$('#id_descripcion').children('option').remove();
				  	if(response.success){
					    $.each( response.res, function(i, obj){
						  $('#id_descripcion').append( '<option value="'+obj.id_descripcion+'">'+obj.nombre_descripcion+'</option>' );
						  
						});
				  	}else{
				  		alert("No hay  categorias para el proyecto seleccionado.");
				  	}
				  }
				});"*/
		$.ajax({
		  url: "php/presupuesto.php?getCecosProyecto="+$(this).val(),
		  cache: false,
		  dataType: 'json',
		  success: function(response){
		  	$('#id_ceco').children('option').remove();
		  	if(response.success){
			    $.each( response.res, function(i, obj){
				  $('#id_ceco').append( '<option value="'+obj.id_ceco+'">'+obj.codigo_ceco+' - '+obj.nombre_ceco+'</option>' );
				  
				});
		  	}else{
		  		alert("No hay  centros de costo para el proyecto seleccionado.");
		  	}
		  }
		});
		var id_version = $('#id_version').val();
        var id_proyecto = $('#id_proyecto').val();
        var id_ceco = $('#id_ceco').val();
        var id_categoria = $('#id_descripcion').val();
        tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
        filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria);
        filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria);
        
	});
	/*$("#id_ceco").blur(function(){
		if($("#id_ceco").val()=='0'){
			return 0;
		}
		$.ajax({
		  //url: "php/presupuesto.php?tipo_categoria=1&getCategorias="+$(this).val(),
		  url: "php/presupuesto.php?getCategorias="+$(this).val(),
		  cache: false,
		  dataType: 'json',
		  success: function(response){
		  	$('#id_descripcion').children('option').remove();
		  	if(response.success){
			    $.each( response.res, function(i, obj){
				  $('#id_descripcion').append( '<option value="'+obj.id_descripcion+'">'+obj.nombre_descripcion+' - '+obj.nombre_tipo_categoria+'</option>' );
				  
				});
		  	}else{
		  		alert("No hay  categorias para el ceco seleccionado.");
		  		$("#id_ceco").val(0);
		  		$("#id_ceco").focus();
		  	}
		  }
		});
	});
	*/
	$("#ano").blur(function(){
		if($("#ano").val()==''){
			return 0;
		}
		$.ajax({
		  url: "php/presupuesto_capex_opex.php?getVersion="+$(this).val(),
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
	/*
	$('#btnAgregarpresupuesto').on('click',function(){
		$('#btnGuardarpresupuesto').text('Guardar');
		$('#btnGuardarpresupuesto').removeAttr('disabled');
		$('#accion').val('nuevo');
		$('#frmpresupuesto').trigger('reset');
		$('#id').val('');
		$('#content').css('display','block');
	});*/
	$('#frmpresupuesto').on('submit',function(){
			return false;
	});
	
	$('#btnGuardarpresupuesto_pr').on('click',function(){
		if($('#glosa').val()==''){
            alert("Debe indicar una glosa de justificacion.");
            $('#glosa').focus();
            return false;
        }
		$('#btnGuardarpresupuesto').click();
		$('#mes_desde').val(0);
		$('#mes_hasta').val(0);
		$('#id_cuenta_pr').val(0);
		$('#monto_total').val(0);
		
		
	});
	$('#btnGuardarpresupuesto').on('click',function(){
		if($('#frmpresupuesto').valid()==false)
		{
			return false;
		}
		if($('#glosa').val()==''){
            alert("Debe indicar una glosa de justificacion.");
            $('#glosa').focus();
            return false;
        }
		$('#btnGuardarpresupuesto').text('Guardando...');
		$('#btnGuardarpresupuesto').attr('disabled','disabled');
		var frm = $('#frmpresupuesto').serialize();
		$.ajax({
			type:'POST',
			url:'php/presupuesto_capex_opex.php',
			data:frm,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					//$('#frmpresupuesto').trigger('reset');
					limpiar_detalle();
					tabla_capex.ajax.reload();
					tabla_opex.ajax.reload();
					var id_version = $('#id_version').val();
			        var id_proyecto = $('#id_proyecto').val();
			        var id_ceco = $('#id_ceco').val();
			        var id_categoria = $('#id_descripcion').val();
			        tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
			        filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria);
			        filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria);
					$('#btnGuardarpresupuesto').text('Guardar');
					$('#btnGuardarpresupuesto').removeAttr('disabled');
					$('.close').click();
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al ingresar</p>');
				}
			}
		});
	});
var tabla_capex;
var tabla_opex;
$(document).ready(function() {
tabla_capex= $('#presupuesto-capex-grd').DataTable( {
            "fnInitComplete": function(){
                // Disable TBODY scoll bars
                $('.dataTables_scrollBody').css({
                    'overflow': 'hidden',
                    'border': '0'
                });
                // Enable TFOOT scoll bars
                $('.dataTables_scrollFoot').css('overflow', 'auto');
                // Sync TFOOT scrolling with TBODY
                $('.dataTables_scrollFoot').on('scroll', function () {
                    $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                });  
                printTotales(tabla_sum);                  
            },
            "scrollX": true,
            "scrollCollapse": true,
            "dom": 'Zlrtip',
            //"dom": '<"dt-buttons"Bf><"clear">lirtp',
            "colResize": {
                "tableWidthFixed": false,
                //"handleWidth": 10,
                "resizeCallback": function(column)
                {
                }
            },
            'processing': true,
            'serverSide': true,
            'bDestroy': true,
            "searching":   false,
            "paging":   false,
            "info":     false,
            "deferRender": true,
            "sScrollX": "190%",
		'ajax': 'php/presupuesto_capex_opex.php?tipo=capex&id_proyecto=0&id_ceco=0&id_categoria=0&id_version=0',
		columnDefs:[
            {targets:[0],className:"cta-cte"},
            {targets:[1,2,3,4,5,6,7,8,9,10,11,12,13],className:"dt-body-right tbl-numeros"}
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
		},
		'footerCallback': function ( row, data, start, end, display ) {
            var api = this.api(), data;
 			
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 			
            // Total over this page
            for (var i = 1; i <=13; i++){
            	pageTotal = api
	                .column( i, { page: 'current'} )
	                .data()
	                .reduce( function (a, b) {
	                	b = b.replace(".", "");
	                	b = b.replace(".", "");
	                	b = b.replace(".", "");
						b = b.replace("$", "");
	                    return intVal(a) + intVal(b);
	                }, 0 );
	 			

	 			tabla_sum[i-1] = tabla_sum[i-1] + intVal(pageTotal);
	            // Update footer
	            $( api.column( i ).footer() ).html(
	                '$'+formatNumber(pageTotal)// +' ( $'+ total +' total)'
	            );
            }
            
        }
		} );
tabla_opex= $('#presupuesto-opex-grd').DataTable( {
            "fnInitComplete": function(){
                // Disable TBODY scoll bars
                $('.dataTables_scrollBody').css({
                    'overflow': 'hidden',
                    'border': '0'
                });
                // Enable TFOOT scoll bars
                $('.dataTables_scrollFoot').css('overflow', 'auto');
                // Sync TFOOT scrolling with TBODY
                $('.dataTables_scrollFoot').on('scroll', function () {
                    $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                });     
                printTotales(tabla_sum);           
            },
            "scrollX": true,
            "scrollCollapse": true,
            "dom": 'Zlrtip',
            //"dom": '<"dt-buttons"Bf><"clear">lirtp',
            "colResize": {
                "tableWidthFixed": false,
                //"handleWidth": 10,
                "resizeCallback": function(column)
                {
                }
            },
            'processing': true,
            'serverSide': true,
            'bDestroy': true,
            "searching":   false,
            "paging":   false,
            "info":     false,
            "deferRender": true,
            "sScrollX": "190%",
		'ajax': 'php/presupuesto_capex_opex.php?tipo=copex&id_proyecto=0&id_categoria=0&id_ceco=0&id_version=0',
		columnDefs:[
            {targets:[0],className:"cta-cte"},
            {targets:[1,2,3,4,5,6,7,8,9,10,11,12,13],className:"dt-body-right tbl-numeros"}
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
		},
		'footerCallback': function ( row, data, start, end, display ) {
            var api = this.api(), data;
 			
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
 			
            // Total over this page
            for (var i = 1; i <=13; i++){
            	pageTotal = api
	                .column( i, { page: 'current'} )
	                .data()
	                .reduce( function (a, b) {
	                	b = b.replace(".", "");
	                	b = b.replace(".", "");
	                	b = b.replace(".", "");
						b = b.replace("$", "");
	                    return intVal(a) + intVal(b);
	                }, 0 );

	            tabla_sum[i-1] = tabla_sum[i-1] + intVal(pageTotal);

	            // Update footer
	            $( api.column( i ).footer() ).html(
	                '$'+formatNumber(pageTotal)// +' ( $'+ total +' total)'
	            );
            }
            
        }
		} );
});
});

function printTotales(obj){
	var total = 0;
	for (var i = 0; i <=11; i++){
		total += obj[i];
    	$("#month_"+i).html(formatNumber(obj[i]));
    }
    $("#month_12").html(formatNumber(total));
}


function formatNumber(num) {
    if (!num || num == 'NaN') return '0';
    if (num == 'Infinity') return '&#x221e;';
    num = num.toString().replace(/\$|\,/g, '');
    if (isNaN(num))
        num = "0";
    sign = (num == (num = Math.abs(num)));
    num = Math.floor(num * 100 + 0.50000000001);
    cents = num % 100;
    num = Math.floor(num / 100).toString();
    if (cents < 10)
        cents = "0" + cents;
    for (var i = 0; i < Math.floor((num.length - (1 + i)) / 3) ; i++)
        num = num.substring(0, num.length - (4 * i + 3)) + '.' + num.substring(num.length - (4 * i + 3));
    return (((sign) ? '' : '-') + num);
}

function eliminar(id){
	if(confirm('¿Esta seguro de eliminar este registro?')){
	$.ajax({
			type:'GET',
			url:'php/presupuesto_capex_opex.php',
			data:'eliminar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					var id_version = $('#id_version').val();
			        var id_proyecto = $('#id_proyecto').val();
			        var id_ceco = $('#id_ceco').val();
			        var id_categoria = $('#id_descripcion').val();
			        tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
			        filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria);
			        filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria);
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al eliminar</p>');
				}
			}
		});
	}
}
function limpiar_detalle(){
	$('#enero').val('0');
	$('#febrero').val('0');
	$('#marzo').val('0');
	$('#abril').val('0');
	$('#mayo').val('0');
	$('#junio').val('0');
	$('#julio').val('0');
	$('#agosto').val('0');
	$('#septiembre').val('0');
	$('#octubre').val('0');
	$('#noviembre').val('0');
	$('#diciembre').val('0');
	$('#id_cuenta').val('0');
	$('#lblTotal').text('0');
	$('#glosa').val('');
	$('#glosa_pr').val('');
}
function modificar(id){
	$.ajax({
			type:'GET',
			url:'php/presupuesto_capex_opex.php',
			data:'modificar='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#ano').val(response.res[0].ano);
					$('#ano').blur();
					//$('#id_tipo_presupuesto').val(response.res[0].id_tipo_presupuesto);
					$('#tipo').val(response.res[0].tipo);
					$('#categoria').val(response.res[0].categoria);
					$('#id_ceco').val(response.res[0].id_ceco);
					$('#id_cuenta').val(response.res[0].id_cuenta);
					$('#id_descripcion').val(response.res[0].id_descripcion);
					$('#id_proyecto').val(response.res[0].id_proyecto);
					$('#id_version').val(response.res[0].id_version);
					
					$('#total').val(response.res[0].total);
					$('#enero').val(response.res[0].enero);
					$('#febrero').val(response.res[0].febrero);
					$('#marzo').val(response.res[0].marzo);
					$('#abril').val(response.res[0].abril);
					$('#mayo').val(response.res[0].mayo);
					$('#junio').val(response.res[0].junio);
					$('#julio').val(response.res[0].julio);
					$('#agosto').val(response.res[0].agosto);
					$('#septiembre').val(response.res[0].septiembre);
					$('#octubre').val(response.res[0].octubre);
					$('#noviembre').val(response.res[0].noviembre);
					$('#diciembre').val(response.res[0].diciembre);
					$('#id_usuario').val(response.res[0].id_usuario);
					$('#fecha_actualizacion').val(response.res[0].fecha_actualizacion);
					$('#accion').val('modificar');
					$('#id').val(id);
					tab(event, 'ing_detallado');
					window.scrollTo(0,0);
					$('#btnGuardarpresupuesto').text('Modificar');
					
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}
function ver_glosa(id){
	$.ajax({
			type:'GET',
			url:'php/presupuesto_capex_opex.php',
			data:'getGlosa='+id,
			success: function(data){
				response = JSON.parse(data);
				if(response.success)
				{
					$('#lblGlosa').text(response.res[0].glosa);
					$('#modalGlosa').modal('show');
				}
				else
				{
					$('#mensaje').html('<p style="color:#F00">Error al modificar</p>');
				}
			}
		});
}

function filtrarPresupuestoCapex(id_version,id_proyecto,id_ceco,id_categoria){
    $('#presupuesto-capex-grd').DataTable( {
            "fnInitComplete": function(){
                // Disable TBODY scoll bars
                $('.dataTables_scrollBody').css({
                    'overflow': 'hidden',
                    'border': '0'
                });
                // Enable TFOOT scoll bars
                $('.dataTables_scrollFoot').css('overflow', 'auto');
                // Sync TFOOT scrolling with TBODY
                $('.dataTables_scrollFoot').on('scroll', function () {
                    $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                });    
                printTotales(tabla_sum);      
            },         
            "scrollX": true,
            "scrollCollapse": true,
            "dom": 'Zlrtip',
            //"dom": '<"dt-buttons"Bf><"clear">lirtp',
            "colResize": {
                "tableWidthFixed": false,
                //"handleWidth": 10,
                "resizeCallback": function(column)
                {
                }
            },
            'processing': true,
            'serverSide': true,
            'bDestroy': true,
            "searching":   false,
            "paging":   false,
            "info":     false,
            "deferRender": true,
            "sScrollX": "190%",
        'ajax': 'php/presupuesto_capex_opex.php?tipo=capex&id_version='+id_version+'&id_proyecto='+id_proyecto+'&id_ceco='+id_ceco+'&id_categoria='+id_categoria,
        columnDefs:[
            {targets:[0],className:"cta-cte"},
            {targets:[1,2,3,4,5,6,7,8,9,10,11,12,13],className:"dt-body-right tbl-numeros"}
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
        },
        'footerCallback': function ( row, data, start, end, display ) {
            var api = this.api(), data;
            
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            
            // Total over this page
            for (var i = 1; i <=13; i++){
                pageTotal = api
                    .column( i, { page: 'current'} )
                    .data()
                    .reduce( function (a, b) {
                        b = b.replace(".", "");
                        b = b.replace(".", "");
                        b = b.replace(".", "");
                        b = b.replace("$", "")
                        return intVal(a) + intVal(b);
                    }, 0 );
     			tabla_sum[i-1] = tabla_sum[i-1] + intVal(pageTotal);
                // Update footser
                $( api.column( i ).footer() ).html(
                    '$'+formatNumber(pageTotal)// +' ( $'+ total +' total)'
                );
            }
            
        }
        } );
}
function filtrarPresupuestoCopex(id_version,id_proyecto,id_ceco,id_categoria){
    $('#presupuesto-opex-grd').DataTable( {
            "fnInitComplete": function(){
                // Disable TBODY scoll bars
                $('.dataTables_scrollBody').css({
                    'overflow': 'hidden',
                    'border': '0'
                });
                // Enable TFOOT scoll bars
                $('.dataTables_scrollFoot').css('overflow', 'auto');
                // Sync TFOOT scrolling with TBODY
                $('.dataTables_scrollFoot').on('scroll', function () {
                    $('.dataTables_scrollBody').scrollLeft($(this).scrollLeft());
                });      
                printTotales(tabla_sum);             
            },
            "scrollX": true,
            "scrollCollapse": true,
            "dom": 'Zlrtip',
            //"dom": '<"dt-buttons"Bf><"clear">lirtp',
            "colResize": {
                "tableWidthFixed": false,
                //"handleWidth": 10,
                "resizeCallback": function(column)
                {
                }
            },
            'processing': true,
            'serverSide': true,
            'bDestroy': true,
            "searching":   false,
            "paging":   false,
            "info":     false,
            "deferRender": true,
            "sScrollX": "190%",
        'ajax': 'php/presupuesto_capex_opex.php?tipo=copex&id_version='+id_version+'&id_proyecto='+id_proyecto+'&id_ceco='+id_ceco+'&id_categoria='+id_categoria,
        columnDefs:[
            {targets:[0],className:"cta-cte"},
            {targets:[1,2,3,4,5,6,7,8,9,10,11,12,13],className:"dt-body-right tbl-numeros"}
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
        },
        'footerCallback': function ( row, data, start, end, display ) {
            var api = this.api(), data;
            
            // Remove the formatting to get integer data for summation
            var intVal = function ( i ) {
                return typeof i === 'string' ?
                    i.replace(/[\$,]/g, '')*1 :
                    typeof i === 'number' ?
                        i : 0;
            };
            
            // Total over this page
            for (var i = 1; i <=13; i++){
                pageTotal = api
                    .column( i, { page: 'current'} )
                    .data()
                    .reduce( function (a, b) {
                        b = b.replace(".", "");
                        b = b.replace(".", "");
                        b = b.replace(".", "");
                        b = b.replace("$", "")
                        return intVal(a) + intVal(b);
                    }, 0 );
     			tabla_sum[i-1] = tabla_sum[i-1] + intVal(pageTotal);
                // Update footer
                $( api.column( i ).footer() ).html(
                    '$'+formatNumber(pageTotal)// +' ( $'+ total +' total)'
                );
            }
            
        }
        } );
}
