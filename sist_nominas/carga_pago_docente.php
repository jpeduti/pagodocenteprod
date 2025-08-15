<?php
include_once("valida_session.php");
include_once("DAL/pp_tipo_nomina.php");
$tipo_nomina = new pp_tipo_nomina();
$lst_tipo_nomina = $tipo_nomina->Todos();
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
						<div class="col-md-12" align="left">
							<h4>Carga nomina</h4>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12" align="left">
							<form action="php/carga_pago_docente.php" method="post" enctype="multipart/form-data">
								<div class="col-md-4">
									<label for="numero_nomina">Numero nomina:</label>
									<input type="number" id="numero_nomina" name="numero_nomina" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_carga">Fecha carga:</label>
									<input type="text" id="fecha_carga" name="fecha_carga" value="<?php echo date("d-m-Y");?>" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="tipo_nomina">Tipo nomina:</label>
									<select id="tipo_nomina" name="tipo_nomina" class="form-control">
										<?php 
										foreach($lst_tipo_nomina as $i){
										?>
										<option value="<?php echo $i["tipo_nomina"];?>"><?php echo $i["tipo_nomina"];?></option>
										<?php 
										}
										?>
									</select>
								</div>

								<div class="col-md-2">
									<label for="mes_p">Mes pago:</label>
									<select name="mes_p" id="mes_p" class="form-control">
										<?php
										$sel='';
										for($x=1;$x<13;$x++){
											if(date("m")==$x){
												$sel=' selected="selected" ';
											}else{
												$sel='';
											}
										?>
										<option <?php echo $sel;?>  value="<?php echo $x; ?>"><?php echo $x; ?></option>
										
										<?php 
										}
										?>
									</select>
								</div>
								<div class="col-md-2">
									<label for="ano_p">Año pago:</label>
									<input type="text" id="ano_p" name="ano_p" value="<?php echo date("Y");?>" class="form-control" />
								</div>
								<!--
								<div class="col-md-4">
									<label for="total">Total:</label>
									<input type="text" id="total" name="total" value="" class="form-control" />
								</div>-->
								<div class="col-md-4">
							  		<label for="estado_nomina">Seleccione archivo:</label>
							  		<input type="file" name="archivo" id="archivo">
							  		<br/>
							  	</div>
							  	<div class="col-md-12">
									<label for="descripcion">Descripcion:</label>
									<textarea id="descripcion" name="descripcion" value="" class="form-control"></textarea>
								</div>
							  	<input style="float: right;" class="button button-3d " type="submit" value="Subir" name="submit">
							</form>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<br/>
						</div>
					</div>
					<div class="row">
						<h4>Nominas cargadas</h4>
						<div class="col-md-12">
							<table width="100%"  id="pp_nomina-grd">
								<thead>
									<tr>
										<th>Nº nomina</th>
										<th>Descripcion</th>
										<th>Fecha carga</th>
										<th>Tipo nomina</th>
										<th>Mes pago</th>
										<th>Cant registros</th>
										<th>Total</th>
										<th>Estado</th>
										<th>Usuario</th>
										<th>Fecha actualizacion</th>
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
	<script type="text/javascript" src="js/pp_nomina.js"></script>
	
	<script>
	$('#fecha_carga').datepicker({
	   autoclose: true,
	   format: "dd-mm-yyyy",
	   months: ['Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio', 'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'],
	});
	
	</script>
</body>
</html>