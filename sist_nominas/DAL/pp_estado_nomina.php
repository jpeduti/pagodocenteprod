<?php
include_once("conexion.php");
class pp_estado_nomina
{
	private $estado_nomina;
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
public function nuevo($objPp_estado_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO pp_estado_nomina(estado_nomina) VALUES(:estado_nomina)");
		$stm->bindParam(":estado_nomina",$objPp_estado_nomina->estado_nomina);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objPp_estado_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_estado_nomina SET estado_nomina=:estado_nomina WHERE =:");
		$stm->bindParam(":estado_nomina",$objPp_estado_nomina->estado_nomina);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM pp_estado_nomina WHERE =:");
		$stm->bindParam(":",$);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_estado_nomina WHERE =:");
		$stm->bindParam(":",$);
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
		$stm=$c->prepare("SELECT * FROM pp_estado_nomina");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setEstado_nomina($estado_nomina)
{
	$this->estado_nomina=$estado_nomina;
}
public function getEstado_nomina()
{
	return $this->estado_nomina;
}

}
?>
