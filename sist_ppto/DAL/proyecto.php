<?php
include_once("conexion.php");
class proyecto
{
	private $id_proyecto;
	private $nombre;
	private $descripcion;
	private $ano;
	private $fecha_inicio;
	private $fecha_termino;
	private $estado_proyecto;
	private $tipo_proyecto;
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
public function nuevo($objProyecto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_proyecto(nombre,descripcion,ano,fecha_inicio,fecha_termino,estado_proyecto,tipo_proyecto,id_usuario) VALUES(:nombre,:descripcion,:ano,:fecha_inicio,:fecha_termino,:estado_proyecto,:tipo_proyecto,:id_usuario)");
		$stm->bindParam(":nombre",$objProyecto->nombre);
		$stm->bindParam(":descripcion",$objProyecto->descripcion);
		$stm->bindParam(":ano",$objProyecto->ano);
		$stm->bindParam(":fecha_inicio",$objProyecto->fecha_inicio);
		$stm->bindParam(":fecha_termino",$objProyecto->fecha_termino);
		$stm->bindParam(":estado_proyecto",$objProyecto->estado_proyecto);
		$stm->bindParam(":tipo_proyecto",$objProyecto->tipo_proyecto);
		$stm->bindParam(":id_usuario",$objProyecto->id_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objProyecto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_proyecto SET nombre=:nombre,descripcion=:descripcion,ano=:ano,fecha_inicio=:fecha_inicio,fecha_termino=:fecha_termino,estado_proyecto=:estado_proyecto,tipo_proyecto=:tipo_proyecto,id_usuario=:id_usuario WHERE id_proyecto=:id_proyecto");
		$stm->bindParam(":id_proyecto",$objProyecto->id_proyecto);
		$stm->bindParam(":nombre",$objProyecto->nombre);
		$stm->bindParam(":descripcion",$objProyecto->descripcion);
		$stm->bindParam(":ano",$objProyecto->ano);
		$stm->bindParam(":fecha_inicio",$objProyecto->fecha_inicio);
		$stm->bindParam(":fecha_termino",$objProyecto->fecha_termino);
		$stm->bindParam(":estado_proyecto",$objProyecto->estado_proyecto);
		$stm->bindParam(":tipo_proyecto",$objProyecto->tipo_proyecto);
		$stm->bindParam(":id_usuario",$objProyecto->id_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_proyecto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_proyecto WHERE id_proyecto=:id_proyecto");
		$stm->bindParam(":id_proyecto",$id_proyecto);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_proyecto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_proyecto WHERE id_proyecto=:id_proyecto");
		$stm->bindParam(":id_proyecto",$id_proyecto);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function TodosByUsuario($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_proyecto WHERE id_usuario=:id_usuario and ano = '2020'");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function traerTipos()
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_tipo_proyecto");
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
		$stm=$c->prepare("SELECT * FROM ppto_proyecto");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function agregar_ceco($id_proyecto,$id_ceco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_proyecto_ceco(id_ceco,id_proyecto) VALUES(:id_ceco,:id_proyecto)");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_proyecto",$id_proyecto);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function agregar_categoria($id_proyecto,$id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_proyecto_categoria(id_categoria,id_proyecto) VALUES(:id_categoria,:id_proyecto)");
		$stm->bindParam(":id_categoria",$id_categoria);
		$stm->bindParam(":id_proyecto",$id_proyecto);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscar_ceco($id_proyecto,$id_ceco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_proyecto_ceco WHERE id_ceco=:id_ceco and id_proyecto=:id_proyecto");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_proyecto",$id_proyecto);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscar_categoria($id_proyecto,$id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_proyecto_categoria WHERE id_categoria=:id_categoria and id_proyecto=:id_proyecto");
		$stm->bindParam(":id_categoria",$id_categoria);
		$stm->bindParam(":id_proyecto",$id_proyecto);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function quitar_ceco($id_proyecto,$id_ceco)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_proyecto_ceco WHERE id_ceco=:id_ceco and id_proyecto=:id_proyecto");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_proyecto",$id_proyecto);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function quitar_categoria($id_proyecto,$id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_proyecto_categoria WHERE id_categoria=:id_categoria and id_proyecto=:id_proyecto");
		$stm->bindParam(":id_categoria",$id_categoria);
		$stm->bindParam(":id_proyecto",$id_proyecto);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getCantidadCecos($id_proyecto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_proyecto_ceco as pc inner join ppto_ceco as c on pc.id_ceco = c.id_ceco WHERE id_proyecto=:id_proyecto");
		$stm->bindParam(":id_proyecto",$id_proyecto);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}

public function getCantidadCategorias($id_proyecto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_proyecto_categoria as pc inner join ppto_descripcion as cat on pc.id_categoria = cat.id_descripcion WHERE id_proyecto=:id_proyecto");
		$stm->bindParam(":id_proyecto",$id_proyecto);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_proyecto($id_proyecto)
{
	$this->id_proyecto=$id_proyecto;
}
public function getId_proyecto()
{
	return $this->id_proyecto;
}
public function setNombre($nombre)
{
	$this->nombre=$nombre;
}
public function getNombre()
{
	return $this->nombre;
}
public function setDescripcion($descripcion)
{
	$this->descripcion=$descripcion;
}
public function getDescripcion()
{
	return $this->descripcion;
}
public function setAno($ano)
{
	$this->ano=$ano;
}
public function getAno()
{
	return $this->ano;
}
public function setFecha_inicio($fecha_inicio)
{
	$this->fecha_inicio=$fecha_inicio;
}
public function getFecha_inicio()
{
	return $this->fecha_inicio;
}
public function setFecha_termino($fecha_termino)
{
	$this->fecha_termino=$fecha_termino;
}
public function getFecha_termino()
{
	return $this->fecha_termino;
}
public function setEstado_proyecto($estado_proyecto)
{
	$this->estado_proyecto=$estado_proyecto;
}
public function getEstado_proyecto()
{
	return $this->estado_proyecto;
}
public function setTipo_proyecto($tipo_proyecto)
{
	$this->tipo_proyecto=$tipo_proyecto;
}
public function getTipo_proyecto()
{
	return $this->tipo_proyecto;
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