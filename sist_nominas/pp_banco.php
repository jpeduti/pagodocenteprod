<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Pp_banco</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_banco"  id="btnAgregarpp_banco" name="btnAgregarpp_banco" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="pp_banco-grd">
					<thead>
						<tr>
							<th>Nombre_banco</th>
							<th>Codigo_banco</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_banco" role="dialog" aria-labelledby="modalpp_banco" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_banco">Pp_banco</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_banco" name="frmpp_banco" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="nombre_banco">Nombre banco:</label>
									<input type="text" id="nombre_banco" name="nombre_banco" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="codigo_banco">Codigo banco:</label>
									<input type="text" id="codigo_banco" name="codigo_banco" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_banco" name="btnGuardarpp_banco" value="">Guardar</button>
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

