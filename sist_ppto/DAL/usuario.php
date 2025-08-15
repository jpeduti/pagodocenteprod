<?php
include_once("conexion.php");
class usuario
{
	private $id_usuario;
	private $nombre_usuario;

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
public function nuevo($objusuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO usuario(nombre_usuario) VALUES(:nombre_usuario)");
		$stm->bindParam(":nombre_usuario",$objusuario->nombre_usuario);

		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscar_ceco($id_ceco,$id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_usuario WHERE id_usuario = :id_usuario and id_ceco = :id_ceco ");
		//echo "SELECT * FROM ppto_ceco_usuario WHERE id_usuario = $id_usuario and id_ceco = $id_ceco";exit;
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function quitar_ceco($id_ceco,$id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_ceco_usuario WHERE id_ceco=:id_ceco and id_usuario=:id_usuario ");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_usuario",$id_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function agregar_ceco($id_ceco,$id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO ppto_ceco_usuario(id_ceco,id_usuario) VALUES(:id_ceco,:id_usuario)");
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_usuario",$id_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getCantidadCecos($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_ceco_usuario WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objusuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE usuario SET nombre_usuario=:nombre_usuario WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$objusuario->id_usuario);
		$stm->bindParam(":nombre_usuario",$objusuario->nombre_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM usuario WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$id_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM usuario WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getPerfil($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM usuario as u inner join union_perfil_usuario_sistema as pu on u.id_usuario = pu.id_usuario inner join perfil as p on pu.id_perfil = p.id_perfil WHERE u.id_usuario=:id_usuario and pu.id_sistema=".cIdSistema);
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
		$stm=$c->prepare("SELECT * FROM usuario");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setid_usuario($id_usuario)
{
	$this->id_usuario=$id_usuario;
}
public function getid_usuario()
{
	return $this->id_usuario;
}
public function setnombre_usuario($nombre_usuario)
{
	$this->nombre_usuario=$nombre_usuario;
}
public function getnombre_usuario()
{
	return $this->nombre_usuario;
}


}
?>
