<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Pp_nomina</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_nomina"  id="btnAgregarpp_nomina" name="btnAgregarpp_nomina" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="pp_nomina-grd">
					<thead>
						<tr>
							<th>Numero_nomina</th>
							<th>Descripcion</th>
							<th>Fecha_carga</th>
							<th>Tipo_nomina</th>
							<th>Mes_pago</th>
							<th>Cant_registros</th>
							<th>Total</th>
							<th>Estado_nomina</th>
							<th>Usuario</th>
							<th>Fecha_actualizacion</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_nomina" role="dialog" aria-labelledby="modalpp_nomina" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_nomina">Pp_nomina</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_nomina" name="frmpp_nomina" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="numero_nomina">Numero nomina:</label>
									<input type="text" id="numero_nomina" name="numero_nomina" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="descripcion">Descripcion:</label>
									<input type="text" id="descripcion" name="descripcion" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_carga">Fecha carga:</label>
									<input type="text" id="fecha_carga" name="fecha_carga" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="tipo_nomina">Tipo nomina:</label>
									<input type="text" id="tipo_nomina" name="tipo_nomina" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="mes_pago">Mes pago:</label>
									<input type="text" id="mes_pago" name="mes_pago" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="cant_registros">Cant registros:</label>
									<input type="text" id="cant_registros" name="cant_registros" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="total">Total:</label>
									<input type="text" id="total" name="total" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="estado_nomina">Estado nomina:</label>
									<input type="text" id="estado_nomina" name="estado_nomina" value="" class="form-control" />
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
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_nomina" name="btnGuardarpp_nomina" value="">Guardar</button>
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

