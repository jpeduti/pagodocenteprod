<?php
include_once("conexion.php");
class presupuesto
{
	private $id_presupuesto;
	
	private $tipo;
	private $categoria;
	private $id_ceco;
	private $id_cuenta;
	private $id_descripcion;
	private $id_proyecto;
	private $id_version;
	private $ano;
	private $total;
	private $enero;
	private $febrero;
	private $marzo;
	private $abril;
	private $mayo;
	private $junio;
	private $julio;
	private $agosto;
	private $septiembre;
	private $octubre;
	private $noviembre;
	private $diciembre;
	private $id_usuario;
	private $fecha_actualizacion;
	private $glosa;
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
public function nuevo($objPresupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO PPTO_PRESUPUESTO(tipo,categoria,id_ceco,id_cuenta,id_descripcion,id_proyecto,id_version,ano,total,enero,febrero,marzo,abril,mayo,junio,julio,agosto,septiembre,octubre,noviembre,diciembre,id_usuario,fecha_actualizacion,glosa) VALUES(:tipo,:categoria,:id_ceco,:id_cuenta,:id_descripcion,:id_proyecto,:id_version,:ano,:total,:enero,:febrero,:marzo,:abril,:mayo,:junio,:julio,:agosto,:septiembre,:octubre,:noviembre,:diciembre,:id_usuario,:fecha_actualizacion,:glosa)");
		
		$stm->bindParam(":tipo",$objPresupuesto->tipo);
		$stm->bindParam(":categoria",$objPresupuesto->categoria);
		$stm->bindParam(":id_ceco",$objPresupuesto->id_ceco);
		$stm->bindParam(":id_cuenta",$objPresupuesto->id_cuenta);
		$stm->bindParam(":id_descripcion",$objPresupuesto->id_descripcion);
		$stm->bindParam(":id_proyecto",$objPresupuesto->id_proyecto);
		$stm->bindParam(":id_version",$objPresupuesto->id_version);
		$stm->bindParam(":ano",$objPresupuesto->ano);
		$stm->bindParam(":total",$objPresupuesto->total);
		$stm->bindParam(":enero",$objPresupuesto->enero);
		$stm->bindParam(":febrero",$objPresupuesto->febrero);
		$stm->bindParam(":marzo",$objPresupuesto->marzo);
		$stm->bindParam(":abril",$objPresupuesto->abril);
		$stm->bindParam(":mayo",$objPresupuesto->mayo);
		$stm->bindParam(":junio",$objPresupuesto->junio);
		$stm->bindParam(":julio",$objPresupuesto->julio);
		$stm->bindParam(":agosto",$objPresupuesto->agosto);
		$stm->bindParam(":septiembre",$objPresupuesto->septiembre);
		$stm->bindParam(":octubre",$objPresupuesto->octubre);
		$stm->bindParam(":noviembre",$objPresupuesto->noviembre);
		$stm->bindParam(":diciembre",$objPresupuesto->diciembre);
		$stm->bindParam(":id_usuario",$objPresupuesto->id_usuario);
		$stm->bindParam(":fecha_actualizacion",$objPresupuesto->fecha_actualizacion);
		$stm->bindParam(":glosa",$objPresupuesto->glosa);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objPresupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE ppto_presupuesto SET tipo=:tipo,categoria=:categoria,id_ceco=:id_ceco,id_descripcion=:id_descripcion,id_proyecto=:id_proyecto,id_version=:id_version,ano=:ano,total=:total,enero=:enero,febrero=:febrero,marzo=:marzo,abril=:abril,mayo=:mayo,junio=:junio,julio=:julio,agosto=:agosto,septiembre=:septiembre,octubre=:octubre,noviembre=:noviembre,diciembre=:diciembre,id_usuario=:id_usuario,fecha_actualizacion=:fecha_actualizacion,glosa=:glosa WHERE id_presupuesto=:id_presupuesto");
		$stm->bindParam(":id_presupuesto",$objPresupuesto->id_presupuesto);

		$stm->bindParam(":tipo",$objPresupuesto->tipo);
		$stm->bindParam(":categoria",$objPresupuesto->categoria);
		$stm->bindParam(":id_ceco",$objPresupuesto->id_ceco);
		//$stm->bindParam(":id_cuenta",$objPresupuesto->id_cuenta);
		$stm->bindParam(":id_descripcion",$objPresupuesto->id_descripcion);
		$stm->bindParam(":id_proyecto",$objPresupuesto->id_proyecto);
		$stm->bindParam(":id_version",$objPresupuesto->id_version);
		$stm->bindParam(":ano",$objPresupuesto->ano);
		$stm->bindParam(":total",$objPresupuesto->total);
		$stm->bindParam(":enero",$objPresupuesto->enero);
		$stm->bindParam(":febrero",$objPresupuesto->febrero);
		$stm->bindParam(":marzo",$objPresupuesto->marzo);
		$stm->bindParam(":abril",$objPresupuesto->abril);
		$stm->bindParam(":mayo",$objPresupuesto->mayo);
		$stm->bindParam(":junio",$objPresupuesto->junio);
		$stm->bindParam(":julio",$objPresupuesto->julio);
		$stm->bindParam(":agosto",$objPresupuesto->agosto);
		$stm->bindParam(":septiembre",$objPresupuesto->septiembre);
		$stm->bindParam(":octubre",$objPresupuesto->octubre);
		$stm->bindParam(":noviembre",$objPresupuesto->noviembre);
		$stm->bindParam(":diciembre",$objPresupuesto->diciembre);
		$stm->bindParam(":id_usuario",$objPresupuesto->id_usuario);
		$stm->bindParam(":fecha_actualizacion",$objPresupuesto->fecha_actualizacion);
		$stm->bindParam(":glosa",$objPresupuesto->glosa);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_presupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("DELETE FROM ppto_presupuesto WHERE id_presupuesto=:id_presupuesto");
		$stm->bindParam(":id_presupuesto",$id_presupuesto);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function traerForeCast($id_ceco,$id_cuenta,$ano){
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT sum(total) as total FROM PPTO_FORECAST WHERE ano=:ano and id_ceco=:id_ceco and id_cuenta=:id_cuenta");
		$stm->bindParam(":ano",$ano);
		$stm->bindParam(":id_ceco",$id_ceco);
		$stm->bindParam(":id_cuenta",$id_cuenta);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_presupuesto)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM ppto_presupuesto WHERE id_presupuesto=:id_presupuesto");
		$stm->bindParam(":id_presupuesto",$id_presupuesto);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function filtrarInforme($filtros)
{
	/*$filtros="";
	if($id_ceco==0){

	}else{
		$filtros=$filtros." and p.id_ceco in (".$id_ceco.")";
	}
	if($id_version==0){

	}else{
		$filtros=$filtros." and p.id_version = '".$id_version."'";
	}*/
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM PPTO_PRESUPUESTO_CONSOLIDADO as p inner join ppto_cuenta_contable as c on p.id_cuenta = c.id_cuenta_contable inner join ppto_ceco as ceco on ceco.id_ceco = p.id_ceco inner join ppto_descripcion as cat on cat.id_descripcion = p.id_descripcion left join ppto_proyecto as pro on pro.id_proyecto = p.id_proyecto WHERE 1=1 ".$filtros);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function filtrarInformeCarreras($filtros)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM PPTO_VW_INGRESOS_POR_CARRERAS  WHERE 1=1 ".$filtros);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function filtrarInformeSede($filtros)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM PPTO_VW_INFORME_SEDE  WHERE 1=1 ".$filtros);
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
		$stm=$c->prepare("SELECT * FROM ppto_presupuesto");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function getAllbyCategoria($id_categoria)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("select * from ppto_presupuesto as p  inner join ppto_descripcion as cat on p.id_descripcion = cat.id_descripcion inner join ppto_ceco as c on c.id_ceco = p.id_ceco inner join ppto_cuenta_contable as cu on cu.id_cuenta_contable = p.id_cuenta WHERE cat.id_descripcion=:id_descripcion");
		$stm->bindParam(":id_descripcion",$id_categoria);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_presupuesto($id_presupuesto)
{
	$this->id_presupuesto=$id_presupuesto;
}
public function getId_presupuesto()
{
	return $this->id_presupuesto;
}
public function setTipo($tipo)
{
	$this->tipo=$tipo;
}
public function getTipo()
{
	return $this->tipo;
}
public function setCategoria($categoria)
{
	$this->categoria=$categoria;
}
public function getCategoria()
{
	return $this->categoria;
}
public function setId_ceco($id_ceco)
{
	$this->id_ceco=$id_ceco;
}
public function getId_ceco()
{
	return $this->id_ceco;
}
public function setId_cuenta($id_cuenta)
{
	$this->id_cuenta=$id_cuenta;
}
public function getId_cuenta()
{
	return $this->id_cuenta;
}
public function setId_descripcion($id_descripcion)
{
	$this->id_descripcion=$id_descripcion;
}
public function getId_descripcion()
{
	return $this->id_descripcion;
}
public function setId_proyecto($id_proyecto)
{
	$this->id_proyecto=$id_proyecto;
}
public function getId_proyecto()
{
	return $this->id_proyecto;
}
public function setId_version($id_version)
{
	$this->id_version=$id_version;
}
public function getId_version()
{
	return $this->id_version;
}
public function setAno($ano)
{
	$this->ano=$ano;
}
public function getAno()
{
	return $this->ano;
}
public function setTotal($total)
{
	$this->total=$total;
}
public function getTotal()
{
	return $this->total;
}
public function setEnero($enero)
{
	$this->enero=$enero;
}
public function getEnero()
{
	return $this->enero;
}
public function setFebrero($febrero)
{
	$this->febrero=$febrero;
}
public function getFebrero()
{
	return $this->febrero;
}
public function setMarzo($marzo)
{
	$this->marzo=$marzo;
}
public function getMarzo()
{
	return $this->marzo;
}
public function setAbril($abril)
{
	$this->abril=$abril;
}
public function getAbril()
{
	return $this->abril;
}
public function setMayo($mayo)
{
	$this->mayo=$mayo;
}
public function getMayo()
{
	return $this->mayo;
}
public function setJunio($junio)
{
	$this->junio=$junio;
}
public function getJunio()
{
	return $this->junio;
}
public function setJulio($julio)
{
	$this->julio=$julio;
}
public function getJulio()
{
	return $this->julio;
}
public function setAgosto($agosto)
{
	$this->agosto=$agosto;
}
public function getAgosto()
{
	return $this->agosto;
}
public function setSeptiembre($septiembre)
{
	$this->septiembre=$septiembre;
}
public function getSeptiembre()
{
	return $this->septiembre;
}
public function setOctubre($octubre)
{
	$this->octubre=$octubre;
}
public function getOctubre()
{
	return $this->octubre;
}
public function setNoviembre($noviembre)
{
	$this->noviembre=$noviembre;
}
public function getNoviembre()
{
	return $this->noviembre;
}
public function setDiciembre($diciembre)
{
	$this->diciembre=$diciembre;
}
public function getDiciembre()
{
	return $this->diciembre;
}
public function setId_usuario($id_usuario)
{
	$this->id_usuario=$id_usuario;
}
public function getId_usuario()
{
	return $this->id_usuario;
}
public function setFecha_actualizacion($fecha_actualizacion)
{
	$this->fecha_actualizacion=$fecha_actualizacion;
}
public function getFecha_actualizacion()
{
	return $this->fecha_actualizacion;
}

public function setGlosa($glosa)
{
	$this->glosa=$glosa;
}
public function getGlosa()
{
	return $this->glosa;
}

}
?>
