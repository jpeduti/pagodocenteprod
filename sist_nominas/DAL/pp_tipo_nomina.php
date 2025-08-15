<?php
include_once("conexion.php");
class pp_tipo_nomina
{
	private $tipo_nomina;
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
public function nuevo($objPp_tipo_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO pp_tipo_nomina(tipo_nomina) VALUES(:tipo_nomina)");
		$stm->bindParam(":tipo_nomina",$objPp_tipo_nomina->tipo_nomina);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objPp_tipo_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_tipo_nomina SET tipo_nomina=:tipo_nomina WHERE =:");
		$stm->bindParam(":tipo_nomina",$objPp_tipo_nomina->tipo_nomina);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($tipo_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM pp_tipo_nomina WHERE tipo_nomina=:tipo_nomina");
		$stm->bindParam(":tipo_nomina",$tipo_nomina);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($tipo_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_tipo_nomina WHERE tipo_nomina=:tipo_nomina");
		$stm->bindParam(":tipo_nomina",$tipo_nomina);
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
		$stm=$c->prepare("SELECT * FROM pp_tipo_nomina");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setTipo_nomina($tipo_nomina)
{
	$this->tipo_nomina=$tipo_nomina;
}
public function getTipo_nomina()
{
	return $this->tipo_nomina;
}

}
?>
