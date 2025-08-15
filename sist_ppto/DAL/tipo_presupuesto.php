<?php
include_once("conexion.php");
class tipo_presupuesto
{
	private $id_tipo_presupuesto;
	private $tipo_presupuesto;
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
public function nuevo($objTipo_presupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_tipo_presupuesto(tipo_presupuesto) VALUES(:tipo_presupuesto)");
		$stm->bindParam(":tipo_presupuesto",$objTipo_presupuesto->tipo_presupuesto);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objTipo_presupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_tipo_presupuesto SET tipo_presupuesto=:tipo_presupuesto WHERE id_tipo_presupuesto=:id_tipo_presupuesto");
		$stm->bindParam(":id_tipo_presupuesto",$objTipo_presupuesto->id_tipo_presupuesto);
		$stm->bindParam(":tipo_presupuesto",$objTipo_presupuesto->tipo_presupuesto);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_tipo_presupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_tipo_presupuesto WHERE id_tipo_presupuesto=:id_tipo_presupuesto");
		$stm->bindParam(":id_tipo_presupuesto",$id_tipo_presupuesto);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_tipo_presupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_tipo_presupuesto WHERE id_tipo_presupuesto=:id_tipo_presupuesto");
		$stm->bindParam(":id_tipo_presupuesto",$id_tipo_presupuesto);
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
		$stm=$c->prepare("SELECT * FROM ppto_tipo_presupuesto");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_tipo_presupuesto($id_tipo_presupuesto)
{
	$this->id_tipo_presupuesto=$id_tipo_presupuesto;
}
public function getId_tipo_presupuesto()
{
	return $this->id_tipo_presupuesto;
}
public function setTipo_presupuesto($tipo_presupuesto)
{
	$this->tipo_presupuesto=$tipo_presupuesto;
}
public function getTipo_presupuesto()
{
	return $this->tipo_presupuesto;
}

}
?>