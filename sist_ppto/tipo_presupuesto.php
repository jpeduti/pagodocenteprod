<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Tipo_presupuesto</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modaltipo_presupuesto"  id="btnAgregartipo_presupuesto" name="btnAgregartipo_presupuesto" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="tipo_presupuesto-grd">
					<thead>
						<tr>
							<th>Tipo_presupuesto</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modaltipo_presupuesto" role="dialog" aria-labelledby="modaltipo_presupuesto" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modaltipo_presupuesto">Tipo_presupuesto</h4>
						</div>
						<div class="modal-body">
							<form id="frmtipo_presupuesto" name="frmtipo_presupuesto" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="tipo_presupuesto">Tipo_presupuesto:</label>
									<input type="text" id="tipo_presupuesto" name="tipo_presupuesto" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardartipo_presupuesto" name="btnGuardartipo_presupuesto" value="">Guardar</button>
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

