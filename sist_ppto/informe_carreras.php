<?php
include_once("valida_session.php");
include_once("DAL/version.php");
include_once("DAL/proyecto.php");
include_once("DAL/ceco.php");
$version = new version();
$ceco = new ceco();
$proyecto = new proyecto();
$lst_proyecto = $proyecto->Todos();
$lst_ceco_usuario = $ceco->getByUsuarioCecoCategoria($_SESSION["id_usuario"]);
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
	<title>Informe de Alumnos por carreras</title>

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

				<div class="container clearfix" style="width:95%;">
					<h4>Informe de Alumnos por carreras</h4>
					<div class="row">
						<form id="frmInforme" name="frmInforme" method="post">
						<div class="col-md-12">
							<div class="col-md-2">
								<label for="ano">Año:</label>
								<input type="text" id="ano" name="ano" value="" class="form-control" />
							</div>
							<div class="col-md-3">
								<label for="id_version">Version:</label>
								<select id="id_version" name="id_version" class="form-control">
									
								</select>
							</div>
							<!--
							<div class="col-md-4">
								<label for="id_ceco">Centro de costo:</label>
								<select id="id_ceco" name="id_ceco" class="form-control">
									<option value="Todos">Todos</option>
									<?php
									/*
									foreach($lst_ceco_usuario as $c){
										?>
										<option value="<?php echo $c["id_ceco"];?>"><?php echo $c["codigo_ceco"];?> - <?php echo $c["nombre_ceco"];?></option>
										<?php
									}
									*/
									?>
								</select>
							</div>-->
							<!--
							<div class="col-md-4">
								<label for="id_ceco">Tipo Presupuesto:</label>
								<select id="tipo_presupuesto" name="tipo_presupuesto" class="form-control">
									<option value="0">Todos</option>
									<option value="1">Presupuesto</option>
									<option value="2">Presupuesto y Proyecto</option>
									<option value="3">Solo Proyectos</option>
									
								</select>
							</div>-->
						</div>
						</form>
						<div class="col-md-6" style="float: right;">
							<button  class="button button-3d nomargin" id="btnBuscar" name="btnBuscar" style="float: right;">Buscar</button>
							&nbsp;
							<button  class="button button-3d nomargin" id="btnExportar" name="btnExportar" style="float: right;">Exportar</button>
						</div>
						<div class="row">
							<div class="col-md-12">
								<br/>
							</div>
						</div>
						<div class="col-md-12">
							<table width="100%"  class="table-striped cell-border"  id="informe_carreras-grd" name="informe_carreras-grd">
								<thead>
									<tr>
										<th>ANO</th>
										<th>SEDE</th>
										<th>CODIGO_CECO</th>
										<th>CECO</th>
										<th>JORNADA</th>
										<th>ANTIGUO_normales_sem_1</th>
										<th>ANTIGUO_gratuidad_sem_1</th>
										<th>NUEVO_normales_sem_1</th>
										<th>NUEVO_gratuidad_sem_1</th>
										<th>CONTINUIDAD_normales_sem_1</th>
										<th>CONTINUIDAD_gratuidad_sem_1</th>
										<th>ANTIGUO_normales_sem_2</th>
										<th>ANTIGUO_gratuidad_sem_2</th>
										<th>NUEVO_normales_sem_2</th>
										<th>NUEVO_gratuidad_sem_2</th>
										<th>CONTINUIDAD_normales_sem_2</th>
										<th>CONTINUIDAD_gratuidad_sem_2</th>
									</tr>
								</thead>
								<tfoot>
									<tr>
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
										<th></th>
										<th></th>
										<th></th>
									</tr>
								</tfoot>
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
	<script type="text/javascript" src="js/informe_carreras.js"></script>

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalversion" role="dialog" aria-labelledby="modalversion" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-body">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title" id="modalversion">Version</h4>
					</div>
					<div class="modal-body">

					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>