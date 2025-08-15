<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Pp_boleta</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_boleta"  id="btnAgregarpp_boleta" name="btnAgregarpp_boleta" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="pp_boleta-grd">
					<thead>
						<tr>
							<th>Id_nomina</th>
							<th>Fecha_boleta</th>
							<th>Numero_boleta</th>
							<th>Total</th>
							<th>Impuesto</th>
							<th>Liquido</th>
							<th>Con_sin_impuesto</th>
							<th>Estado_boleta</th>
							<th>Usuario</th>
							<th>Fecha_actualizacion</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_boleta" role="dialog" aria-labelledby="modalpp_boleta" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_boleta">Pp_boleta</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_boleta" name="frmpp_boleta" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="id_nomina">Id nomina:</label>
									<input type="text" id="id_nomina" name="id_nomina" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_boleta">Fecha boleta:</label>
									<input type="text" id="fecha_boleta" name="fecha_boleta" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="numero_boleta">Numero boleta:</label>
									<input type="text" id="numero_boleta" name="numero_boleta" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="total">Total:</label>
									<input type="text" id="total" name="total" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="impuesto">Impuesto:</label>
									<input type="text" id="impuesto" name="impuesto" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="liquido">Liquido:</label>
									<input type="text" id="liquido" name="liquido" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="con_sin_impuesto">Con sin impuesto:</label>
									<input type="text" id="con_sin_impuesto" name="con_sin_impuesto" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="estado_boleta">Estado boleta:</label>
									<input type="text" id="estado_boleta" name="estado_boleta" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="usuario">Usuario:</label>
									<input type="text" id="usuario" name="usuario" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_actualizacion">Fecha actualizacion:</label>
									<input type="text" id="fecha_actualizacion" name="fecha_actualizacion" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_boleta" name="btnGuardarpp_boleta" value="">Guardar</button>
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

