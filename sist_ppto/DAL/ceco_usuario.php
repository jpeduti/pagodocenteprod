<?php
include_once("conexion.php");
class ceco_usuario
{
	private $id_ceco_usuario;
	private $id_ceco;
	private $id_usuario;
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
public function nuevo($objCeco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_ceco_usuario(id_ceco,id_usuario) VALUES(:id_ceco,:id_usuario)");
		$stm->bindParam(":id_ceco",$objCeco->id_ceco);
		$stm->bindParam(":id_usuario",$objCeco->id_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objCeco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_ceco_usuario SET id_ceco=:id_ceco,id_usuario=:id_usuario WHERE id_ceco_usuario=:id_ceco_usuario");
		$stm->bindParam(":id_ceco_usuario",$objCeco->id_ceco_usuario);
		$stm->bindParam(":id_ceco",$objCeco->id_ceco);
		$stm->bindParam(":id_usuario",$objCeco->id_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_ceco_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_ceco_usuario WHERE id_ceco_usuario=:id_ceco_usuario");
		$stm->bindParam(":id_ceco_usuario",$id_ceco_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_ceco_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_usuario WHERE id_ceco_usuario=:id_ceco_usuario");
		$stm->bindParam(":id_ceco_usuario",$id_ceco_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function Todos($objCeco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_usuario");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_ceco_usuario($id_ceco_usuario)
{
	$this->id_ceco_usuario=$id_ceco_usuario;
}
public function getId_ceco_usuario()
{
	return $this->id_ceco_usuario;
}
public function setId_ceco($id_ceco)
{
	$this->id_ceco=$id_ceco;
}
public function getId_ceco()
{
	return $this->id_ceco;
}
public function setId_usuario($id_usuario)
{
	$this->id_usuario=$id_usuario;
}
public function getId_usuario()
{
	return $this->id_usuario;
}

}
?>