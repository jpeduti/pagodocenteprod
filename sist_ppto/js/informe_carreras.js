$(function(){
	$('#btnExportar').on('click',function(){
		$('#btnExportar').text('Exportando...');
		$('#btnExportar').attr('disabled','disabled');
		var anio = $('#ano').val();
        var id_version = $('#id_version').val();
        var id_ceco = $('#id_ceco').val();
        var tipo_presupuesto = $('#tipo_presupuesto').val();

        
		location.href='php/exp_informe_carreras.php??anio='+anio+'&id_version='+id_version;
		$('#btnExportar').text('Exportar');
		$('#btnExportar').removeAttr('disabled');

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
            $('#id_version').append( '<option value="0">Todas</option>');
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
	$('#btnBuscar').on('click',function(){
		$('#btnBuscar').text('Buscando...');
		$('#btnBuscar').attr('disabled','disabled');
		var anio = $('#ano').val();
		var id_version = $('#id_version').val();
		var id_ceco = $('#id_ceco').val();
        var tipo_presupuesto = $('#tipo_presupuesto').val();
		filtrarReporte(anio,id_version,id_ceco,tipo_presupuesto);
		$('#btnBuscar').text('Buscar');
		$('#btnBuscar').removeAttr('disabled');

	});
var tabla  ;
$(document).ready(function() {
tabla= $('#informe_carreras-grd').DataTable( {
		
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
		'ajax': 'php/informe_carreras.php?id_version=0&id_ceco=0',
		columnDefs:[
            {targets:[0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16],className:"cta-cte"}/*,
            {targets:[4,5,6,7,8,9,10,11,12,13,14,15],className:"dt-body-right tbl-numeros"}*/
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
		}/*,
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
            for (var i = 4; i <=15; i++){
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
     
                // Update footer
                $( api.column( i ).footer() ).html(
                    '$'+formatNumber(pageTotal)// +' ( $'+ total +' total)'
                );
            }
            
        }*/
        } );

});
});
function filtrarReporte(anio,id_version,id_ceco,tipo_presupuesto){
    
	$('#informe_carreras-grd').DataTable( {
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
		'ajax': 'php/informe_carreras.php?anio='+anio+'&id_version='+id_version+'&id_ceco='+id_ceco+'&tipo_presupuesto='+tipo_presupuesto,
		columnDefs:[
            {targets:[0,1,2,3,4,5,6,7,8,9,10,11,12,13,14,15,16],className:"cta-cte"}/*,
            {targets:[4,5,6,7,8,9,10,11,12,13,14,15],className:"dt-body-right tbl-numeros"}*/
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
		}/*,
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
            for (var i = 4; i <=15; i++){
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
     
                // Update footer
                $( api.column( i ).footer() ).html(
                    '$'+formatNumber(pageTotal)// +' ( $'+ total +' total)'
                );
            }
            
        }*/
        } );
}
function formatNumber(num) {
    if (!num || num == 'NaN') return '-';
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
