<?php

include_once("valida_session.php");
include_once("DAL/version.php");
include_once("DAL/ceco.php");
include_once("DAL/cuenta_contable.php");
include_once("DAL/proyecto.php");
include_once("DAL/descripcion.php");
$version = new version();
$cuenta_contable = new cuenta_contable();
$ceco = new ceco();

$proyecto = new proyecto();
$descripcion = new descripcion();
//$lst_ceco_usuario = $ceco->getByUsuario($_SESSION["id_usuario"]);
//$lst_proyecto = $proyecto->TodosByUsuario($_SESSION["id_usuario"]);
if($_SESSION["perfil"]=='admin'){
	$lst_proyecto = $proyecto->Todos();
}else{
	$lst_proyecto = $proyecto->TodosByUsuario($_SESSION["id_usuario"]);	
}
//ahora ya no se pide que se muestren todas
//$lst_descripcion = $descripcion->Todos();
?>


<!DOCTYPE html>
<html dir="ltr" lang="es-ES">
<head>

	<meta http-equiv="content-type" content="text/html; charset=utf-8" />

	
	<!-- Stylesheets
	============================================= -->
	<link href="http://fonts.googleapis.com/css?family=Lato:300,400,400italic,600,700|Raleway:300,400,500,600,700|Crete+Round:400italic" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" href="css/bootstrap.css" type="text/css" />
	<link rel="stylesheet" href="css/style.css" type="text/css" />
	<link rel="stylesheet" href="css/dark.css" type="text/css" />
	<link rel="stylesheet" href="css/font-icons.css" type="text/css" />
	<link rel="stylesheet" href="css/animate.css" type="text/css" />
	<link rel="stylesheet" href="css/magnific-popup.css" type="text/css" />
	<link rel="stylesheet" href="css/dt/jquery.dataTables.min.css" type="text/css" />
	 <link type="text/css" href="css/bootstrap.min.css" />
	<link type="text/css" href="css/bootstrap-timepicker.min.css" />
	<link rel="stylesheet" href="css/responsive.css" type="text/css" />
	<link rel="stylesheet" href="css/tabs.css">
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<style>
	.td{
		padding:0px !important;
	}
	.cta-cte{
		padding: 0px !important;
		padding-left:2px !important;
		font-size: 12px !important;

		
	}
	.tbl-numeros{
		font-size: 12px !important;
		padding: 0px !important;
		padding-right:3px !important;
		text-align: right;
	}
	</style>
	<?php
	include("favicon.php");
	?>
	<!-- Document Title
	============================================= -->
	<title>Presupuesto - Capex</title>	
</head>

<body class="stretched">

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper" class="clearfix">

		<!-- Header
		============================================= -->
		<?php 
		include("menu.php");
		 ?>

		

		<!-- Content
		============================================= -->
		<section id="content" style="margin-bottom: 0px;">

			<div class="content-wrap"  style="margin-top: -60px;">

				<div class="container clearfix">
					<div class="row rounded" id="divFechas" name="divFechas" style="display: none; background-color: yellow;">
							<div class="col-md-2" >
								<label>Fecha Inicio:</label><br/>
								<label id="lblfecha_inicio" name="lblfecha_inicio"></label>
							</div>
							<div class="col-md-2" >
								<label>Fecha Cierre:</label><br/>
								<label id="lblfecha_termino" name="lblfecha_termino"></label>
							</div>
							<div class="col-md-2" >
								<label>Montos deben ser en pesos.</label>
							</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<h3>Proyectos de Inversión</h3>
						</div>
					</div>
					<div class="row">
						<form id="frmpresupuesto" name="frmpresupuesto" class="nobottommargin" action="#" method="post">
							<div class="col-md-2">
								<label for="ano">Año:</label>
								<input type="text" id="ano" name="ano" value="" class="form-control" />
							</div>
							<div class="col-md-3">
								<label for="id_version">Version:</label>
								<select id="id_version" name="id_version" class="form-control">

								</select>
							</div>
							<div class="col-md-4">
								<label for="id_proyecto">Proyecto:</label>
								<select id="id_proyecto" name="id_proyecto" class="form-control">
									<option value="0">Seleccione...</option>
									<?php
									foreach($lst_proyecto as $p){
										?>
										<option value="<?php echo $p["id_proyecto"];?>"><?php echo $p["nombre"];?></option>
										<?php
									}
									?>
								</select>
							</div>
							<div class="col-md-4">
								<label for="id_ceco">Centro de costo:</label>
								<select id="id_ceco" name="id_ceco" class="form-control">
									<?php
									/*foreach($lst_ceco_usuario as $c){
										?>
										<option value="<?php echo $c["id_ceco"];?>"><?php echo $c["codigo_ceco"];?> - <?php echo $c["nombre_ceco"];?></option>
										<?php
									}*/
									?>
								</select>
							</div>
							<div class="col-md-4">
								<label for="tipo_tabla">Tipo: </label>
								<select class="form-control" name="tipo" id="tipo">
									<option value="CAPEX">Proyectos de Inversion</option>
									<option value="COPEX">Costos y Gastos Operacionales</option>
								</select>
							</div>
							<div class="col-md-4">
								<label for="id_descripcion">Categoria:</label>
								<select id="id_descripcion" name="id_descripcion" class="form-control">
								<?php
								//ahora ya no se pide que se muestren todas
								/*foreach($lst_descripcion as $d){
									?>
									<option value="<?php echo $d["id_descripcion"];?>"><?php echo $d["nombre_descripcion"];?></option>
									<?php
								}*/
								?>
								</select>
							</div>
							<!---->
							
						</div>
						<div class="row">
							<div class="col-md-12">
								<br/>
							</div>
						</div>
						<ul class="tab">
                          <li><a href="#" class="tablinks active" onclick="tab(event, 'ing_detallado')">Ingreso Detallado</a></li>
                          <li><a href="#" class="tablinks" onclick="tab(event, 'ing_prorrateado')">Ingreso Prorrateado</a></li>
                        </ul>
						<div id="ing_prorrateado" class="row tabcontent" style="padding:10px;border: 0px solid !important; padding-top:0px;">
							<div class="col-md-12" style="background-color:#dadada;">
								<div class="row" style="padding-top:15px;padding-bottom: 15px;">
									<div class="col-xs-3">
										<label for="id_cuenta_pr">Cuenta:</label>
										<select id="id_cuenta_pr" name="id_cuenta_pr" class="form-control">
										</select>
									</div>
									<div class="col-xs-2">
										<label for="mes_desde">Desde:</label>
										<select id="mes_desde" name="mes_desde" class="form-control">
											<option value="1">Enero</option>
											<option value="2">Febrero</option>
											<option value="3">Marzo</option>
											<option value="4">Abril</option>
											<option value="5">Mayo</option>
											<option value="6">Junio</option>
											<option value="7">Julio</option>
											<option value="8">Agosto</option>
											<option value="9">Septiembre</option>
											<option value="10">Octubre</option>
											<option value="11">Noviembre</option>
											<option value="12">Diciembre</option>
										</select>
									</div>
									<div class="col-xs-2">
										<label for="mes_hasta">Hasta:</label>
										<select id="mes_hasta" name="mes_hasta" class="form-control">
											<option value="1">Enero</option>
											<option value="2">Febrero</option>
											<option value="3">Marzo</option>
											<option value="4">Abril</option>
											<option value="5">Mayo</option>
											<option value="6">Junio</option>
											<option value="7">Julio</option>
											<option value="8">Agosto</option>
											<option value="9">Septiembre</option>
											<option value="10">Octubre</option>
											<option value="11">Noviembre</option>
											<option value="12">Diciembre</option>
										</select>
									</div>
									<div class="col-xs-2">
										<label for="monto_total">Monto total</label>
										<input type="text" id="monto_total" name="monto_total" value="" class="form-control input-sm" autocomplete="off"  />
									</div>
									<div class="col-xs-1">
										<label for="monto_total">Cuota mensual:</label>
										<label id="cuota_mensual" name="cuota_mensual">$0</label>
										<!--<input type="text" id="monto_total" name="monto_total" value="" class="form-control input-sm" autocomplete="off"  />-->
									</div>
									<div class="col-xs-2">

										<label style="display: none;" for="tipo_pr" >Agregar a :  </label>
										<select class="form-control" name="tipo_pr" id="tipo_pr" style="display: none;" >
											<option value="CAPEX">CAPEX</option>
											<option value="COPEX">OPEX</option>
										</select>
										<br/>
										<!--IRUZZ-->
										<?php
										//if($_SESSION["id_usuario"]==35 || $_SESSION["id_usuario"]==156 || $_SESSION["id_usuario"]==111 || $_SESSION["id_usuario"]==49){
										?>
										<button  class="button button-3d nomargin"  id="btnGuardarpresupuesto_pr" name="btnGuardarpresupuesto_pr" >+ Agregar</button>
										<?php
										//}
										?>
										<!--<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpresupuesto"  id="btnAgregarpresupuesto" name="btnAgregarpresupuesto" >+ Agregar</button>-->
										
									</div>
								</div>
								<div class="row" style="padding-bottom: 15px;">
									<div class="col-xs-12">
										<label for="glosa">Glosa (Justificación del gasto)</label>
										<input type="text" id="glosa_pr" name="glosa_pr" value="" class="form-control input-sm" autocomplete="off"  />
									</div>
								</div>
							</div>
						</div>
						<div id="ing_detallado" class="row tabcontent" style="display:block;padding:10px;padding-top:0px;border: 0px solid !important;background-color:#dadada;">
							<div class="col-xs-2" style="background-color:#dadada;">
								<div class="row">
									<div class="col-xs-12">
									<label for="id_cuenta">Cuenta:</label>
									<select id="id_cuenta" name="id_cuenta" class="form-control">
										
									</select>
									</div>
								</div>

							</div>
							<div class="col-xs-8" style="background-color:#dadada;">
								<div class="row">
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="enero">Enero:</label>
									<input type="text" id="enero" name="enero" value="" class="form-control input-sm txtValor" autocomplete="off"  />
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="febrero">Febrero:</label>
									<input type="text" id="febrero" name="febrero" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="marzo">Marzo:</label>
									<input type="text" id="marzo" name="marzo" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="abril">Abril:</label>
									<input type="text" id="abril" name="abril" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="mayo">Mayo:</label>
									<input type="text" id="mayo" name="mayo" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="junio">Junio:</label>
									<input type="text" id="junio" name="junio" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								</div>
								<div class="row">
									<div class="col-xs-2" style="border: 1px solid;">
									<label for="julio">Julio:</label>
									<input type="text" id="julio" name="julio" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="agosto">Agosto:</label>
									<input type="text" id="agosto" name="agosto" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="septiembre">Septiembre:</label>
									<input type="text" id="septiembre" name="septiembre" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="octubre">Octubre:</label>
									<input type="text" id="octubre" name="octubre" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="noviembre">Noviembre:</label>
									<input type="text" id="noviembre" name="noviembre" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								<div class="col-xs-2" style="border: 1px solid;">
									<label for="diciembre">Diciembre:</label>
									<input type="text" id="diciembre" name="diciembre" value="" class="form-control input-sm txtValor" autocomplete="off"/>
								</div>
								</div>
							</div>
							<div class="col-xs-2" style="background-color:#dadada;">
								<div class="col-md-12">
									<input type="hidden" id="id" name="id" value="" />
									
									<input type="hidden" id="categoria" name="categoria" value="" />
									<input type="hidden" id="accion" name="accion" value="nuevo" />
									
									<br/>
									<!--IRUZZ-->
									<?php
									//if($_SESSION["id_usuario"]==35 || $_SESSION["id_usuario"]==156 || $_SESSION["id_usuario"]==111 || $_SESSION["id_usuario"]==49){
									?>
									<button  class="button button-3d nomargin"  id="btnGuardarpresupuesto" name="btnGuardarpresupuesto" >+ Agregar</button>
									<?php
									//}
									?>
								</div>
								<div class="col-xs-2">
									<label for="id_cuenta">&nbsp; </label>
									
								</div>
							</div>
							<div class="row" style="padding-bottom: 15px;">
								<div class="col-xs-12">
									<label for="glosa">Glosa (Justificación del gasto)</label>
									<input type="text" id="glosa" name="glosa" value="" class="form-control input-sm" autocomplete="off"  />
								</div>
							</div>
						

				
						</form>
					</div>
					<div class="row">
						<div class="col-md-6" style="float: right;">
							
						</div>
					</div>
						<div class="col-md-12">
							<h5>CAPEX</h5>
						</div>
						<div class="col-xl-12">
							<table width="100%"  id="presupuesto-capex-grd" class="table-striped cell-border" style="width:100%">
								<thead>
									<tr>
										<th>Cuenta</th>
										<th>Ene</th>
										<th>Feb</th>
										<th>Mar</th>
										<th>Abr</th>
										<th>May</th>
										<th>Jun</th>
										<th>Jul</th>
										<th>Ago</th>
										<th>Sep</th>
										<th>Oct</th>
										<th>Nov</th>
										<th>Dic</th>
										<th>Total</th>
										<th>Acciones</th>
									</tr>
								</thead>
								<tfoot>
						            <tr>
						                <th>Total:</th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
										<th></th>
						            </tr>
						        </tfoot>
							</table>
						</div>
						<div class="col-md-12">
							<h5>OPEX</h5>
						</div>
						<div class="col-xl-12">
							<table width="100%"  id="presupuesto-opex-grd" class="table-striped cell-border" style="width:100%">
								<thead>
									<tr>
										<th>Cuenta</th>
										<th>Ene</th>
										<th>Feb</th>
										<th>Mar</th>
										<th>Abr</th>
										<th>May</th>
										<th>Jun</th>
										<th>Jul</th>
										<th>Ago</th>
										<th>Sep</th>
										<th>Oct</th>
										<th>Nov</th>
										<th>Dic</th>
										<th>Total</th>
										<th>Acciones</th>
									</tr>
								</thead>
								<tfoot>
						            <tr>
						                <th>Total:</th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
						                <th></th>
										<th></th>
						            </tr>
						        </tfoot>
							</table>
						</div>
						<div class="col-xl-12">
							<br/>
							<table id="tbl_total_global" name="tbl_total_global">
								<tr>
					            	<th colspan="12">
					            		Total Proyecto : 
					            	</th>
					            </tr>
								<tr>
					                
					                <th style="width: 100px;">Enero</th>
					                <th style="width: 100px;">Febrero</th>
					                <th style="width: 100px;">Marzo</th>
					                <th style="width: 100px;">Abril</th>
					                <th style="width: 100px;">Mayo</th>
					                <th style="width: 100px;">Junio</th>
					                <th style="width: 100px;">Julio</th>
					                <th style="width: 100px;">Agosto</th>
					                <th style="width: 100px;">Septiembre</th>
					                <th style="width: 100px;">Octubre</th>
					                <th style="width: 100px;">Noviembre</th>
					                <th style="width: 100px;">Diciembre</th>
					                <th style="width: 100px;">Total</th>
					            </tr>

					            <tr>
					                <th id="month_0"></th>
					                <th id="month_1"></th>
					                <th id="month_2"></th>
					                <th id="month_3"></th>
					                <th id="month_4"></th>
					                <th id="month_5"></th>
					                <th id="month_6"></th>
					                <th id="month_7"></th>
					                <th id="month_8"></th>
					                <th id="month_9"></th>
					                <th id="month_10"></th>
					                <th id="month_11"></th>
					                <th id="month_12"></th>
					            </tr>
					        </table>
						</div>
					</div>
				</div>

			</div>

		</section>

		<!-- Footer
		============================================= -->
		<?php include("footer.php");  ?><!-- #footer end -->

	</div><!-- #wrapper end -->
	
	<!-- Go To Top
	============================================= -->
	<div id="gotoTop" class="icon-angle-up"></div>
	
	<!-- External JavaScripts
	============================================= -->
	<script type="text/javascript" src="js/jquery.js"></script>
	<script type="text/javascript" src="js/plugins.js"></script>

	<!-- Footer Scripts
	============================================= -->
	<script type="text/javascript" src="js/functions.js"></script>
	<script type="text/javascript" src="js/jquery.validate.js"></script>
	<script type="text/javascript" src="js/dt/jquery.dataTables.min.js"></script>
	<script type="text/javascript" src="js/datepicker.js"></script>
	<script type="text/javascript" src="js/capex.js"></script>
	<script type="text/javascript" src="js/tabs.js"></script>
	<script src="js/autoNumeric.min.js"></script>
	<script>
		$('.txtValor').autoNumeric('init',{
			leadingZero: 'deny',
			allowDecimalPadding : 'false',
			decimalPlacesOverride:0,
			decimalCharacter : '.'
		});
		$('#monto_total').autoNumeric('init',{
			leadingZero: 'deny',
			allowDecimalPadding : 'false',
			decimalPlacesOverride:0,
			decimalCharacter : '.'
		});

		var tabla_sum = [0,0,0,0,0,0,0,0,0,0,0,0];
		$(document).ready(function() { printTotales(tabla_sum); });
	</script>

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpresupuesto" role="dialog" aria-labelledby="modalpresupuesto" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-body">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title" id="modalpresupuesto">presupuesto</h4>
					</div>
					<div class="modal-body">
						
					</div>
				</div>
			</div>
		</div>
	</div>
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalGlosa" role="dialog" aria-labelledby="modalGlosa" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-body">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="modalGlosaTitulo">Glosa</h4>
				</div>
				<div class="modal-body">
					<label id="lblGlosa" name="lblGlosa"></label>
				</div>
			</div>
		</div>
	</div>
</div>
</body>
</html>