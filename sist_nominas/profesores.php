<?php
include_once("valida_session.php");
include_once("DAL/pp_banco.php");
$pp_banco = new pp_banco();

$lst_bancos = $pp_banco->Todos();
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
	//include("favicon.php");
	?>
	<!-- Document Title
	============================================= -->
	<title>Sistema Nominas</title>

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
					<div class="row">
						<div class="col-md-12">
							<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_profesor"  id="btnAgregarpp_profesor" name="btnAgregarpp_profesor" style="float: right;">+ Agregar</button>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<br/>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<table width="100%"  id="pp_profesor-grd">
								<thead>
									<tr>
										<th>Rut</th>
										<th>Nombre</th>
										<th>Apellido Paterno</th>
										<th>Apellido Materno</th>
										<th>Banco</th>
										<th>Cta. banco</th>
										
										
										<th>Acciones</th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
				</div>

			</div>

		</section>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_profesor" role="dialog" aria-labelledby="modalpp_profesor" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_profesor">Profesor</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_profesor" name="frmpp_profesor" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="rut">Rut:</label>
									<input type="text" id="rut" name="rut" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="nombre">Nombre:</label>
									<input type="text" id="nombre" name="nombre" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="paterno">Apellido Paterno:</label>
									<input type="text" id="paterno" name="paterno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="materno">Apellido Materno:</label>
									<input type="text" id="materno" name="materno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_banco">Banco:</label>
									<select name="id_banco" id="id_banco" class="form-control">
									<?php
									foreach($lst_bancos as $i){
									?>
										<option value="<?php echo $i["id_banco"];?>"><?php echo $i["nombre_banco"];?></option>
									<?php
									}
									?>
									</select>
								</div>
								<div class="col-md-4">
									<label for="cta_banco">Cuenta banco:</label>
									<input type="text" id="cta_banco" name="cta_banco" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<br/>
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_profesor" name="btnGuardarpp_profesor" value="">Guardar</button>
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
	<script type="text/javascript" src="js/pp_profesor.js"></script>
	
	<script>
		$(document).ready(function() {
			$('#cta_banco').on('input', function () { 
	    		this.value = this.value.replace(/[^0-9]/g,'');
			});
		});
	
	</script>
</body>
</html>
