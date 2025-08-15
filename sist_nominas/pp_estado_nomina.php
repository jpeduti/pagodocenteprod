<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Pp_estado_nomina</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_estado_nomina"  id="btnAgregarpp_estado_nomina" name="btnAgregarpp_estado_nomina" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="pp_estado_nomina-grd">
					<thead>
						<tr>
							<th>Estado_nomina</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_estado_nomina" role="dialog" aria-labelledby="modalpp_estado_nomina" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_estado_nomina">Pp_estado_nomina</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_estado_nomina" name="frmpp_estado_nomina" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="estado_nomina">Estado nomina:</label>
									<input type="text" id="estado_nomina" name="estado_nomina" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_estado_nomina" name="btnGuardarpp_estado_nomina" value="">Guardar</button>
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

