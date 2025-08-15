<?php
include_once("conexion.php");
class cuenta_contable
{
	private $id_cuenta_contable;
	private $codigo_cuenta_contable;
	private $nombre_cuenta_contable;
	private $descripcion_cuenta_contable;
	private $vigencia_cuenta_contable;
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
public function getByCategoria($id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_cuenta_contable as c inner join ppto_categoria_cuenta as cc on c.id_cuenta_contable = cc.id_cuenta_contable where cc.id_descripcion = :id_categoria");
		$stm->bindParam(":id_categoria",$id_categoria);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function nuevo($objCuenta_contable)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_cuenta_contable(codigo_cuenta_contable,nombre_cuenta_contable,descripcion_cuenta_contable,vigencia_cuenta_contable) VALUES(:codigo_cuenta_contable,:nombre_cuenta_contable,:descripcion_cuenta_contable,:vigencia_cuenta_contable)");
		$stm->bindParam(":codigo_cuenta_contable",$objCuenta_contable->codigo_cuenta_contable);
		$stm->bindParam(":nombre_cuenta_contable",$objCuenta_contable->nombre_cuenta_contable);
		$stm->bindParam(":descripcion_cuenta_contable",$objCuenta_contable->descripcion_cuenta_contable);
		$stm->bindParam(":vigencia_cuenta_contable",$objCuenta_contable->vigencia_cuenta_contable);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objCuenta_contable)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_cuenta_contable SET codigo_cuenta_contable=:codigo_cuenta_contable,nombre_cuenta_contable=:nombre_cuenta_contable,descripcion_cuenta_contable=:descripcion_cuenta_contable,vigencia_cuenta_contable=:vigencia_cuenta_contable WHERE id_cuenta_contable=:id_cuenta_contable");
		$stm->bindParam(":id_cuenta_contable",$objCuenta_contable->id_cuenta_contable);
		$stm->bindParam(":codigo_cuenta_contable",$objCuenta_contable->codigo_cuenta_contable);
		$stm->bindParam(":nombre_cuenta_contable",$objCuenta_contable->nombre_cuenta_contable);
		$stm->bindParam(":descripcion_cuenta_contable",$objCuenta_contable->descripcion_cuenta_contable);
		$stm->bindParam(":vigencia_cuenta_contable",$objCuenta_contable->vigencia_cuenta_contable);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_cuenta_contable)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_cuenta_contable WHERE id_cuenta_contable=:id_cuenta_contable");
		$stm->bindParam(":id_cuenta_contable",$id_cuenta_contable);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_cuenta_contable)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_cuenta_contable WHERE id_cuenta_contable=:id_cuenta_contable");
		$stm->bindParam(":id_cuenta_contable",$id_cuenta_contable);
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
		$stm=$c->prepare("SELECT * FROM ppto_cuenta_contable");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_cuenta_contable($id_cuenta_contable)
{
	$this->id_cuenta_contable=$id_cuenta_contable;
}
public function getId_cuenta_contable()
{
	return $this->id_cuenta_contable;
}
public function setCodigo_cuenta_contable($codigo_cuenta_contable)
{
	$this->codigo_cuenta_contable=$codigo_cuenta_contable;
}
public function getCodigo_cuenta_contable()
{
	return $this->codigo_cuenta_contable;
}
public function setNombre_cuenta_contable($nombre_cuenta_contable)
{
	$this->nombre_cuenta_contable=$nombre_cuenta_contable;
}
public function getNombre_cuenta_contable()
{
	return $this->nombre_cuenta_contable;
}
public function setDescripcion_cuenta_contable($descripcion_cuenta_contable)
{
	$this->descripcion_cuenta_contable=$descripcion_cuenta_contable;
}
public function getDescripcion_cuenta_contable()
{
	return $this->descripcion_cuenta_contable;
}
public function setVigencia_cuenta_contable($vigencia_cuenta_contable)
{
	$this->vigencia_cuenta_contable=$vigencia_cuenta_contable;
}
public function getVigencia_cuenta_contable()
{
	return $this->vigencia_cuenta_contable;
}

}
?>
