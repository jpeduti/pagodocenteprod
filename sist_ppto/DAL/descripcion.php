<?php
include_once("conexion.php");
class descripcion
{
	private $id_descripcion;
	private $nombre_descripcion;
	private $tipo_categoria;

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
public function nuevo($objDescripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_descripcion(nombre_descripcion,tipo_categoria) VALUES(:nombre_descripcion,:tipo_categoria)");
		$stm->bindParam(":nombre_descripcion",$objDescripcion->nombre_descripcion);
		$stm->bindParam(":tipo_categoria",$objDescripcion->tipo_categoria);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function agregar_cuenta_contable($id_cuenta_contable,$id_descripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_categoria_cuenta(id_cuenta_contable,id_descripcion) VALUES(:id_cuenta_contable,:id_descripcion)");
		$stm->bindParam(":id_cuenta_contable",$id_cuenta_contable);
		$stm->bindParam(":id_descripcion",$id_descripcion);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscar_cuenta_contable($id_cuenta_contable,$id_descripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_categoria_cuenta WHERE id_cuenta_contable=:id_cuenta_contable and id_descripcion=:id_descripcion");
		$stm->bindParam(":id_cuenta_contable",$id_cuenta_contable);
		$stm->bindParam(":id_descripcion",$id_descripcion);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function quitar_cuenta_contable($id_cuenta_contable,$id_descripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_categoria_cuenta WHERE id_cuenta_contable=:id_cuenta_contable and id_descripcion=:id_descripcion");
		$stm->bindParam(":id_cuenta_contable",$id_cuenta_contable);
		$stm->bindParam(":id_descripcion",$id_descripcion);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objDescripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_descripcion SET nombre_descripcion=:nombre_descripcion,tipo_categoria=:tipo_categoria WHERE id_descripcion=:id_descripcion");
		$stm->bindParam(":id_descripcion",$objDescripcion->id_descripcion);
		$stm->bindParam(":nombre_descripcion",$objDescripcion->nombre_descripcion);
		$stm->bindParam(":tipo_categoria",$objDescripcion->tipo_categoria);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_descripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_descripcion WHERE id_descripcion=:id_descripcion");
		$stm->bindParam(":id_descripcion",$id_descripcion);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getCantidadCuentas($id_descripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_categoria_cuenta WHERE id_descripcion=:id_descripcion");
		$stm->bindParam(":id_descripcion",$id_descripcion);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getByTipo2($tipo_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_descripcion WHERE tipo_categoria=:tipo_categoria");
		$stm->bindParam(":tipo_categoria",$tipo_categoria);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_descripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_descripcion WHERE id_descripcion=:id_descripcion");
		$stm->bindParam(":id_descripcion",$id_descripcion);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarIdWithTipo($id_descripcion)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_descripcion as d inner join ppto_tipo_categoria as t on d.tipo_categoria = t.id_tipo_categoria WHERE id_descripcion=:id_descripcion");
		$stm->bindParam(":id_descripcion",$id_descripcion);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getByTipo($tipo_categoria,$id_proyecto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_descripcion as d inner join  PPTO_PROYECTO_CATEGORIA as p on d.id_descripcion = p.id_categoria WHERE tipo_categoria=:tipo_categoria and p.id_proyecto = :id_proyecto");
		$stm->bindParam(":tipo_categoria",$tipo_categoria);
		$stm->bindParam(":id_proyecto",$id_proyecto);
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
		$stm=$c->prepare("SELECT * FROM ppto_descripcion");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function TodosInPresupuesto()
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT distinct p.id_descripcion,d.nombre_descripcion FROM ppto_descripcion as d inner join ppto_presupuesto as p on d.id_descripcion = p.id_descripcion");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_descripcion($id_descripcion)
{
	$this->id_descripcion=$id_descripcion;
}
public function getId_descripcion()
{
	return $this->id_descripcion;
}
public function setNombre_descripcion($nombre_descripcion)
{
	$this->nombre_descripcion=$nombre_descripcion;
}
public function getNombre_descripcion()
{
	return $this->nombre_descripcion;
}
public function setTipo_categoria($tipo_categoria)
{
	$this->tipo_categoria=$tipo_categoria;
}
public function getTipo_categoria()
{
	return $this->tipo_categoria;
}

}
?>
