<?php
include_once("conexion.php");
class ingreso
{
	private $id_ingreso;
	private $id_carrera;
	private $cantidad;
	private $cantidad_gratuidad;
	private $monto_total_referencial;
	private $monto_total;
	private $sede;
	private $jornada;
	private $modalidad;
	private $usuario_ingresa;
	private $fecha_ingreso;
	private $ano;
	private $id_version;
	private $tipo_alumno;
	private $periodo;
	private $id_ceco;
	private $valor_matricula;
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
public function nuevo($objIngreso)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_ingreso(id_carrera,cantidad,cantidad_gratuidad,monto_total_referencial,monto_total,sede,jornada,modalidad,usuario_ingresa,fecha_ingreso,ano,id_version,tipo_alumno,periodo,id_ceco,valor_matricula) VALUES(:id_carrera,:cantidad,:cantidad_gratuidad,:monto_total_referencial,:monto_total,:sede,:jornada,:modalidad,:usuario_ingresa,:fecha_ingreso,:ano,:id_version,:tipo_alumno,:periodo,:id_ceco,:valor_matricula)");
		//echo "INSERT INTO ppto_ingreso(id_carrera,cantidad,monto_total,sede,jornada,modalidad,usuario_ingresa,fecha_ingreso) VALUES(:id_carrera,:cantidad,:monto_total,:sede,:jornada,:modalidad,:usuario_ingresa,CAST(:fecha_ingreso as Date))";exit;
		$stm->bindParam(":id_carrera",$objIngreso->id_carrera);
		$stm->bindParam(":cantidad",$objIngreso->cantidad);
		$stm->bindParam(":monto_total",$objIngreso->monto_total);
		$stm->bindParam(":sede",$objIngreso->sede);
		$stm->bindParam(":jornada",$objIngreso->jornada);
		$stm->bindParam(":modalidad",$objIngreso->modalidad);
		$stm->bindParam(":usuario_ingresa",$objIngreso->usuario_ingresa);
		$stm->bindParam(":fecha_ingreso",$objIngreso->fecha_ingreso);
		$stm->bindParam(":cantidad_gratuidad",$objIngreso->cantidad_gratuidad);
		$stm->bindParam(":monto_total_referencial",$objIngreso->monto_total_referencial);
		$stm->bindParam(":ano",$objIngreso->ano);
		$stm->bindParam(":id_version",$objIngreso->id_version);
		$stm->bindParam(":tipo_alumno",$objIngreso->tipo_alumno);
		$stm->bindParam(":periodo",$objIngreso->periodo);
		$stm->bindParam(":id_ceco",$objIngreso->id_ceco);
		$stm->bindParam(":valor_matricula",$objIngreso->valor_matricula);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objIngreso)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_ingreso SET id_carrera=:id_carrera,cantidad=:cantidad,cantidad_gratuidad=:cantidad_gratuidad,monto_total_referencial=:monto_total_referencial,monto_total=:monto_total,sede=:sede,jornada=:jornada,modalidad=:modalidad,usuario_ingresa=:usuario_ingresa,fecha_ingreso=:fecha_ingreso,ano=:ano,id_version=:id_version,tipo_alumno=:tipo_alumno,periodo=:periodo,id_ceco=:id_ceco,valor_matricula=:valor_matricula WHERE id_ingreso=:id_ingreso");
		$stm->bindParam(":id_ingreso",$objIngreso->id_ingreso);
		$stm->bindParam(":id_carrera",$objIngreso->id_carrera);
		$stm->bindParam(":cantidad",$objIngreso->cantidad);
		$stm->bindParam(":monto_total",$objIngreso->monto_total);
		$stm->bindParam(":sede",$objIngreso->sede);
		$stm->bindParam(":jornada",$objIngreso->jornada);
		$stm->bindParam(":modalidad",$objIngreso->modalidad);
		$stm->bindParam(":usuario_ingresa",$objIngreso->usuario_ingresa);
		$stm->bindParam(":fecha_ingreso",$objIngreso->fecha_ingreso);
		$stm->bindParam(":cantidad_gratuidad",$objIngreso->cantidad_gratuidad);
		$stm->bindParam(":monto_total_referencial",$objIngreso->monto_total_referencial);
		$stm->bindParam(":ano",$objIngreso->ano);
		$stm->bindParam(":id_version",$objIngreso->id_version);
		$stm->bindParam(":tipo_alumno",$objIngreso->tipo_alumno);
		$stm->bindParam(":periodo",$objIngreso->periodo);
		$stm->bindParam(":id_ceco",$objIngreso->id_ceco);
		$stm->bindParam(":valor_matricula",$objIngreso->valor_matricula);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_ingreso)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_ingreso WHERE id_ingreso=:id_ingreso");
		$stm->bindParam(":id_ingreso",$id_ingreso);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_ingreso)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ingreso WHERE id_ingreso=:id_ingreso");
		$stm->bindParam(":id_ingreso",$id_ingreso);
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
		$stm=$c->prepare("SELECT * FROM ppto_ingreso");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_ingreso($id_ingreso)
{
	$this->id_ingreso=$id_ingreso;
}
public function getId_ingreso()
{
	return $this->id_ingreso;
}
public function setId_carrera($id_carrera)
{
	$this->id_carrera=$id_carrera;
}
public function getId_carrera()
{
	return $this->id_carrera;
}
public function setCantidad($cantidad)
{
	$this->cantidad=$cantidad;
}
public function getCantidad()
{
	return $this->cantidad;
}
public function setCantidad_gratuidad($cantidad_gratuidad)
{
	$this->cantidad_gratuidad=$cantidad_gratuidad;
}
public function getCantidad_gratuidad()
{
	return $this->cantidad_gratuidad;
}
public function setMonto_total_referencial($monto_total_referencial)
{
	$this->monto_total_referencial=$monto_total_referencial;
}
public function getMonto_total_referencial()
{
	return $this->monto_total_referencial;
}
public function setMonto_total($monto_total)
{
	$this->monto_total=$monto_total;
}
public function getMonto_total()
{
	return $this->monto_total;
}
public function setSede($sede)
{
	$this->sede=$sede;
}
public function getSede()
{
	return $this->sede;
}
public function setJornada($jornada)
{
	$this->jornada=$jornada;
}
public function getJornada()
{
	return $this->jornada;
}
public function setModalidad($modalidad)
{
	$this->modalidad=$modalidad;
}
public function getModalidad()
{
	return $this->modalidad;
}
public function setUsuario_ingresa($usuario_ingresa)
{
	$this->usuario_ingresa=$usuario_ingresa;
}
public function getUsuario_ingresa()
{
	return $this->usuario_ingresa;
}
public function setFecha_ingreso($fecha_ingreso)
{
	$this->fecha_ingreso=$fecha_ingreso;
}
public function getFecha_ingreso()
{
	return $this->fecha_ingreso;
}
public function setAno($ano)
{
	$this->ano=$ano;
}
public function getAno()
{
	return $this->ano;
}
public function setId_version($id_version)
{
	$this->id_version=$id_version;
}
public function getId_version()
{
	return $this->id_version;
}
public function setTipo_alumno($tipo_alumno)
{
	$this->tipo_alumno=$tipo_alumno;
}
public function getTipo_alumno()
{
	return $this->tipo_alumno;
}
public function setPeriodo($periodo)
{
	$this->periodo=$periodo;
}
public function getPeriodo()
{
	return $this->periodo;
}
public function setId_ceco($id_ceco)
{
	$this->id_ceco=$id_ceco;
}
public function getId_ceco()
{
	return $this->id_ceco;
}
public function setValor_matricula($valor_matricula)
{
	$this->valor_matricula=$valor_matricula;
}
public function getValor_matricula()
{
	return $this->valor_matricula;
}
}
?>