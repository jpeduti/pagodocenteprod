<?php
include_once("conexion.php");
class query
{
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
public function insert($sql)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare($sql);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function update($sql)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare($sql);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function delete($sql)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare($sql);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function select($sql)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare($sql);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}

}
?>
