<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Presupuesto</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpresupuesto"  id="btnAgregarpresupuesto" name="btnAgregarpresupuesto" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="presupuesto-grd">
					<thead>
						<tr>
							<th>Id_tipo_presupuesto</th>
							<th>Tipo</th>
							<th>Categoria</th>
							<th>Id_ceco</th>
							<th>Id_cuenta</th>
							<th>Id_descripcion</th>
							<th>Id_proyecto</th>
							<th>Id_version</th>
							<th>Ano</th>
							<th>Total</th>
							<th>Enero</th>
							<th>Febrero</th>
							<th>Marzo</th>
							<th>Abril</th>
							<th>Mayo</th>
							<th>Junio</th>
							<th>Julio</th>
							<th>Agosto</th>
							<th>Septiembre</th>
							<th>Octubre</th>
							<th>Noviembre</th>
							<th>Diciembre</th>
							<th>Id_usuario</th>
							<th>Fecha_actualizacion</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpresupuesto" role="dialog" aria-labelledby="modalpresupuesto" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpresupuesto">Presupuesto</h4>
						</div>
						<div class="modal-body">
							<form id="frmpresupuesto" name="frmpresupuesto" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="id_tipo_presupuesto">Id_tipo_presupuesto:</label>
									<input type="text" id="id_tipo_presupuesto" name="id_tipo_presupuesto" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="tipo">Tipo:</label>
									<input type="text" id="tipo" name="tipo" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="categoria">Categoria:</label>
									<input type="text" id="categoria" name="categoria" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_ceco">Id_ceco:</label>
									<input type="text" id="id_ceco" name="id_ceco" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_cuenta">Id_cuenta:</label>
									<input type="text" id="id_cuenta" name="id_cuenta" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_descripcion">Id_descripcion:</label>
									<input type="text" id="id_descripcion" name="id_descripcion" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_proyecto">Id_proyecto:</label>
									<input type="text" id="id_proyecto" name="id_proyecto" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_version">Id_version:</label>
									<input type="text" id="id_version" name="id_version" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="ano">Ano:</label>
									<input type="text" id="ano" name="ano" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="total">Total:</label>
									<input type="text" id="total" name="total" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="enero">Enero:</label>
									<input type="text" id="enero" name="enero" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="febrero">Febrero:</label>
									<input type="text" id="febrero" name="febrero" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="marzo">Marzo:</label>
									<input type="text" id="marzo" name="marzo" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="abril">Abril:</label>
									<input type="text" id="abril" name="abril" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="mayo">Mayo:</label>
									<input type="text" id="mayo" name="mayo" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="junio">Junio:</label>
									<input type="text" id="junio" name="junio" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="julio">Julio:</label>
									<input type="text" id="julio" name="julio" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="agosto">Agosto:</label>
									<input type="text" id="agosto" name="agosto" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="septiembre">Septiembre:</label>
									<input type="text" id="septiembre" name="septiembre" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="octubre">Octubre:</label>
									<input type="text" id="octubre" name="octubre" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="noviembre">Noviembre:</label>
									<input type="text" id="noviembre" name="noviembre" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="diciembre">Diciembre:</label>
									<input type="text" id="diciembre" name="diciembre" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_usuario">Id_usuario:</label>
									<input type="text" id="id_usuario" name="id_usuario" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_actualizacion">Fecha_actualizacion:</label>
									<input type="text" id="fecha_actualizacion" name="fecha_actualizacion" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarpresupuesto" name="btnGuardarpresupuesto" value="">Guardar</button>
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

