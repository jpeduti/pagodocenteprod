<?php
include_once("conexion.php");
class tipo_categoria
{
	private $id_tipo_categoria;
	private $nombre_tipo_categoria;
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
public function nuevo($objTipo_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_tipo_categoria(nombre_tipo_categoria) VALUES(:nombre_tipo_categoria)");
		$stm->bindParam(":nombre_tipo_categoria",$objTipo_categoria->nombre_tipo_categoria);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objTipo_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_tipo_categoria SET nombre_tipo_categoria=:nombre_tipo_categoria WHERE id_tipo_categoria=:id_tipo_categoria");
		$stm->bindParam(":id_tipo_categoria",$objTipo_categoria->id_tipo_categoria);
		$stm->bindParam(":nombre_tipo_categoria",$objTipo_categoria->nombre_tipo_categoria);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_tipo_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_tipo_categoria WHERE id_tipo_categoria=:id_tipo_categoria");
		$stm->bindParam(":id_tipo_categoria",$id_tipo_categoria);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_tipo_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_tipo_categoria WHERE id_tipo_categoria=:id_tipo_categoria");
		$stm->bindParam(":id_tipo_categoria",$id_tipo_categoria);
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
		$stm=$c->prepare("SELECT * FROM ppto_tipo_categoria");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_tipo_categoria($id_tipo_categoria)
{
	$this->id_tipo_categoria=$id_tipo_categoria;
}
public function getId_tipo_categoria()
{
	return $this->id_tipo_categoria;
}
public function setNombre_tipo_categoria($nombre_tipo_categoria)
{
	$this->nombre_tipo_categoria=$nombre_tipo_categoria;
}
public function getNombre_tipo_categoria()
{
	return $this->nombre_tipo_categoria;
}

}
?>
