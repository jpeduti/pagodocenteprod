<?php
include_once("conexion.php");
class pp_boleta
{
	private $id_boleta;
	private $id_nomina;
	private $fecha_boleta;
	private $numero_boleta;
	private $total;
	private $impuesto;
	private $liquido;
	private $con_sin_impuesto;
	private $estado_boleta;
	private $usuario;
	private $fecha_actualizacion;
	private $rut;
	private $ruta_boleta;
	private $ruta_xml;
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
public function nuevo($objPp_boleta)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO pp_boleta(id_nomina,fecha_boleta,numero_boleta,total,impuesto,liquido,con_sin_impuesto,estado_boleta,usuario,fecha_actualizacion,rut,ruta_boleta,ruta_xml) VALUES(:id_nomina,:fecha_boleta,:numero_boleta,:total,:impuesto,:liquido,:con_sin_impuesto,:estado_boleta,:usuario,:fecha_actualizacion,:rut,:ruta_boleta,:ruta_xml)");
		//echo "INSERT INTO pp_boleta(id_nomina,fecha_boleta,numero_boleta,total,impuesto,liquido,con_sin_impuesto,estado_boleta,usuario,fecha_actualizacion) VALUES($objPp_boleta->id_nomina,$objPp_boleta->fecha_boleta,$objPp_boleta->numero_boleta,$objPp_boleta->total,$objPp_boleta->impuesto,$objPp_boleta->liquido,$objPp_boleta->con_sin_impuesto,$objPp_boleta->estado_boleta,$objPp_boleta->usuario,$objPp_boleta->fecha_actualizacion)";exit;
		$stm->bindParam(":id_nomina",$objPp_boleta->id_nomina);
		$stm->bindParam(":fecha_boleta",$objPp_boleta->fecha_boleta);
		$stm->bindParam(":numero_boleta",$objPp_boleta->numero_boleta);
		$stm->bindParam(":total",$objPp_boleta->total);
		$stm->bindParam(":impuesto",$objPp_boleta->impuesto);
		$stm->bindParam(":liquido",$objPp_boleta->liquido);
		$stm->bindParam(":con_sin_impuesto",$objPp_boleta->con_sin_impuesto);
		$stm->bindParam(":estado_boleta",$objPp_boleta->estado_boleta);
		$stm->bindParam(":usuario",$objPp_boleta->usuario);
		$stm->bindParam(":fecha_actualizacion",$objPp_boleta->fecha_actualizacion);
		$stm->bindParam(":rut",$objPp_boleta->rut);
		$stm->bindParam(":ruta_boleta",$objPp_boleta->ruta_boleta);
		$stm->bindParam(":ruta_xml",$objPp_boleta->ruta_xml);
		$stm->execute();
		return $c->lastInsertId();
	}
	catch(PDOexception $ex)
	{
		print_r($objPp_boleta);

		print_r($ex->getMessage());

		exit;
		return 0;
	}
}
public function modificar($objPp_boleta)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_boleta SET id_nomina=:id_nomina,fecha_boleta=:fecha_boleta,numero_boleta=:numero_boleta,total=:total,impuesto=:impuesto,liquido=:liquido,con_sin_impuesto=:con_sin_impuesto,estado_boleta=:estado_boleta,usuario=:usuario,fecha_actualizacion=:fecha_actualizacion,rut=:rut,ruta_boleta=:ruta_boleta,ruta_xml=:ruta_xml WHERE id_boleta=:id_boleta");
		$stm->bindParam(":id_boleta",$objPp_boleta->id_boleta);
		$stm->bindParam(":id_nomina",$objPp_boleta->id_nomina);
		$stm->bindParam(":fecha_boleta",$objPp_boleta->fecha_boleta);
		$stm->bindParam(":numero_boleta",$objPp_boleta->numero_boleta);
		$stm->bindParam(":total",$objPp_boleta->total);
		$stm->bindParam(":impuesto",$objPp_boleta->impuesto);
		$stm->bindParam(":liquido",$objPp_boleta->liquido);
		$stm->bindParam(":con_sin_impuesto",$objPp_boleta->con_sin_impuesto);
		$stm->bindParam(":estado_boleta",$objPp_boleta->estado_boleta);
		$stm->bindParam(":usuario",$objPp_boleta->usuario);
		$stm->bindParam(":fecha_actualizacion",$objPp_boleta->fecha_actualizacion);
		$stm->bindParam(":rut",$objPp_boleta->rut);
		$stm->bindParam(":ruta_boleta",$objPp_boleta->ruta_boleta);
		$stm->bindParam(":ruta_xml",$objPp_boleta->ruta_xml);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_boleta)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM pp_boleta WHERE id_boleta=:id_boleta");
		$stm->bindParam(":id_boleta",$id_boleta);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_boleta)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_boleta WHERE id_boleta=:id_boleta");
		$stm->bindParam(":id_boleta",$id_boleta);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarIdNomina($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM vw_pp_boleta_detalle WHERE id_nomina=:id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarIdNominaExcel($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("select *,(select sum(monto_cuota) from pp_nomina_detalle where id_nomina=:id_nomina and rut=b.rut) as total_a_pago from pp_boleta b left join pp_profesor p on b.rut =p.rut where b.rut is not null and id_nomina = $id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}


public function buscarIdNominaRut($id_nomina,$rut)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_boleta WHERE id_nomina=:id_nomina and rut=:rut");
		//echo "SELECT * FROM pp_boleta WHERE id_nomina=$id_nomina and rut=$rut";exit;
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->bindParam(":rut",$rut);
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
		$stm=$c->prepare("SELECT * FROM pp_boleta");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_boleta($id_boleta)
{
	$this->id_boleta=$id_boleta;
}
public function getId_boleta()
{
	return $this->id_boleta;
}
public function setId_nomina($id_nomina)
{
	$this->id_nomina=$id_nomina;
}
public function getId_nomina()
{
	return $this->id_nomina;
}
public function setFecha_boleta($fecha_boleta)
{
	$this->fecha_boleta=$fecha_boleta;
}
public function getFecha_boleta()
{
	return $this->fecha_boleta;
}
public function setNumero_boleta($numero_boleta)
{
	$this->numero_boleta=$numero_boleta;
}
public function getNumero_boleta()
{
	return $this->numero_boleta;
}
public function setTotal($total)
{
	$this->total=$total;
}
public function getTotal()
{
	return $this->total;
}
public function setImpuesto($impuesto)
{
	$this->impuesto=$impuesto;
}
public function getImpuesto()
{
	return $this->impuesto;
}
public function setLiquido($liquido)
{
	$this->liquido=$liquido;
}
public function getLiquido()
{
	return $this->liquido;
}
public function setCon_sin_impuesto($con_sin_impuesto)
{
	$this->con_sin_impuesto=$con_sin_impuesto;
}
public function getCon_sin_impuesto()
{
	return $this->con_sin_impuesto;
}
public function setEstado_boleta($estado_boleta)
{
	$this->estado_boleta=$estado_boleta;
}
public function getEstado_boleta()
{
	return $this->estado_boleta;
}
public function setUsuario($usuario)
{
	$this->usuario=$usuario;
}
public function getUsuario()
{
	return $this->usuario;
}
public function setFecha_actualizacion($fecha_actualizacion)
{
	$this->fecha_actualizacion=$fecha_actualizacion;
}
public function getFecha_actualizacion()
{
	return $this->fecha_actualizacion;
}

public function setRut($rut)
{
	$this->rut=$rut;
}
public function getRut()
{
	return $this->rut;
}

public function setRuta_boleta($ruta_boleta)
{
	$this->ruta_boleta=$ruta_boleta;
}
public function getRuta_boleta()
{
	return $this->ruta_boleta;
}

public function setRuta_xml($ruta_xml)
{
	$this->ruta_xml=$ruta_xml;
}
public function getRuta_xml()
{
	return $this->ruta_xml;
}
}
?>
