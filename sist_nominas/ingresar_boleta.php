<?php
include_once("valida_session.php");
include_once("DAL/pp_nomina.php");
$pp_nomina = new pp_nomina();
$res_nomina = $pp_nomina->buscarIdMd5($_GET["nid"]);
$res_nomina=$res_nomina[0];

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
			<form id="frmpp_boleta" name="frmpp_boleta" class="nobottommargin" action="#" method="post">
				<div class="container clearfix">
					<div class="row">
						<div class="col-md-2">
						</div>
						<div class="col-md-10">
							<h4>Ingreso boleta</h4>
						</div>
						<div class="col-md-2">
						</div>
					</div>
					<div class="row">
						<div class="col-md-2">
						</div>
						<div class="col-md-10">
							<div class="row">
								<div class="col-md-2">
									<label for="fecha_boleta">Fecha boleta:</label>
									<input type="text" id="fecha_boleta" name="fecha_boleta" value="" class="form-control" />
								</div>
								<div class="col-md-2">
									<label for="numero_boleta">Numero boleta:</label>
									<input type="text" id="numero_boleta" name="numero_boleta" value="" class="form-control" />
								</div>
								<div class="col-md-2">
									<label for="total">Total:</label>
									<input type="text" id="total" name="total" value="<?php echo $_GET["total"];?>" class="form-control" disabled="disabled" />
								</div>
								
								<div class="col-md-2">
									<label for="con_sin_impuesto">Impuesto:</label>
									<select id="con_sin_impuesto" name="con_sin_impuesto" class="form-control">
										<option value="0">Sin retencion</option>
										<option value="11.5">11.5</option>
										<option value="14.5">14.5</option>
									</select>
								</div>
							</div>
							<div class="row">
								<div class="col-md-2">
									<label for="impuesto">Impuesto:</label>
									<input type="text" id="impuesto" name="impuesto" value="" class="form-control" disabled="disabled" />
								</div>
								<div class="col-md-2">
									<label for="liquido">Liquido:</label>
									<input type="text" id="liquido" name="liquido" value="" class="form-control" disabled="disabled" />
								</div>
							</div>
						</div>
						<div class="col-md-2">
						</div>
					</div>
					<div class="row">
						<div class="col-md-2">
						</div>
						<div class="col-md-10">
							<br/>
							<button style="float: left;" class="button button-3d button-black nomargin" id="btnGuardarpp_boleta" name="btnGuardarpp_boleta" value="">Guardar</button>
							<div id="mensaje"></div>
							<input type="hidden" id="id" name="id" value="" />
							<input type="hidden" id="id_nomina" name="id_nomina" value="<?php echo $res_nomina["id_nomina"];?>"/>
							<input type="hidden" id="rut" name="rut" value="<?php echo $_GET["pid"];?>"/>
							<input type="hidden" id="nid" name="nid" value="<?php echo $_GET["nid"];?>"/>
							<input type="hidden" id="accion" name="accion" value="nuevo" />
						</div>
						<div class="col-md-2">
						</div>
					</div>
				</div>
			</form>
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
	<script type="text/javascript" src="js/pp_boleta.js"></script>
	<script>
		$(document).ready(function() {

			$('#fecha_boleta').datepicker({
			   autoclose: true,
			   format: "dd-mm-yyyy",
			   months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
			});
			$('#con_sin_impuesto').on('click',function(){
				var impuesto = $('#con_sin_impuesto').val();
				if(impuesto==11.5){
					var im = $('#total').val() * 0.885;
					$('#impuesto').val(im);
					$('#liquido').val($('#total').val()-im);
				}
				if(impuesto==14.5){
					var im = $('#total').val() * 0.855;
					$('#impuesto').val(im);
					$('#liquido').val($('#total').val()-im);
				}
				if(impuesto==0){
					$('#liquido').val($('#total').val());
					$('#impuesto').val(0);
				}
			});
		});
	</script>
</body>
</html>