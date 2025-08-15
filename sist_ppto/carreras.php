<?php
//include_once("valida_session.php");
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
	<title>Carreras</title>

</head>

<body class="stretched">

	<!-- Document Wrapper
	============================================= -->
	<div id="wrapper" class="clearfix">

		<!-- Header
		============================================= -->
		<?php 
		//include("menu.php");
		 ?>

		

		<!-- Content
		============================================= -->
		<section id="content" style="margin-bottom: 0px;">

			<div class="content-wrap">

				<div class="container clearfix">
					<h4>Carreras</h4>
					<div class="row">
						<div class="col-md-6" style="float: right;">
							<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalcarrera"  id="btnAgregarcarrera" name="btnAgregarcarrera" style="float: right;">+ Agregar</button>
						</div>
						<div class="col-md-12">
							<p></p>
						</div>
						<div class="col-md-12">
							<table width="100%"  id="carrera-grd">
								<thead>
									<tr>
										<th>Codigo carrera</th>
										<th>Nombre carrera</th>
										<th>Jornada</th>
										<th>Sede</th>
										<th>Año</th>
										<th>Monto Arancel</th>
										<th>Monto Arancel Referencial</th>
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
	<script type="text/javascript" src="js/carrera.js"></script>
	<script>
	
	
	</script>

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalcarrera" role="dialog" aria-labelledby="modalcarrera" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-body">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="modalcarrera">Carrera</h4>
				</div>
				<div class="modal-body">
					<form id="frmcarrera" name="frmcarrera" class="nobottommargin" action="#" method="post">
						<div class="col-md-4">
							<label for="codigo_carrera">Codigo carrera:</label>
							<input type="text" id="codigo_carrera" name="codigo_carrera" value="" class="form-control" />
						</div>
						<div class="col-md-4">
							<label for="nombre_carrera">Nombre carrera:</label>
							<input type="text" id="nombre_carrera" name="nombre_carrera" value="" class="form-control" />
						</div>
						<div class="col-md-4">
							<label for="jornada">Jornada:</label>
							<input type="text" id="jornada" name="jornada" value="" class="form-control" />
						</div>
						<div class="col-md-4">
							<label for="sede">Sede:</label>
							<input type="text" id="sede" name="sede" value="" class="form-control" />
						</div>
						<div class="col-md-4">
							<label for="sede">Monto Arancel:</label>
							<input type="text" id="monto_arancel" name="monto_arancel" value="" class="form-control" />
						</div>
						<div class="col-md-4">
							<label for="sede">Monto Arancel Referencial:</label>
							<input type="text" id="monto_arancel_referencia" name="monto_arancel_referencia" value="" class="form-control" />
						</div>
						<div class="col_full nobottommargin">
							<button class="button button-3d button-black nomargin" id="btnGuardarcarrera" name="btnGuardarcarrera" value="">Guardar</button>
							<div id="mensaje"></div>
							<input type="hidden" id="id" name="id" value="" />
							<input type="hidden" id="accion" name="accion" value="nuevo" />
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
</div>
</body>
</html>