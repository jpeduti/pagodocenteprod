<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Pp_tipo_nomina</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_tipo_nomina"  id="btnAgregarpp_tipo_nomina" name="btnAgregarpp_tipo_nomina" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="pp_tipo_nomina-grd">
					<thead>
						<tr>
							<th>Tipo_nomina</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_tipo_nomina" role="dialog" aria-labelledby="modalpp_tipo_nomina" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_tipo_nomina">Pp_tipo_nomina</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_tipo_nomina" name="frmpp_tipo_nomina" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="tipo_nomina">Tipo nomina:</label>
									<input type="text" id="tipo_nomina" name="tipo_nomina" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_tipo_nomina" name="btnGuardarpp_tipo_nomina" value="">Guardar</button>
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

