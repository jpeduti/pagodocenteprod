<?php
include_once("conexion.php");
class ceco
{
	private $id_ceco;
	private $codigo_ceco;
	private $nombre_ceco;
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
		$stm=$c->prepare("INSERT INTO ppto_ceco(codigo_ceco,nombre_ceco) VALUES(:codigo_ceco,:nombre_ceco)");
		$stm->bindParam(":codigo_ceco",$objCeco->codigo_ceco);
		$stm->bindParam(":nombre_ceco",$objCeco->nombre_ceco);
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
		$stm=$c->prepare("UPDATE ppto_ceco SET codigo_ceco=:codigo_ceco,nombre_ceco=:nombre_ceco WHERE id_ceco=:id_ceco");
		$stm->bindParam(":id_ceco",$objCeco->id_ceco);
		$stm->bindParam(":codigo_ceco",$objCeco->codigo_ceco);
		$stm->bindParam(":nombre_ceco",$objCeco->nombre_ceco);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function agregar_categoria($id_ceco,$id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_ceco_categoria(id_ceco,id_categoria) VALUES(:id_ceco,:id_categoria)");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_categoria",$id_categoria);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}


public function buscar_categoria($id_ceco,$id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_categoria WHERE id_ceco=:id_ceco and id_categoria=:id_categoria");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_categoria",$id_categoria);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}

public function quitar_categoria($id_ceco,$id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_ceco_categoria WHERE id_ceco=:id_ceco and id_categoria=:id_categoria");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_categoria",$id_categoria);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getCantidadCategorias($id_ceco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_categoria WHERE id_ceco=:id_ceco");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getCategoriasByTipo($id_ceco,$id_tipo_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_categoria as cc inner join ppto_descripcion as c on cc.id_categoria = c.id_descripcion inner join ppto_tipo_categoria as tp on tp.id_tipo_categoria = c.tipo_categoria WHERE id_ceco=:id_ceco and tp.id_tipo_categoria = :id_tipo_categoria");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_tipo_categoria",$id_tipo_categoria);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getCategoriasByTipoAndUsuario($id_ceco,$id_tipo_categoria,$id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_categoria as cc inner join ppto_descripcion as c on cc.id_categoria = c.id_descripcion inner join ppto_tipo_categoria as tp on tp.id_tipo_categoria = c.tipo_categoria WHERE id_ceco=:id_ceco and tp.id_tipo_categoria = :id_tipo_categoria and cc.id_usuario=:id_usuario order by c.id_descripcion asc");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_tipo_categoria",$id_tipo_categoria);
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getCategorias($id_ceco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_categoria as cc inner join ppto_descripcion as c on cc.id_categoria = c.id_descripcion inner join ppto_tipo_categoria as tp on tp.id_tipo_categoria = c.tipo_categoria WHERE id_ceco=:id_ceco");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_ceco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_ceco WHERE id_ceco=:id_ceco");
		$stm->bindParam(":id_ceco",$id_ceco);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_ceco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco WHERE id_ceco=:id_ceco");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getByUsuarioCecoCategoria($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT DISTINCT cc.id_ceco,c.codigo_ceco,c.nombre_ceco FROM ppto_ceco_categoria as cc inner join ppto_ceco as c on cc.id_ceco=c.id_ceco WHERE id_usuario=:id_usuario ORDER BY codigo_ceco asc");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getByUsuarioCecoCategoriaCarrera($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT DISTINCT cc.id_ceco,c.codigo_ceco,c.nombre_ceco FROM ppto_ceco_categoria as cc inner join ppto_ceco as c on cc.id_ceco=c.id_ceco WHERE id_usuario=:id_usuario and c.codigo_ceco like '51%' and c.nombre_ceco not like 'Carreras%' ORDER BY codigo_ceco asc");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getByUsuario($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco as c inner join ppto_ceco_usuario as cu on c.id_ceco = cu.id_ceco  WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$id_usuario);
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
		$stm=$c->prepare("SELECT * FROM ppto_ceco");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_ceco($id_ceco)
{
	$this->id_ceco=$id_ceco;
}
public function getId_ceco()
{
	return $this->id_ceco;
}
public function setCodigo_ceco($codigo_ceco)
{
	$this->codigo_ceco=$codigo_ceco;
}
public function getCodigo_ceco()
{
	return $this->codigo_ceco;
}
public function setNombre_ceco($nombre_ceco)
{
	$this->nombre_ceco=$nombre_ceco;
}
public function getNombre_ceco()
{
	return $this->nombre_ceco;
}

}
?>