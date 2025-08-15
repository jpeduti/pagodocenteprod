<?php
include_once("conexion.php");
class pp_nomina_detalle
{
	private $id_nomina_detalle;
	private $id_nomina;
	private $n_contrato;
	private $tipo_programa;
	private $modalidad;
	private $jornada;
	private $facultad;
	private $escuela;
	private $carrera;
	private $idcartola;
	private $rut;
	private $nombres;
	private $ap_paterno;
	private $ap_materno;
	private $asignaturas;
	private $cod_asig;
	private $seccion;
	private $alumnos;
	private $categoria;
	private $fecha_inicio;
	private $fecha_termino;
	private $costo_total;
	private $clases_dictadas;
	private $monto_cuota;
	private $observacion_escuela;
	private $observacion_docencia;
	private $observacion_rrhh;
	private $id_boleta;
	private $monto_pago;
	private $fecha_actualizacion;
	private $con;
public function __construct()
{
	try
	{
		$this->con = new conexion();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function nuevo($objPp_nomina_detalle)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO pp_nomina_detalle(id_nomina,n_contrato,tipo_programa,modalidad,jornada,facultad,escuela,carrera,idcartola,rut,nombres,ap_paterno,ap_materno,asignaturas,cod_asig,seccion,alumnos,categoria,fecha_inicio,fecha_termino,costo_total,clases_dictadas,monto_cuota,observacion_escuela,observacion_docencia,observacion_rrhh,id_boleta,monto_pago,fecha_actualizacion) VALUES(:id_nomina,:n_contrato,:tipo_programa,:modalidad,:jornada,:facultad,:escuela,:carrera,:idcartola,:rut,:nombres,:ap_paterno,:ap_materno,:asignaturas,:cod_asig,:seccion,:alumnos,:categoria,:fecha_inicio,:fecha_termino,:costo_total,:clases_dictadas,:monto_cuota,:observacion_escuela,:observacion_docencia,:observacion_rrhh,:id_boleta,:monto_pago,:fecha_actualizacion)");
		//echo "INSERT INTO pp_nomina_detalle(id_nomina,n_contrato,tipo_programa,modalidad,jornada,facultad,escuela,carrera,idcartola,rut,nombres,ap_paterno,ap_materno,asignaturas,cod_asig,seccion,alumnos,categoria,fecha_inicio,fecha_termino,costo_total,clases_dictadas,monto_cuota,observacion_escuela,observacion_docencia,observacion_rrhh,id_boleta,monto_pago,fecha_actualizacion) VALUES('$objPp_nomina_detalle->id_nomina','$objPp_nomina_detalle->n_contrato','$objPp_nomina_detalle->tipo_programa','$objPp_nomina_detalle->modalidad','$objPp_nomina_detalle->jornada','$objPp_nomina_detalle->facultad','$objPp_nomina_detalle->escuela','$objPp_nomina_detalle->carrera','$objPp_nomina_detalle->idcartola','$objPp_nomina_detalle->rut','$objPp_nomina_detalle->nombres','$objPp_nomina_detalle->ap_paterno','$objPp_nomina_detalle->ap_materno','$objPp_nomina_detalle->asignaturas','$objPp_nomina_detalle->cod_asig','$objPp_nomina_detalle->seccion','$objPp_nomina_detalle->alumnos','$objPp_nomina_detalle->categoria','$objPp_nomina_detalle->fecha_inicio','$objPp_nomina_detalle->fecha_termino','$objPp_nomina_detalle->costo_total','$objPp_nomina_detalle->clases_dictadas','$objPp_nomina_detalle->monto_cuota','$objPp_nomina_detalle->observacion_escuela','$objPp_nomina_detalle->observacion_docencia','$objPp_nomina_detalle->observacion_rrhh','$objPp_nomina_detalle->id_boleta','$objPp_nomina_detalle->monto_pago','$objPp_nomina_detalle->fecha_actualizacion')".'<br/>';//exit;
		$stm->bindParam(":id_nomina",$objPp_nomina_detalle->id_nomina);
		$stm->bindParam(":n_contrato",$objPp_nomina_detalle->n_contrato);
		$stm->bindParam(":tipo_programa",$objPp_nomina_detalle->tipo_programa);
		$stm->bindParam(":modalidad",$objPp_nomina_detalle->modalidad);
		$stm->bindParam(":jornada",$objPp_nomina_detalle->jornada);
		$stm->bindParam(":facultad",$objPp_nomina_detalle->facultad);
		$stm->bindParam(":escuela",$objPp_nomina_detalle->escuela);
		$stm->bindParam(":carrera",$objPp_nomina_detalle->carrera);
		$stm->bindParam(":idcartola",$objPp_nomina_detalle->idcartola);
		$stm->bindParam(":rut",$objPp_nomina_detalle->rut);
		$stm->bindParam(":nombres",$objPp_nomina_detalle->nombres);
		$stm->bindParam(":ap_paterno",$objPp_nomina_detalle->ap_paterno);
		$stm->bindParam(":ap_materno",$objPp_nomina_detalle->ap_materno);
		$stm->bindParam(":asignaturas",$objPp_nomina_detalle->asignaturas);
		$stm->bindParam(":cod_asig",$objPp_nomina_detalle->cod_asig);
		$stm->bindParam(":seccion",$objPp_nomina_detalle->seccion);
		$stm->bindParam(":alumnos",$objPp_nomina_detalle->alumnos);
		$stm->bindParam(":categoria",$objPp_nomina_detalle->categoria);
		$stm->bindParam(":fecha_inicio",$objPp_nomina_detalle->fecha_inicio);
		$stm->bindParam(":fecha_termino",$objPp_nomina_detalle->fecha_termino);
		$stm->bindParam(":costo_total",$objPp_nomina_detalle->costo_total);
		$stm->bindParam(":clases_dictadas",$objPp_nomina_detalle->clases_dictadas);
		$stm->bindParam(":monto_cuota",$objPp_nomina_detalle->monto_cuota);
		$stm->bindParam(":observacion_escuela",$objPp_nomina_detalle->observacion_escuela);
		$stm->bindParam(":observacion_docencia",$objPp_nomina_detalle->observacion_docencia);
		$stm->bindParam(":observacion_rrhh",$objPp_nomina_detalle->observacion_rrhh);
		$stm->bindParam(":id_boleta",$objPp_nomina_detalle->id_boleta);
		$stm->bindParam(":monto_pago",$objPp_nomina_detalle->monto_pago);
		$stm->bindParam(":fecha_actualizacion",$objPp_nomina_detalle->fecha_actualizacion);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objPp_nomina_detalle)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_nomina_detalle SET id_nomina=:id_nomina,n_contrato=:n_contrato,tipo_programa=:tipo_programa,modalidad=:modalidad,jornada=:jornada,facultad=:facultad,escuela=:escuela,carrera=:carrera,idcartola=:idcartola,rut=:rut,nombres=:nombres,ap_paterno=:ap_paterno,ap_materno=:ap_materno,asignaturas=:asignaturas,cod_asig=:cod_asig,seccion=:seccion,alumnos=:alumnos,categoria=:categoria,fecha_inicio=:fecha_inicio,fecha_termino=:fecha_termino,costo_total=:costo_total,clases_dictadas=:clases_dictadas,monto_cuota=:monto_cuota,observacion_escuela=:observacion_escuela,observacion_docencia=:observacion_docencia,observacion_rrhh=:observacion_rrhh,id_boleta=:id_boleta,monto_pago=:monto_pago,fecha_actualizacion=:fecha_actualizacion WHERE id_nomina_detalle=:id_nomina_detalle");
		$stm->bindParam(":id_nomina_detalle",$objPp_nomina_detalle->id_nomina_detalle);
		$stm->bindParam(":id_nomina",$objPp_nomina_detalle->id_nomina);
		$stm->bindParam(":n_contrato",$objPp_nomina_detalle->n_contrato);
		$stm->bindParam(":tipo_programa",$objPp_nomina_detalle->tipo_programa);
		$stm->bindParam(":modalidad",$objPp_nomina_detalle->modalidad);
		$stm->bindParam(":jornada",$objPp_nomina_detalle->jornada);
		$stm->bindParam(":facultad",$objPp_nomina_detalle->facultad);
		$stm->bindParam(":escuela",$objPp_nomina_detalle->escuela);
		$stm->bindParam(":carrera",$objPp_nomina_detalle->carrera);
		$stm->bindParam(":idcartola",$objPp_nomina_detalle->idcartola);
		$stm->bindParam(":rut",$objPp_nomina_detalle->rut);
		$stm->bindParam(":nombres",$objPp_nomina_detalle->nombres);
		$stm->bindParam(":ap_paterno",$objPp_nomina_detalle->ap_paterno);
		$stm->bindParam(":ap_materno",$objPp_nomina_detalle->ap_materno);
		$stm->bindParam(":asignaturas",$objPp_nomina_detalle->asignaturas);
		$stm->bindParam(":cod_asig",$objPp_nomina_detalle->cod_asig);
		$stm->bindParam(":seccion",$objPp_nomina_detalle->seccion);
		$stm->bindParam(":alumnos",$objPp_nomina_detalle->alumnos);
		$stm->bindParam(":categoria",$objPp_nomina_detalle->categoria);
		$stm->bindParam(":fecha_inicio",$objPp_nomina_detalle->fecha_inicio);
		$stm->bindParam(":fecha_termino",$objPp_nomina_detalle->fecha_termino);
		$stm->bindParam(":costo_total",$objPp_nomina_detalle->costo_total);
		$stm->bindParam(":clases_dictadas",$objPp_nomina_detalle->clases_dictadas);
		$stm->bindParam(":monto_cuota",$objPp_nomina_detalle->monto_cuota);
		$stm->bindParam(":observacion_escuela",$objPp_nomina_detalle->observacion_escuela);
		$stm->bindParam(":observacion_docencia",$objPp_nomina_detalle->observacion_docencia);
		$stm->bindParam(":observacion_rrhh",$objPp_nomina_detalle->observacion_rrhh);
		$stm->bindParam(":id_boleta",$objPp_nomina_detalle->id_boleta);
		$stm->bindParam(":monto_pago",$objPp_nomina_detalle->monto_pago);
		$stm->bindParam(":fecha_actualizacion",$objPp_nomina_detalle->fecha_actualizacion);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_nomina_detalle)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM pp_nomina_detalle WHERE id_nomina_detalle=:id_nomina_detalle");
		$stm->bindParam(":id_nomina_detalle",$id_nomina_detalle);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function actualizarBoleta($id_nomina,$id_boleta,$rut)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_nomina_detalle SET id_boleta=:id_boleta WHERE id_nomina=:id_nomina and rut = :rut");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->bindParam(":rut",$rut);
		$stm->bindParam(":id_boleta",$id_boleta);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_nomina_detalle)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_nomina_detalle WHERE id_nomina_detalle=:id_nomina_detalle");
		$stm->bindParam(":id_nomina_detalle",$id_nomina_detalle);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarIdNomina($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_nomina_detalle WHERE id_nomina=:id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}

public function traerDetallePagos($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM vw_pp_boleta_detalle WHERE id_nomina=:id_nomina and id_boleta <> 0  ");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}

public function buscarIdNominaRut($id_nomina,$rut)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_nomina_detalle WHERE id_nomina=:id_nomina and rut=:rut");
		//echo "SELECT * FROM pp_nomina_detalle WHERE id_nomina=$id_nomina and rut='$rut'";exit;
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->bindParam(":rut",$rut);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function Todos()
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_nomina_detalle");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_nomina_detalle($id_nomina_detalle)
{
	$this->id_nomina_detalle=$id_nomina_detalle;
}
public function getId_nomina_detalle()
{
	return $this->id_nomina_detalle;
}
public function setId_nomina($id_nomina)
{
	$this->id_nomina=$id_nomina;
}
public function getId_nomina()
{
	return $this->id_nomina;
}
public function setN_contrato($n_contrato)
{
	$this->n_contrato=$n_contrato;
}
public function getN_contrato()
{
	return $this->n_contrato;
}
public function setTipo_programa($tipo_programa)
{
	$this->tipo_programa=$tipo_programa;
}
public function getTipo_programa()
{
	return $this->tipo_programa;
}
public function setModalidad($modalidad)
{
	$this->modalidad=$modalidad;
}
public function getModalidad()
{
	return $this->modalidad;
}
public function setJornada($jornada)
{
	$this->jornada=$jornada;
}
public function getJornada()
{
	return $this->jornada;
}
public function setFacultad($facultad)
{
	$this->facultad=$facultad;
}
public function getFacultad()
{
	return $this->facultad;
}
public function setEscuela($escuela)
{
	$this->escuela=$escuela;
}
public function getEscuela()
{
	return $this->escuela;
}
public function setCarrera($carrera)
{
	$this->carrera=$carrera;
}
public function getCarrera()
{
	return $this->carrera;
}
public function setIdcartola($idcartola)
{
	$this->idcartola=$idcartola;
}
public function getIdcartola()
{
	return $this->idcartola;
}
public function setRut($rut)
{
	$this->rut=$rut;
}
public function getRut()
{
	return $this->rut;
}
public function setNombres($nombres)
{
	$this->nombres=$nombres;
}
public function getNombres()
{
	return $this->nombres;
}
public function setAp_paterno($ap_paterno)
{
	$this->ap_paterno=$ap_paterno;
}
public function getAp_paterno()
{
	return $this->ap_paterno;
}
public function setAp_materno($ap_materno)
{
	$this->ap_materno=$ap_materno;
}
public function getAp_materno()
{
	return $this->ap_materno;
}
public function setAsignaturas($asignaturas)
{
	$this->asignaturas=$asignaturas;
}
public function getAsignaturas()
{
	return $this->asignaturas;
}
public function setCod_asig($cod_asig)
{
	$this->cod_asig=$cod_asig;
}
public function getCod_asig()
{
	return $this->cod_asig;
}
public function setSeccion($seccion)
{
	$this->seccion=$seccion;
}
public function getSeccion()
{
	return $this->seccion;
}
public function setAlumnos($alumnos)
{
	$this->alumnos=$alumnos;
}
public function getAlumnos()
{
	return $this->alumnos;
}
public function setCategoria($categoria)
{
	$this->categoria=$categoria;
}
public function getCategoria()
{
	return $this->categoria;
}
public function setFecha_inicio($fecha_inicio)
{
	$this->fecha_inicio=$fecha_inicio;
}
public function getFecha_inicio()
{
	return $this->fecha_inicio;
}
public function setFecha_termino($fecha_termino)
{
	$this->fecha_termino=$fecha_termino;
}
public function getFecha_termino()
{
	return $this->fecha_termino;
}
public function setCosto_total($costo_total)
{
	$this->costo_total=$costo_total;
}
public function getCosto_total()
{
	return $this->costo_total;
}
public function setClases_dictadas($clases_dictadas)
{
	$this->clases_dictadas=$clases_dictadas;
}
public function getClases_dictadas()
{
	return $this->clases_dictadas;
}
public function setMonto_cuota($monto_cuota)
{
	$this->monto_cuota=$monto_cuota;
}
public function getMonto_cuota()
{
	return $this->monto_cuota;
}
public function setObservacion_escuela($observacion_escuela)
{
	$this->observacion_escuela=$observacion_escuela;
}
public function getObservacion_escuela()
{
	return $this->observacion_escuela;
}
public function setObservacion_docencia($observacion_docencia)
{
	$this->observacion_docencia=$observacion_docencia;
}
public function getObservacion_docencia()
{
	return $this->observacion_docencia;
}
public function setObservacion_rrhh($observacion_rrhh)
{
	$this->observacion_rrhh=$observacion_rrhh;
}
public function getObservacion_rrhh()
{
	return $this->observacion_rrhh;
}
public function setId_boleta($id_boleta)
{
	$this->id_boleta=$id_boleta;
}
public function getId_boleta()
{
	return $this->id_boleta;
}
public function setMonto_pago($monto_pago)
{
	$this->monto_pago=$monto_pago;
}
public function getMonto_pago()
{
	return $this->monto_pago;
}
public function setFecha_actualizacion($fecha_actualizacion)
{
	$this->fecha_actualizacion=$fecha_actualizacion;
}
public function getFecha_actualizacion()
{
	return $this->fecha_actualizacion;
}

}
?>
