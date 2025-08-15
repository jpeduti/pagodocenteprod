<?php
include_once("conexion.php");
class pp_banco
{
	private $id_banco;
	private $nombre_banco;
	private $codigo_banco;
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
public function nuevo($objPp_banco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO pp_banco(nombre_banco,codigo_banco) VALUES(:nombre_banco,:codigo_banco)");
		$stm->bindParam(":nombre_banco",$objPp_banco->nombre_banco);
		$stm->bindParam(":codigo_banco",$objPp_banco->codigo_banco);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objPp_banco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_banco SET nombre_banco=:nombre_banco,codigo_banco=:codigo_banco WHERE id_banco=:id_banco");
		$stm->bindParam(":id_banco",$objPp_banco->id_banco);
		$stm->bindParam(":nombre_banco",$objPp_banco->nombre_banco);
		$stm->bindParam(":codigo_banco",$objPp_banco->codigo_banco);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_banco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM pp_banco WHERE id_banco=:id_banco");
		$stm->bindParam(":id_banco",$id_banco);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_banco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_banco WHERE id_banco=:id_banco");
		$stm->bindParam(":id_banco",$id_banco);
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
		$stm=$c->prepare("SELECT * FROM pp_banco");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_banco($id_banco)
{
	$this->id_banco=$id_banco;
}
public function getId_banco()
{
	return $this->id_banco;
}
public function setNombre_banco($nombre_banco)
{
	$this->nombre_banco=$nombre_banco;
}
public function getNombre_banco()
{
	return $this->nombre_banco;
}
public function setCodigo_banco($codigo_banco)
{
	$this->codigo_banco=$codigo_banco;
}
public function getCodigo_banco()
{
	return $this->codigo_banco;
}

}
?>
