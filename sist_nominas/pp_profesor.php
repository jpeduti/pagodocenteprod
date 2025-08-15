<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Pp_profesor</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_profesor"  id="btnAgregarpp_profesor" name="btnAgregarpp_profesor" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="pp_profesor-grd">
					<thead>
						<tr>
							<th>Rut</th>
							<th>Nombre</th>
							<th>Paterno</th>
							<th>Materno</th>
							<th>Id_banco</th>
							<th>Cta_banco</th>
							<th>Clave_umas</th>
							<th>Fecha_actualizacion</th>
							<th>Usuario</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_profesor" role="dialog" aria-labelledby="modalpp_profesor" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_profesor">Pp_profesor</h4>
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
									<label for="paterno">Paterno:</label>
									<input type="text" id="paterno" name="paterno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="materno">Materno:</label>
									<input type="text" id="materno" name="materno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_banco">Id banco:</label>
									<input type="text" id="id_banco" name="id_banco" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="cta_banco">Cta banco:</label>
									<input type="text" id="cta_banco" name="cta_banco" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="clave_umas">Clave umas:</label>
									<input type="text" id="clave_umas" name="clave_umas" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_actualizacion">Fecha actualizacion:</label>
									<input type="text" id="fecha_actualizacion" name="fecha_actualizacion" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="usuario">Usuario:</label>
									<input type="text" id="usuario" name="usuario" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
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
	</body>
</html>

