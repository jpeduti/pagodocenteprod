<?php
include_once("conexion.php");
class pp_nomina
{
	private $id_nomina;
	private $numero_nomina;
	private $descripcion;
	private $fecha_carga;
	private $tipo_nomina;
	private $mes_pago;
	private $cant_registros;
	private $total;
	private $estado_nomina;
	private $usuario;
	private $fecha_actualizacion;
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
public function nuevo($objPp_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO pp_nomina(numero_nomina,descripcion,fecha_carga,tipo_nomina,mes_pago,cant_registros,total,estado_nomina,usuario,fecha_actualizacion) VALUES(:numero_nomina,:descripcion,:fecha_carga,:tipo_nomina,:mes_pago,:cant_registros,:total,:estado_nomina,:usuario,:fecha_actualizacion)");
		$stm->bindParam(":numero_nomina",$objPp_nomina->numero_nomina);
		$stm->bindParam(":descripcion",$objPp_nomina->descripcion);
		$stm->bindParam(":fecha_carga",$objPp_nomina->fecha_carga);
		$stm->bindParam(":tipo_nomina",$objPp_nomina->tipo_nomina);
		$stm->bindParam(":mes_pago",$objPp_nomina->mes_pago);
		$stm->bindParam(":cant_registros",$objPp_nomina->cant_registros);
		$stm->bindParam(":total",$objPp_nomina->total);
		$stm->bindParam(":estado_nomina",$objPp_nomina->estado_nomina);
		$stm->bindParam(":usuario",$objPp_nomina->usuario);
		$stm->bindParam(":fecha_actualizacion",$objPp_nomina->fecha_actualizacion);
		$stm->execute();
		return $c->lastInsertId();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objPp_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_nomina SET numero_nomina=:numero_nomina,descripcion=:descripcion,fecha_carga=:fecha_carga,tipo_nomina=:tipo_nomina,mes_pago=:mes_pago,cant_registros=:cant_registros,total=:total,estado_nomina=:estado_nomina,usuario=:usuario,fecha_actualizacion=:fecha_actualizacion WHERE id_nomina=:id_nomina");
		$stm->bindParam(":id_nomina",$objPp_nomina->id_nomina);
		$stm->bindParam(":numero_nomina",$objPp_nomina->numero_nomina);
		$stm->bindParam(":descripcion",$objPp_nomina->descripcion);
		$stm->bindParam(":fecha_carga",$objPp_nomina->fecha_carga);
		$stm->bindParam(":tipo_nomina",$objPp_nomina->tipo_nomina);
		$stm->bindParam(":mes_pago",$objPp_nomina->mes_pago);
		$stm->bindParam(":cant_registros",$objPp_nomina->cant_registros);
		$stm->bindParam(":total",$objPp_nomina->total);
		$stm->bindParam(":estado_nomina",$objPp_nomina->estado_nomina);
		$stm->bindParam(":usuario",$objPp_nomina->usuario);
		$stm->bindParam(":fecha_actualizacion",$objPp_nomina->fecha_actualizacion);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function updateRegistros($id_nomina,$cant_registros)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_nomina SET cant_registros=:cant_registros WHERE id_nomina=:id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->bindParam(":cant_registros",$cant_registros);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function updateTotal($id_nomina,$total)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_nomina SET total=:total WHERE id_nomina=:id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->bindParam(":total",$total);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function cambiarEstado($id_nomina,$estado_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_nomina SET estado_nomina=:estado_nomina WHERE id_nomina=:id_nomina");
		$stm->bindParam(":estado_nomina",$estado_nomina);
		$stm->bindParam(":id_nomina",$id_nomina);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM pp_nomina WHERE id_nomina=:id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
//CONVERT(VARCHAR(32), HashBytes('MD5', 'email@dot.com'), 2)
public function buscarIdMd5($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("
			SELECT * FROM pp_nomina WHERE CONVERT(NVARCHAR(32),HashBytes('MD5',CONVERT(varchar, id_nomina)),2)=:id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_nomina WHERE id_nomina=:id_nomina");
		$stm->bindParam(":id_nomina",$id_nomina);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function calculaTotalPagar($id_nomina)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT sum(liquido) AS total_a_pagar FROM vw_pp_boleta_detalle WHERE id_nomina = :id_nomina AND id_boleta <> 0");
		$stm->bindParam(":id_nomina",$id_nomina);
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
		$stm=$c->prepare("SELECT * FROM pp_nomina");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_nomina($id_nomina)
{
	$this->id_nomina=$id_nomina;
}
public function getId_nomina()
{
	return $this->id_nomina;
}
public function setNumero_nomina($numero_nomina)
{
	$this->numero_nomina=$numero_nomina;
}
public function getNumero_nomina()
{
	return $this->numero_nomina;
}
public function setDescripcion($descripcion)
{
	$this->descripcion=$descripcion;
}
public function getDescripcion()
{
	return $this->descripcion;
}
public function setFecha_carga($fecha_carga)
{
	$this->fecha_carga=$fecha_carga;
}
public function getFecha_carga()
{
	return $this->fecha_carga;
}
public function setTipo_nomina($tipo_nomina)
{
	$this->tipo_nomina=$tipo_nomina;
}
public function getTipo_nomina()
{
	return $this->tipo_nomina;
}
public function setMes_pago($mes_pago)
{
	$this->mes_pago=$mes_pago;
}
public function getMes_pago()
{
	return $this->mes_pago;
}
public function setCant_registros($cant_registros)
{
	$this->cant_registros=$cant_registros;
}
public function getCant_registros()
{
	return $this->cant_registros;
}
public function setTotal($total)
{
	$this->total=$total;
}
public function getTotal()
{
	return $this->total;
}
public function setEstado_nomina($estado_nomina)
{
	$this->estado_nomina=$estado_nomina;
}
public function getEstado_nomina()
{
	return $this->estado_nomina;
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

}
?>
