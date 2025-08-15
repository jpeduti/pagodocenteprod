<?php
include_once("conexion.php");
class version
{
	private $id_version;
	private $ano;
	private $descripcion;
	private $fecha_inicio;
	private $fecha_termino;
	private $fecha_inicio_modificacion;
	private $fecha_termino_modificacion;
	private $version_final;
	private $id_tipo_presupuesto;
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
public function nuevo($objVersion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_version(ano,descripcion,fecha_inicio,fecha_termino,fecha_inicio_modificacion,fecha_termino_modificacion,version_final,id_tipo_presupuesto) VALUES(:ano,:descripcion,:fecha_inicio,:fecha_termino,:fecha_inicio_modificacion,:fecha_termino_modificacion,:version_final,:id_tipo_presupuesto)");
		$stm->bindParam(":ano",$objVersion->ano);
		$stm->bindParam(":descripcion",$objVersion->descripcion);
		$stm->bindParam(":fecha_inicio",$objVersion->fecha_inicio);
		$stm->bindParam(":fecha_termino",$objVersion->fecha_termino);
		$stm->bindParam(":fecha_inicio_modificacion",$objVersion->fecha_inicio_modificacion);
		$stm->bindParam(":fecha_termino_modificacion",$objVersion->fecha_termino_modificacion);
		$stm->bindParam(":version_final",$objVersion->version_final);
		$stm->bindParam(":id_tipo_presupuesto",$objVersion->id_tipo_presupuesto);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objVersion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_version SET ano=:ano,descripcion=:descripcion,fecha_inicio=:fecha_inicio,fecha_termino=:fecha_termino,fecha_inicio_modificacion=:fecha_inicio_modificacion,fecha_termino_modificacion=:fecha_termino_modificacion,version_final=:version_final,id_tipo_presupuesto=:id_tipo_presupuesto WHERE id_version=:id_version");
		$stm->bindParam(":id_version",$objVersion->id_version);
		$stm->bindParam(":ano",$objVersion->ano);
		$stm->bindParam(":descripcion",$objVersion->descripcion);
		$stm->bindParam(":fecha_inicio",$objVersion->fecha_inicio);
		$stm->bindParam(":fecha_termino",$objVersion->fecha_termino);
		$stm->bindParam(":fecha_inicio_modificacion",$objVersion->fecha_inicio_modificacion);
		$stm->bindParam(":fecha_termino_modificacion",$objVersion->fecha_termino_modificacion);
		$stm->bindParam(":version_final",$objVersion->version_final);
		$stm->bindParam(":id_tipo_presupuesto",$objVersion->id_tipo_presupuesto);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_version)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_version WHERE id_version=:id_version");
		$stm->bindParam(":id_version",$id_version);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_version)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_version WHERE id_version=:id_version");
		$stm->bindParam(":id_version",$id_version);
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
		$stm=$c->prepare("SELECT * FROM ppto_version");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getByAno($ano)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_version as v inner join ppto_tipo_presupuesto as t on v.id_tipo_presupuesto = t.id_tipo_presupuesto where ano = :ano and version_final = 'S'");
		$stm->bindParam(":ano",$ano);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_version($id_version)
{
	$this->id_version=$id_version;
}
public function getId_version()
{
	return $this->id_version;
}
public function setAno($ano)
{
	$this->ano=$ano;
}
public function getAno()
{
	return $this->ano;
}
public function setDescripcion($descripcion)
{
	$this->descripcion=$descripcion;
}
public function getDescripcion()
{
	return $this->descripcion;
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
public function setFecha_inicio_modificacion($fecha_inicio_modificacion)
{
	$this->fecha_inicio_modificacion=$fecha_inicio_modificacion;
}
public function getFecha_inicio_modificacion()
{
	return $this->fecha_inicio_modificacion;
}
public function setFecha_termino_modificacion($fecha_termino_modificacion)
{
	$this->fecha_termino_modificacion=$fecha_termino_modificacion;
}
public function getFecha_termino_modificacion()
{
	return $this->fecha_termino_modificacion;
}
public function setVersion_final($version_final)
{
	$this->version_final=$version_final;
}
public function getVersion_final()
{
	return $this->version_final;
}
public function setId_tipo_presupuesto($id_tipo_presupuesto)
{
	$this->id_tipo_presupuesto=$id_tipo_presupuesto;
}
public function getId_tipo_presupuesto()
{
	return $this->id_tipo_presupuesto;
}
}
?>