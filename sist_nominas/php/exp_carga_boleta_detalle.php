<?php
include_once('../DAL/pp_boleta.php');
$pp_boleta = new pp_boleta();
$id_nomina='';
if(isset($_GET['nid'])){
	$id_nomina=$_GET['nid'];

}
$lst = $pp_boleta->buscarIdNominaExcel($id_nomina);
header("Content-type: application/vnd.ms-excel; name='excel'");

header("Pragma: no-cache");
header("Expires: 0");
header("Content-Disposition: filename=detalle.xls");

?>
<table>
	<thead>
		<tr>
			<th>Rut profesor</th>
			<th>Nombres</th>
			<th>Apellidos</th>
			<th>Total a pagar</th>
			<th>Monto</th>
			<th>Impuesto</th>
			<th>Liquido</th>
			<th>Estado</th>
		</tr>
	</thead>
	<?php
	foreach($lst as $i){
	?>
		<tr>
			<td><?php echo $i["rut"];?></td>
			<td><?php echo $i["nombre"];?></td>
			<td><?php echo $i["paterno"];?></td>
			<td><?php echo $i["total_a_pago"];?></td>
			<td><?php echo $i["total"];?></td>
			<td><?php echo $i["impuesto"];?></td>
			<td><?php echo $i["liquido"];?></td>
			<td><?php echo $i["estado_boleta"];?></td>
		</tr>
	<?php
	}
	?>
</table>