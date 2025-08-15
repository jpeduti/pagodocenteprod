<?php
include_once("conexion.php");
class carrera
{
	private $id_carrera;
	private $codigo_carrera;
	private $nombre_carrera;
	private $jornada;
	private $sede;
	private $ano;
	private $monto_arancel;
	private $monto_arancel_referencial;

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
public function nuevo($objCarrera)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_carrera(codigo_carrera,nombre_carrera,jornada,sede,ano,monto_arancel,monto_arancel_referencial) VALUES(:codigo_carrera,:nombre_carrera,:jornada,:sede,:ano,:monto_arancel,:monto_arancel_referencial)");
		$stm->bindParam(":codigo_carrera",$objCarrera->codigo_carrera);
		$stm->bindParam(":nombre_carrera",$objCarrera->nombre_carrera);
		$stm->bindParam(":jornada",$objCarrera->jornada);
		$stm->bindParam(":sede",$objCarrera->sede);
		$stm->bindParam(":ano",$objCarrera->ano);
		$stm->bindParam(":monto_arancel",$objCarrera->monto_arancel);
		$stm->bindParam(":monto_arancel_referencial",$objCarrera->monto_arancel_referencial);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objCarrera)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_carrera SET codigo_carrera=:codigo_carrera,nombre_carrera=:nombre_carrera,jornada=:jornada,sede=:sede,ano=:ano,monto_arancel=:monto_arancel,monto_arancel_referencial=:monto_arancel_referencial WHERE id_carrera=:id_carrera");
		$stm->bindParam(":id_carrera",$objCarrera->id_carrera);
		$stm->bindParam(":codigo_carrera",$objCarrera->codigo_carrera);
		$stm->bindParam(":nombre_carrera",$objCarrera->nombre_carrera);
		$stm->bindParam(":jornada",$objCarrera->jornada);
		$stm->bindParam(":sede",$objCarrera->sede);
		$stm->bindParam(":ano",$objCarrera->ano);
		$stm->bindParam(":monto_arancel",$objCarrera->monto_arancel);
		$stm->bindParam(":monto_arancel_referencial",$objCarrera->monto_arancel_referencial);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_carrera)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_carrera WHERE id_carrera=:id_carrera");
		$stm->bindParam(":id_carrera",$id_carrera);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_carrera)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_carrera WHERE id_carrera=:id_carrera");
		$stm->bindParam(":id_carrera",$id_carrera);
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
		$stm=$c->prepare("SELECT * FROM ppto_carrera");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_carrera($id_carrera)
{
	$this->id_carrera=$id_carrera;
}
public function getId_carrera()
{
	return $this->id_carrera;
}
public function setCodigo_carrera($codigo_carrera)
{
	$this->codigo_carrera=$codigo_carrera;
}
public function getCodigo_carrera()
{
	return $this->codigo_carrera;
}
public function setNombre_carrera($nombre_carrera)
{
	$this->nombre_carrera=$nombre_carrera;
}
public function getNombre_carrera()
{
	return $this->nombre_carrera;
}
public function setJornada($jornada)
{
	$this->jornada=$jornada;
}
public function getJornada()
{
	return $this->jornada;
}
public function setSede($sede)
{
	$this->sede=$sede;
}
public function getSede()
{
	return $this->sede;
}

public function setAno($ano)
{
	$this->ano=$ano;
}
public function getAno()
{
	return $this->ano;
}
public function setMonto_arancel($monto_arancel)
{
	$this->monto_arancel=$monto_arancel;
}
public function getMonto_arancel()
{
	return $this->monto_arancel;
}
public function setMonto_arancel_referencial($monto_arancel_referencial)
{
	$this->monto_arancel_referencial=$monto_arancel_referencial;
}
public function getMonto_arancel_referencial()
{
	return $this->monto_arancel_referencial;
}



}
?>

