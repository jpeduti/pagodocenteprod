<?php
include_once("valida_session.php");
include_once("DAL/tipo_presupuesto.php");
$tipo_presupuesto = new tipo_presupuesto();
$res_tipo_presupuesto = $tipo_presupuesto->Todos();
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
	<?php
	include("favicon.php");
	?>
	<!-- Document Title
	============================================= -->
	<title>Versiones</title>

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
					<h4>Version</h4>
					<div class="row">
						<div class="col-md-6" style="float: right;">
							<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalversion"  id="btnAgregarversion" name="btnAgregarversion" style="float: right;">+ Agregar</button>
						</div>
						<div class="col-md-12">
							<p></p>
						</div>
						<div class="col-md-12">
							<table width="100%"  id="version-grd">
								<thead>
									<tr>
										<th>Ano</th>
										<th>Descripción</th>
										<th>Fecha inicio</th>
										<th>Fecha termino</th>
										<th>Fecha inicio modificación</th>
										<th>Fecha termino modificación</th>
										<th>Version Final</th>
										<th>Tipo Presupuesto</th>
										<th>Acciones</th>
									</tr>
								</thead>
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
	<script type="text/javascript" src="js/version.js"></script>
	<script>
	
	
	</script>

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalversion" role="dialog" aria-labelledby="modalversion" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-body">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title" id="modalversion">Version</h4>
					</div>
					<div class="modal-body">
						<form id="frmversion" name="frmversion" class="nobottommargin" action="#" method="post">
							<div class="row">
								<div class="col-md-4">
									<label for="ano">Año:</label>
									<input type="text" id="ano" name="ano" value="" class="form-control" />
								</div>
								
							</div>
							<div class="row">
								<div class="col-md-12">
									<label for="descripcion">Descripción:</label>
									<textarea rows="2" id="descripcion" name="descripcion" value="" class="form-control"></textarea>
								</div>
							</div>
							<div class="row">
								<div class="col-md-4">
									<label for="fecha_inicio">Fecha inicio:</label>
									<input type="text" id="fecha_inicio" name="fecha_inicio" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_termino">Fecha termino:</label>
									<input type="text" id="fecha_termino" name="fecha_termino" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_inicio_modificacion">Fecha inicio modificacion:</label>
									<input type="text" id="fecha_inicio_modificacion" name="fecha_inicio_modificacion" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_termino_modificacion">Fecha termino modificacion:</label>
									<input type="text" id="fecha_termino_modificacion" name="fecha_termino_modificacion" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="version_final">Version final:</label>
									
									<select id="version_final" name="version_final" class="form-control">
											<option  value="S">Si</option>
											<option  value="0">No</option>
										</select>
								</div>
								<div class="col-md-4">
									<label for="id_tipo_presupuesto">Tipo Presupuesto:</label>
									
									<select id="id_tipo_presupuesto" name="id_tipo_presupuesto" class="form-control">
										<?php
										foreach($res_tipo_presupuesto as $t){
											?>
											<option value="<?php echo $t["id_tipo_presupuesto"];?>"><?php echo $t["tipo_presupuesto"];?></option>
											<?php
										}
										
										?>
									</select>
								</div>
								<div class="col-md-12">
									<br/>
								</div>
								<div class="row">
									<div class="col-md-12">
										
											<button class="button button-3d button-black nomargin" id="btnGuardarversion" name="btnGuardarversion" value="">Guardar</button>
											<div id="mensaje"></div>
											<input type="hidden" id="id" name="id" value="" />
											<input type="hidden" id="accion" name="accion" value="nuevo" />
										
									</div>
								</div>
							</div>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
</body>
</html>