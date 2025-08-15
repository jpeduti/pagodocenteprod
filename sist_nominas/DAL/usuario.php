<?php
include_once("conexion.php");
class usuario
{
	private $id_usuario;
	private $id_area;
	private $id_sede;
	private $nombre_usuario;
	private $usuario;
	private $correo_usuario;
	private $habilitado_usuario;
	private $pass_usuario;
	private $fecha_usuario;
	private $fecha_ultima_usuario;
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
public function nuevo($objUsuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO usuario(id_area,id_sede,nombre_usuario,correo_usuario,habilitado_usuario,pass_usuario,usuario) VALUES(:id_area,:id_sede,:nombre_usuario,:correo_usuario,:habilitado_usuario,:pass_usuario,:usuario)");
		$stm->bindParam(":id_area",$objUsuario->id_area);
		$stm->bindParam(":id_sede",$objUsuario->id_sede);
		$stm->bindParam(":nombre_usuario",$objUsuario->nombre_usuario);
		$stm->bindParam(":correo_usuario",$objUsuario->correo_usuario);
		$stm->bindParam(":habilitado_usuario",$objUsuario->habilitado_usuario);
		$stm->bindParam(":pass_usuario",$objUsuario->pass_usuario);

		//$stm->bindParam(":fecha_usuario",$objUsuario->fecha_usuario);
		$stm->bindParam(":usuario",$objUsuario->usuario);
		//$stm->bindParam(":fecha_ultima_usuario",$objUsuario->fecha_ultima_usuario);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($id_usuario,$nombre_usuario,$correo_usuario,$habilitado_usuario,$id_area)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE usuario SET nombre_usuario=:nombre_usuario,correo_usuario=:correo_usuario,habilitado_usuario=:habilitado_usuario,id_area=:id_area WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->bindParam(":nombre_usuario",$nombre_usuario);
		$stm->bindParam(":correo_usuario",$correo_usuario);
		$stm->bindParam(":habilitado_usuario",$habilitado_usuario);
		$stm->bindParam(":id_area",$id_area);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar_ultima_fecha($objFecha)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE usuario SET fecha_ultima_usuario=:fecha_ultima_usuario WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$objFecha->id_usuario);
		$stm->bindParam(":fecha_ultima_usuario",$objFecha->fecha_ultima_usuario);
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
public function traerPerfilPorSistema($id_usuario,$id_sistema)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM union_perfil_usuario_sistema WHERE id_usuario=:id_usuario and id_sistema=:id_sistema");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->bindParam(":id_sistema",$id_sistema);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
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
public function ingreso($correo_usuario,$pass_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM usuario WHERE correo_usuario=:correo_usuario and pass_usuario=:pass_usuario");
		$stm->bindParam(":correo_usuario",$correo_usuario);
		$stm->bindParam(":pass_usuario",$pass_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId2($id_usuario)
{
	try
	{
		$c=$this->con->getConn();
		/*$stm=$c->prepare("SELECT * FROM usuario as us 
			INNER JOIN area as ar
			ON us.id_area = ar.id_area
			INNER JOIN sede as se
			ON us.id_sede = se.id_sede
			WHERE id_usuario=:id_usuario");
			*/
		$stm=$c->prepare("SELECT * FROM usuario as us 
			LEFT JOIN area as ar
			ON us.id_area = ar.id_area
			LEFT JOIN sede as se
			ON us.id_sede = se.id_sede
			WHERE id_usuario=:id_usuario");
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscar_por_usuario($usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM usuario WHERE usuario=:usuario");
		$stm->bindParam(":usuario",$usuario);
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
		$stm=$c->prepare("SELECT * FROM usuario WHERE habilitado_usuario = 1 ORDER BY 1 ASC;");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
//IRUZ 13-06-2019
public function getPerfil($id_usuario,$id_sistema)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM usuario as u inner join union_perfil_usuario_sistema as pu on u.id_usuario = pu.id_usuario inner join perfil as p on pu.id_perfil = p.id_perfil WHERE u.id_usuario=:id_usuario and pu.id_sistema=".$id_sistema);
		$stm->bindParam(":id_usuario",$id_usuario);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_area($id_area)
{
	$this->id_area=$id_area;
}
public function getId_area()
{
	return $this->id_area;
}
public function setId_sede($id_sede)
{
	$this->id_sede=$id_sede;
}
public function getId_sede()
{
	return $this->id_sede;
}
public function setFecha_ultima_usuario($fecha_ultima_usuario)
{
	$this->fecha_ultima_usuario=$fecha_ultima_usuario;
}
public function getFecha_ultima_usuario()
{
	return $this->fecha_ultima_usuario;
}
public function setNombre_usuario($nombre_usuario)
{
	$this->nombre_usuario=$nombre_usuario;
}
public function getNombre_usuario()
{
	return $this->nombre_usuario;
}
public function setCorreo_usuario($correo_usuario)
{
	$this->correo_usuario=$correo_usuario;
}
public function getCorreo_usuario()
{
	return $this->correo_usuario;
}
public function setHabilitado_usuario($habilitado_usuario)
{
	$this->habilitado_usuario=$habilitado_usuario;
}
public function getHabilitado_usuario()
{
	return $this->habilitado_usuario;
}
public function setPass_usuario($pass_usuario)
{
	$this->pass_usuario=$pass_usuario;
}
public function getPass_usuario()
{
	return $this->pass;
}
public function setFecha_usuario($fecha_usuario)
{
	$this->fecha_usuario=$fecha_usuario;
}
public function getFecha_usuario()
{
	return $this->fecha_usuario;
}
public function setUsuario($usuario)
{
	$this->usuario=$usuario;
}
public function getUsuario()
{
	return $this->usuario;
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