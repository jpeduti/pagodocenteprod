<?php
include_once("conexion.php");
class pp_profesor
{
	private $id_profesor;
	private $rut;
	private $nombre;
	private $paterno;
	private $materno;
	private $id_banco;
	private $cta_banco;
	private $clave_umas;
	private $fecha_actualizacion;
	private $usuario;
	private $vigente;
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
public function nuevo($objPp_profesor)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("INSERT INTO pp_profesor(rut,nombre,paterno,materno,id_banco,cta_banco,clave_umas,fecha_actualizacion,usuario,vigente) VALUES(:rut,:nombre,:paterno,:materno,:id_banco,:cta_banco,:clave_umas,:fecha_actualizacion,:usuario,:vigente)");
		$stm->bindParam(":rut",$objPp_profesor->rut);
		$stm->bindParam(":nombre",$objPp_profesor->nombre);
		$stm->bindParam(":paterno",$objPp_profesor->paterno);
		$stm->bindParam(":materno",$objPp_profesor->materno);
		$stm->bindParam(":id_banco",$objPp_profesor->id_banco);
		$stm->bindParam(":cta_banco",$objPp_profesor->cta_banco);
		$stm->bindParam(":clave_umas",$objPp_profesor->clave_umas);
		$stm->bindParam(":fecha_actualizacion",$objPp_profesor->fecha_actualizacion);
		$stm->bindParam(":usuario",$objPp_profesor->usuario);
		$stm->bindParam(":vigente",$objPp_profesor->vigente);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function ingreso($rut_usuario,$clave)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_profesor WHERE rut=:rut_usuario and clave_umas=:clave");

		//echo "SELECT * FROM pp_profesor WHERE LTRIM(RTRIM(rut))='$rut_usuario' and clave_umas='$clave'";exit;
		//echo "SELECT * FROM dm_alumno WHERE CONCAT(alum_rut,alum_dv)='$rut_usuario' and alum_clave='$clave'";exit;
		$stm->bindParam(":rut_usuario",$rut_usuario);
		$stm->bindParam(":clave",$clave);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function ingresoLdap($rut_usuario)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_profesor WHERE rut=:rut_usuario and (vigente <> 0 or vigente is null)");

		//echo "SELECT * FROM pp_profesor WHERE LTRIM(RTRIM(rut))='$rut_usuario' and clave_umas='$clave'";exit;
		//echo "SELECT * FROM dm_alumno WHERE CONCAT(alum_rut,alum_dv)='$rut_usuario' and alum_clave='$clave'";exit;
		$stm->bindParam(":rut_usuario",$rut_usuario);
		//$stm->bindParam(":clave",$clave);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarClave($ci_profesor,$prof_clave)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_profesor WHERE ci_profesor=:ci_profesor and prof_clave=:prof_clave");
		
		$stm->bindParam(":ci_profesor",$ci_profesor);
		$stm->bindParam(":prof_clave",$prof_clave);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function cambio_clave($ci_profesor,$prof_clave)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_profesor SET prof_clave=:prof_clave WHERE ci_profesor=:ci_profesor");
		$stm->bindParam(":ci_profesor",$ci_profesor);
		$stm->bindParam(":prof_clave",$prof_clave);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function modificar($objPp_profesor)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("UPDATE pp_profesor SET rut=:rut,nombre=:nombre,paterno=:paterno,materno=:materno,id_banco=:id_banco,cta_banco=:cta_banco,clave_umas=:clave_umas,fecha_actualizacion=:fecha_actualizacion,usuario=:usuario WHERE id_profesor=:id_profesor");
		$stm->bindParam(":id_profesor",$objPp_profesor->id_profesor);
		$stm->bindParam(":rut",$objPp_profesor->rut);
		$stm->bindParam(":nombre",$objPp_profesor->nombre);
		$stm->bindParam(":paterno",$objPp_profesor->paterno);
		$stm->bindParam(":materno",$objPp_profesor->materno);
		$stm->bindParam(":id_banco",$objPp_profesor->id_banco);
		$stm->bindParam(":cta_banco",$objPp_profesor->cta_banco);
		$stm->bindParam(":clave_umas",$objPp_profesor->clave_umas);
		$stm->bindParam(":fecha_actualizacion",$objPp_profesor->fecha_actualizacion);
		$stm->bindParam(":usuario",$objPp_profesor->usuario);
		//$stm->bindParam(":vigente",$objPp_profesor->vigente);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function eliminar($id_profesor)
{
	try
	{
		$c=$this->con->getConn();
		$tipo_accion="Eliminacion";
		$usuario_bd=$_SESSION["nombre_usuario"];
		$tabla_afectada="pp_profesor";
		$id_afectado=$id_profesor;

		$stm=$c->prepare("SELECT * FROM pp_profesor WHERE id_profesor=:id_profesor");
		$stm->bindParam(":id_profesor",$id_profesor);
		$stm->execute();
		$datos_anterior=$stm->fetchAll(PDO::FETCH_ASSOC);
		
		// Limpiar datos antes de convertir a JSON para evitar problemas de codificación
		foreach($datos_anterior as &$row) {
			foreach($row as &$value) {
				if(is_string($value)) {
					// Remover caracteres problemáticos para SQL Server
					$value = str_replace(['\x00', '\x1a', '\x0d', '\x0a'], '', $value);
					// Convertir a UTF-8 si no lo está
					if(!mb_check_encoding($value, 'UTF-8')) {
						$value = mb_convert_encoding($value, 'UTF-8', 'ISO-8859-1');
					}
				}
			}
		}
		
		$datos_anterior=json_encode($datos_anterior, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
		
		// Para nvarchar(MAX) no necesitamos truncar
		$datos_anteriores = $datos_anterior;
		
		$stm=$c->prepare("INSERT INTO pp_log(tipo_accion,usuario_bd,tabla_afectada,id_afectado,datos_anteriores) VALUES(:tipo_accion,:usuario_bd,:tabla_afectada,:id_afectado,:datos_anteriores)");
		
		$stm->bindParam(":tipo_accion",$tipo_accion);
		$stm->bindParam(":usuario_bd",$usuario_bd);
		$stm->bindParam(":tabla_afectada",$tabla_afectada);
		$stm->bindParam(":id_afectado",$id_afectado);
		$stm->bindParam(":datos_anteriores",$datos_anteriores);
		$stm->execute();

		$stm=$c->prepare("update pp_profesor set vigente=0 where id_profesor=:id_profesor");
		$stm->bindParam(":id_profesor",$id_profesor);
		return $stm->execute();
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarId($id_profesor)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_profesor WHERE id_profesor=:id_profesor and (vigente <> 0 or vigente is null)");
		$stm->bindParam(":id_profesor",$id_profesor);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarRut($rut)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_profesor WHERE rut=:rut and (vigente <> 0 or vigente is null)");
		//echo "SELECT * FROM pp_profesor WHERE rut=$rut and (vigente <> 0 or vigente is null)";exit;
		$stm->bindParam(":rut",$rut);
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function buscarRutLike($rut)
{
	try
	{
		$c=$this->con->getConn();
		$stm=$c->prepare("SELECT * FROM pp_profesor WHERE rut like '%".$rut."%' and (vigente <> 0 or vigente is null)");
		//echo "SELECT * FROM pp_profesor WHERE rut=$rut";exit;
		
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
		$stm=$c->prepare("SELECT * FROM pp_profesor where (vigente <> 0 or vigente is null)");
		$stm->execute();
		return $stm->fetchAll(PDO::FETCH_ASSOC);
	}
	catch(PDOexception $ex)
	{
		return $ex->getMessage();
	}
}
public function setId_profesor($id_profesor)
{
	$this->id_profesor=$id_profesor;
}
public function getId_profesor()
{
	return $this->id_profesor;
}
public function setRut($rut)
{
	$this->rut=$rut;
}
public function getRut()
{
	return $this->rut;
}
public function setNombre($nombre)
{
	$this->nombre=$nombre;
}
public function getNombre()
{
	return $this->nombre;
}
public function setPaterno($paterno)
{
	$this->paterno=$paterno;
}
public function getPaterno()
{
	return $this->paterno;
}
public function setMaterno($materno)
{
	$this->materno=$materno;
}
public function getMaterno()
{
	return $this->materno;
}
public function setId_banco($id_banco)
{
	$this->id_banco=$id_banco;
}
public function getId_banco()
{
	return $this->id_banco;
}
public function setCta_banco($cta_banco)
{
	$this->cta_banco=$cta_banco;
}
public function getCta_banco()
{
	return $this->cta_banco;
}
public function setClave_umas($clave_umas)
{
	$this->clave_umas=$clave_umas;
}
public function getClave_umas()
{
	return $this->clave_umas;
}
public function setFecha_actualizacion($fecha_actualizacion)
{
	$this->fecha_actualizacion=$fecha_actualizacion;
}
public function getFecha_actualizacion()
{
	return $this->fecha_actualizacion;
}
public function setUsuario($usuario)
{
	$this->usuario=$usuario;
}
public function getUsuario()
{
	return $this->usuario;
}
public function setVigente($vigente)
{
	$this->vigente=$vigente;
}
public function getVigente()
{
	return $this->vigente;
}
}
?>
