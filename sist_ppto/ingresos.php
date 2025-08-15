<?php
include_once("valida_session.php");
include_once("DAL/ceco.php");
$ceco = new ceco();
$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoriaCarrera($_SESSION["id_usuario"]);
$_SESSION["lst_cecos_usuario"]=$lst_ceco_usuario;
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
	}
	</style>
	<?php
	include("favicon.php");
	?>
	<!-- Document Title
	============================================= -->
	<title>Ingresos</title>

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

			<div class="content-wrap">

				<div class="container clearfix">
					<h4>Ingresos Programas Carreras
					</h4>
					
						<form name="frmingreso" id="frmingreso">
							<div class="row">
								<div class="col-xs-2">
									<label for="ano">Año:</label>
									<input type="text" id="ano" name="ano" value="" class="form-control" />
								</div>
								<div class="col-xs-3">
									<label for="id_version">Version:</label>
									<select id="id_version" name="id_version" class="form-control">

									</select>
								</div>
								<div class="col-md-4">
									<label for="id_ceco">Centro de costo:</label>
									<select id="id_ceco" name="id_ceco" class="form-control">
										<?php
										foreach($lst_ceco_usuario as $c){
											?>
											<option value="<?php echo $c["id_ceco"];?>"><?php echo $c["codigo_ceco"];?> - <?php echo $c["nombre_ceco"];?></option>
											<?php
										}
										?>
									</select>
								</div>
								
							</div>
							<div class="row">
								<div class="col-xs-6">
									<label id="lblCarrera" name="lblCarrera" for="id_carrera">Carrera:</label>
									<input type="hidden" id="id_carrera" name="id_carrera" value="" class="form-control" />
									<div class="input-group">
									   <input type="text" id="codigo_carrera" name="codigo_carrera" value="" class="form-control" />

									   <span class="input-group-btn">
									        <button id="btnBuscarCarrera" class="btn btn-default" type="button">Buscar Carrera</button>
									   </span>
									</div>
								</div>
								<div class="col-xs-2">
									<label for="cantidad">Periodo:</label>
									<select id="periodo" name="periodo" class="form-control">
										<option value="1">1</option>
										<option value="2">2</option>
									</select>
								</div>
								<div class="col-xs-2">
									<label for="cantidad">Tipo Alumno:</label>
									<select id="tipo_alumno" name="tipo_alumno" class="form-control">
										<option value="1">Antiguo</option>
										<option value="2">Nuevo</option>
										<option value="3">Continuidad</option>
									</select>
								</div>
							</div>
							<div class="row">
								<div class="col-xs-4">
									<label for="cantidad">Número de Alumnos Regulares (Meta):</label>
									<input type="number" id="cantidad" name="cantidad" value="" class="form-control" />
								</div>
								<div class="col-xs-4">
									<label for="cantidad">Número de Alumnos Gratuidad (Meta):</label>
									<input type="number" id="cantidad_alumnos_gratuidad" name="cantidad_alumnos_gratuidad" value="" class="form-control" />
								</div>
								<div class="col-xs-4">
									<label for="valor_matricula">Valor Matrícula:</label>
									<input type="text" id="valor_matricula" name="valor_matricula" value="" class="form-control" readonly="readonly" />
									
								</div>
							</div>
							<div class="row">
								<div class="col-xs-4">
									<label for="cantidad">Monto Arancel Lista:</label>
									<label id="lblMonto_arancel">$0</label>
									
								</div>
								<div class="col-xs-4">
									<label for="cantidad">Monto Arancel Regulado:</label>
									<label id="lblMonto_arancel_referencial">$0</label>
									
								</div>
								
							</div>
						</div>
						<input type="hidden" id="accion" name="accion" value="nuevo" />
						<input type="hidden" id="id" name="id" value="" />
						</form>
			
			






						<div class="col-xs-6" style="float: right;">
							<!--IRUZZ-->
							<?php
							if($_SESSION["id_usuario"]==35 || $_SESSION["id_usuario"]==156 || $_SESSION["id_usuario"]==179
								|| $_SESSION["id_usuario"]==44
								|| $_SESSION["id_usuario"]==40
								|| $_SESSION["id_usuario"]==49
								|| $_SESSION["id_usuario"]==43
								|| $_SESSION["id_usuario"]==188
								|| $_SESSION["id_usuario"]==39
								|| $_SESSION["id_usuario"]==33
								|| $_SESSION["id_usuario"]==37
								|| $_SESSION["id_usuario"]==88
								|| $_SESSION["id_usuario"]==138
						){
							?>
							<button  class="button button-3d nomargin" id="btnGuardaringreso" name="btnGuardaringreso" >+ Agregar</button>
							<?php 
							}
							?>
						</div>
						<div class="col-xs-12">
							<p></p>
						</div>
						<div class="col-xs-12">
							<table width="100%" class="table-striped cell-border"  id="ingreso-grd">
								<thead>
									<tr>
										<th>CECO</th>
										<th>Carrera</th>
										<th>Codigo Carrera</th>
										<th>Jornada</th>
										<th>Sede</th>
										<th>Año</th>
										<th>Periodo</th>
										<th>Tipo Alumno</th>
										<th>Numero Alumnos Regular</th>
										<th>Numero Alumnos Gratuidad</th>
										<th>Arancel Lista</th>
										<th>Arancel Regulado</th>
										<th>Valor Matricula</th>
										<th>Total</th>
										
										<th>Acciones</th>
									</tr>
								</thead>
							</table>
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
	<script type="text/javascript" src="js/ingreso.js"></script>
	<script>
	
	
	</script>
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal_busca_carrera" role="dialog" aria-labelledby="modal_busca_carrera" aria-hidden="true" >
	<div class="modal-dialog modal-lg" style="width: 80% !important;">
		<div class="modal-body">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="titulo_modal_buscar_carrera">Buscar Carrera</h4>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-xs-12">
							<table width="100%"  id="buscar-carrera-grd">
								<thead>
									<tr>
										<th>Codigo_carrera</th>
										<th>Nombre_carrera</th>
										<th>Jornada</th>
										<th>Sede</th>
										<th>Año</th>
										<th>Monto Arancel</th>
										<th>Monto Arancel Regulado</th>
										<th>Valor Marícula</th>
										<th>Seleccionar</th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>


</body>
</html>