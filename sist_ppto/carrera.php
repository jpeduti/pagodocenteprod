<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Carrera</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalcarrera"  id="btnAgregarcarrera" name="btnAgregarcarrera" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="carrera-grd">
					<thead>
						<tr>
							<th>Codigo carrera</th>
							<th>Nombre carrera</th>
							<th>Jornada</th>
							<th>Sede</th>
							<th>Acciones</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalcarrera" role="dialog" aria-labelledby="modalcarrera" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalcarrera">Carrera</h4>
						</div>
						<div class="modal-body">
							<form id="frmcarrera" name="frmcarrera" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="codigo_carrera">Codigo_carrera:</label>
									<input type="text" id="codigo_carrera" name="codigo_carrera" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="nombre_carrera">Nombre_carrera:</label>
									<input type="text" id="nombre_carrera" name="nombre_carrera" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="jornada">Jornada:</label>
									<input type="text" id="jornada" name="jornada" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="sede">Sede:</label>
									<input type="text" id="sede" name="sede" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarcarrera" name="btnGuardarcarrera" value="">Guardar</button>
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

