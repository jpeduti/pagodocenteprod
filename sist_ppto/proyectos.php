<?php
include_once("valida_session.php");
include_once("DAL/proyecto.php");
$p=new proyecto();
$lst_tipos_proyecto = $p->traerTipos();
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
	<title>Proyectos</title>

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
					<h4>Proyectos</h4>
					<div class="row">
						<div class="col-md-6" style="float: right;">
							<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalproyecto"  id="btnAgregarproyecto" name="btnAgregarproyecto" style="float: right;">+ Agregar</button>
						</div>
						<div class="col-md-12">
							<p></p>
						</div>
						<div class="col-md-12">
							<table width="100%"  id="proyecto-grd">
								<thead>
									<tr>
										<th>Nombre</th>
										<th>Descripcion</th>
										<th>Año</th>
										<th>Fecha inicio</th>
										<th>Fecha termino</th>
										<th>Estado</th>
										<th>Tipo</th>
										<th>Ceco</th>
										<?php
										if($_SESSION["perfil"]=='admin'){
										?>
										<th>Categorias</th>
										<?php
										}
										?>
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
	<script type="text/javascript" src="js/proyecto.js"></script>
	<script>
	
	
	</script>

<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalproyecto" role="dialog" aria-labelledby="modalproyecto" aria-hidden="true">
		<div class="modal-dialog modal-lg">
			<div class="modal-body">
				<div class="modal-content">
					<div class="modal-header">
						<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
						<h4 class="modal-title" id="modalproyecto">Proyecto</h4>
					</div>
					<div class="modal-body">
						<form id="frmproyecto" name="frmproyecto" class="nobottommargin" action="#" method="post">
							<div class="row">
								<div class="col-md-4">
									<label for="nombre">Nombre:</label>
									<input type="text" id="nombre" name="nombre" value="" class="form-control" autocomplete="off" />
								</div>
								<div class="col-md-4">
									<label for="ano">Año:</label>
									<input type="text" id="ano" name="ano" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="tipo_proyecto">Tipo Proyecto:</label>
									<select id="tipo_proyecto" name="tipo_proyecto" class="form-control">
										<?php
										foreach ($lst_tipos_proyecto as $t) {
										?>
										<option value="<?php echo $t["id_tipo_proyecto"] ?>"><?php echo $t["nombre_tipo_proyecto"] ?></option>
										<?php
										}
										?>
									</select>
								</div>
							</div>
							<div class="row">
								<div class="col-md-12">
									<label for="descripcion">Descripcion:</label>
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
									<label for="fecha_termino">Fecha termino:</label>
									<input type="text" id="fecha_termino" name="fecha_termino" value="" class="form-control" />
								</div>
								<div class="col-md-6">
									<label id="lblUsuario" name="lblUsuario" for="nombre_piso_origen">Usuario:</label>
									<input type="hidden" id="id_usuario_asigna" name="id_usuario_asigna" />
									<div class="input-group">
									   <input type="text" id="nombre_usuario" name="nombre_usuario" value="" class="form-control" readonly="readonly" />
									   <span class="input-group-btn">
									        <button id="btnBuscarUsuario" class="btn btn-default" type="button"><i class="glyphicon glyphicon-search"></i> Buscar Usuario</button>
									   </span>
									</div>
								</div>
								<?php
								if($_SESSION["perfil"]=='adminx'){
								?>
								<div class="col-md-4">
									<label for="estado_proyecto">Estado Proyecto:</label>
									<select id="estado_proyecto" name="estado_proyecto" class="form-control">
										<option value="2">Autorizado</option>
										<option value="1">Ingresado</option>
										<option value="3">Rechazado</option>
									</select>
								</div>
								<?php
								}
								?>
							</div>
							<div class="col-md-12">
								<br/>
							</div>
							<div class="col_full nobottommargin">
								<button class="button button-3d button-black nomargin" id="btnGuardarproyecto" name="btnGuardarproyecto" value="">Guardar</button>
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
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal_cecos" role="dialog" aria-labelledby="modal_cecos" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-body">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="titulo_modal_cecos">Cecos asociados a : </h4>
					<input type="hidden" name="id_proyecto_ceco" id="id_proyecto_ceco">
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-xs-6" >
							<div style="border: 1px solid;">
							<table width="100%" class="table-striped cell-border"  id="proyecto_ceco-grd">
								<thead>
									<tr>
										<th>Codigo</th>
										<th>Ceco</th>
										<th>Seleccionar</th>
									</tr>
								</thead>
							</table>
							</div>
						</div>
						<div class="col-xs-6" >
							<div style="border: 1px solid;">
								<table width="100%" class="table-striped cell-border" id="proyecto_ceco_asociado-grd">
									<thead>
										<tr>
											<th>Codigo</th>
											<th>Ceco</th>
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
</div>
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal_categorias" role="dialog" aria-labelledby="modal_categorias" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-body">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="titulo_modal_categorias">Categorias asociadas a : </h4>
					<input type="hidden" name="id_proyecto_categoria" id="id_proyecto_categoria">
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-xs-6" >
							<div style="border: 1px solid;">
								<table width="100%" class="table-striped cell-border"  id="proyecto_categoria-grd">
									<thead>
										<tr>
											<th>Categoria</th>
											<th>Tipo</th>
											<th>Seleccionar</th>
										</tr>
									</thead>
								</table>
							</div>
						</div>
						<div class="col-xs-6" >
							<div style="border: 1px solid;">
								<table width="100%" class="table-striped cell-border" id="proyecto_categoria_asociado-grd">
									<thead>
										<tr>
											<th>Categoria</th>
											<th>Tipo</th>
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
</div>
<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modal_usuario" role="dialog" aria-labelledby="modal_usuario" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-body">
			<div class="modal-content">
				<div class="modal-header">
					<button type="button" class="close" data-dismiss="modal" id="cerrar_modal_usuario" aria-hidden="true">&times;</button>
					<h4 class="modal-title" id="titulo_modal_usuariois">Usuarios</h4>
				</div>
				<div class="modal-body">
					<div class="row">
						<div class="col-xs-12" >
							<div style="border: 1px solid;">
								<table width="100%" class="table-striped cell-border"  id="usuario-proyecto-grd">
									<thead>
										<tr>
											<th>Nombre</th>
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
</div>
</body>
</html>