<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Tipo_categoria</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modaltipo_categoria"  id="btnAgregartipo_categoria" name="btnAgregartipo_categoria" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="tipo_categoria-grd">
					<thead>
						<tr>
							<th>Nombre_tipo_categoria</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modaltipo_categoria" role="dialog" aria-labelledby="modaltipo_categoria" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modaltipo_categoria">Tipo_categoria</h4>
						</div>
						<div class="modal-body">
							<form id="frmtipo_categoria" name="frmtipo_categoria" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="nombre_tipo_categoria">Nombre_tipo_categoria:</label>
									<input type="text" id="nombre_tipo_categoria" name="nombre_tipo_categoria" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardartipo_categoria" name="btnGuardartipo_categoria" value="">Guardar</button>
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

