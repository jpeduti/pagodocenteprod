<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Cuenta_contable</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalcuenta_contable"  id="btnAgregarcuenta_contable" name="btnAgregarcuenta_contable" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="cuenta_contable-grd">
					<thead>
						<tr>
							<th>Codigo_cuenta_contable</th>
							<th>Nombre_cuenta_contable</th>
							<th>Descripcion_cuenta_contable</th>
							<th>Vigencia_cuenta_contable</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalcuenta_contable" role="dialog" aria-labelledby="modalcuenta_contable" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalcuenta_contable">Cuenta_contable</h4>
						</div>
						<div class="modal-body">
							<form id="frmcuenta_contable" name="frmcuenta_contable" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="codigo_cuenta_contable">Codigo_cuenta_contable:</label>
									<input type="text" id="codigo_cuenta_contable" name="codigo_cuenta_contable" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="nombre_cuenta_contable">Nombre_cuenta_contable:</label>
									<input type="text" id="nombre_cuenta_contable" name="nombre_cuenta_contable" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="descripcion_cuenta_contable">Descripcion_cuenta_contable:</label>
									<input type="text" id="descripcion_cuenta_contable" name="descripcion_cuenta_contable" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="vigencia_cuenta_contable">Vigencia_cuenta_contable:</label>
									<input type="text" id="vigencia_cuenta_contable" name="vigencia_cuenta_contable" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarcuenta_contable" name="btnGuardarcuenta_contable" value="">Guardar</button>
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

