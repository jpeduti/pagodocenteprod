<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Ceco</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalceco"  id="btnAgregarceco" name="btnAgregarceco" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="ceco-grd">
					<thead>
						<tr>
							<th>Codigo_ceco</th>
							<th>Nombre_ceco</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalceco" role="dialog" aria-labelledby="modalceco" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalceco">Ceco</h4>
						</div>
						<div class="modal-body">
							<form id="frmceco" name="frmceco" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="codigo_ceco">Codigo_ceco:</label>
									<input type="text" id="codigo_ceco" name="codigo_ceco" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="nombre_ceco">Nombre_ceco:</label>
									<input type="text" id="nombre_ceco" name="nombre_ceco" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarceco" name="btnGuardarceco" value="">Guardar</button>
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

