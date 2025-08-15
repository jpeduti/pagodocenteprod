<html>
	<head>
		<!--LIBRERIAS CSS-->
		<title>Pp_nomina_detalle</title>
	</head>
	<body>
		<div class="row">
			<div class="col-md-12">
				<button  class="button button-3d nomargin" data-toggle="modal" data-target="#modalpp_nomina_detalle"  id="btnAgregarpp_nomina_detalle" name="btnAgregarpp_nomina_detalle" style="float: right;">+ Agregar</button>
			</div>
		</div>
		<div class="row">
			<div class="col-md-12">
				<table width="100%"  id="pp_nomina_detalle-grd">
					<thead>
						<tr>
							<th>Id_nomina</th>
							<th>N_contrato</th>
							<th>Tipo_programa</th>
							<th>Modalidad</th>
							<th>Jornada</th>
							<th>Facultad</th>
							<th>Escuela</th>
							<th>Carrera</th>
							<th>Idcartola</th>
							<th>Rut</th>
							<th>Nombres</th>
							<th>Ap_paterno</th>
							<th>Ap_materno</th>
							<th>Asignaturas</th>
							<th>Cod_asig</th>
							<th>Seccion</th>
							<th>Alumnos</th>
							<th>Categoria</th>
							<th>Fecha_inicio</th>
							<th>Fecha_termino</th>
							<th>Costo_total</th>
							<th>Clases_dictadas</th>
							<th>Monto_cuota</th>
							<th>Observacion_escuela</th>
							<th>Observacion_docencia</th>
							<th>Observacion_rrhh</th>
							<th>Id_boleta</th>
							<th>Monto_pago</th>
							<th>Fecha_actualizacion</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
		<div class="modal fade bs-example-modal-lg" tabindex="-1" id="modalpp_nomina_detalle" role="dialog" aria-labelledby="modalpp_nomina_detalle" aria-hidden="true">
			<div class="modal-dialog modal-lg">
				<div class="modal-body">
					<div class="modal-content">
						<div class="modal-header">
							<button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
							<h4 class="modal-title" id="modalpp_nomina_detalle">Pp_nomina_detalle</h4>
						</div>
						<div class="modal-body">
							<form id="frmpp_nomina_detalle" name="frmpp_nomina_detalle" class="nobottommargin" action="#" method="post">
								<div class="col-md-4">
									<label for="id_nomina">Id nomina:</label>
									<input type="text" id="id_nomina" name="id_nomina" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="n_contrato">N contrato:</label>
									<input type="text" id="n_contrato" name="n_contrato" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="tipo_programa">Tipo programa:</label>
									<input type="text" id="tipo_programa" name="tipo_programa" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="modalidad">Modalidad:</label>
									<input type="text" id="modalidad" name="modalidad" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="jornada">Jornada:</label>
									<input type="text" id="jornada" name="jornada" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="facultad">Facultad:</label>
									<input type="text" id="facultad" name="facultad" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="escuela">Escuela:</label>
									<input type="text" id="escuela" name="escuela" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="carrera">Carrera:</label>
									<input type="text" id="carrera" name="carrera" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="idcartola">Idcartola:</label>
									<input type="text" id="idcartola" name="idcartola" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="rut">Rut:</label>
									<input type="text" id="rut" name="rut" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="nombres">Nombres:</label>
									<input type="text" id="nombres" name="nombres" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="ap_paterno">Ap paterno:</label>
									<input type="text" id="ap_paterno" name="ap_paterno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="ap_materno">Ap materno:</label>
									<input type="text" id="ap_materno" name="ap_materno" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="asignaturas">Asignaturas:</label>
									<input type="text" id="asignaturas" name="asignaturas" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="cod_asig">Cod asig:</label>
									<input type="text" id="cod_asig" name="cod_asig" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="seccion">Seccion:</label>
									<input type="text" id="seccion" name="seccion" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="alumnos">Alumnos:</label>
									<input type="text" id="alumnos" name="alumnos" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="categoria">Categoria:</label>
									<input type="text" id="categoria" name="categoria" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_inicio">Fecha inicio:</label>
									<input type="text" id="fecha_inicio" name="fecha_inicio" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_termino">Fecha termino:</label>
									<input type="text" id="fecha_termino" name="fecha_termino" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="costo_total">Costo total:</label>
									<input type="text" id="costo_total" name="costo_total" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="clases_dictadas">Clases dictadas:</label>
									<input type="text" id="clases_dictadas" name="clases_dictadas" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="monto_cuota">Monto cuota:</label>
									<input type="text" id="monto_cuota" name="monto_cuota" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="observacion_escuela">Observacion escuela:</label>
									<input type="text" id="observacion_escuela" name="observacion_escuela" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="observacion_docencia">Observacion docencia:</label>
									<input type="text" id="observacion_docencia" name="observacion_docencia" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="observacion_rrhh">Observacion rrhh:</label>
									<input type="text" id="observacion_rrhh" name="observacion_rrhh" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="id_boleta">Id boleta:</label>
									<input type="text" id="id_boleta" name="id_boleta" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="monto_pago">Monto pago:</label>
									<input type="text" id="monto_pago" name="monto_pago" value="" class="form-control" />
								</div>
								<div class="col-md-4">
									<label for="fecha_actualizacion">Fecha actualizacion:</label>
									<input type="text" id="fecha_actualizacion" name="fecha_actualizacion" value="" class="form-control" />
								</div>
								<div class="col_full nobottommargin">
									<button class="button button-3d button-black nomargin" id="btnGuardarpp_nomina_detalle" name="btnGuardarpp_nomina_detalle" value="">Guardar</button>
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

