<?php
//Establecer la conexion con la base de datos

//crear la conexion a la base de datos con una libreria

    //Requisitos:
	//1.Nombre del servidor
	//2.Nombre de usuario de acceso a la base de datos
	//3.La contrasena para el acceso a la base de datos
	//4.Nombre de la base de datos
	//5.La libreria para establecer el acceso

$conexion = new mysqli('localhost','root','','servalia');

//crear la consulta/sentencia
$query = "SELECT num_cliente,nombres,apellidos,telefono,correo FROM clientes";

//verificar que la consulta no tenga erores o que existan datos
if($resultado = mysqli_query($conexion, $query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$listaClientes =array();
	
	//Hay registros?
	if(mysqli_num_rows($resultado)>0)
	{
		// mysqly_fetch_assoc, quiere 
		while($renglon= mysqli_fetch_assoc($resultado))
		{
			// los corchetes indican registros/renglones/espacios
			$listaClientes[] = array(
			//Index del arreglo         campo de la base de datos
			    'num_cliente'=>$renglon['num_cliente'],
			    'nombres'=>$renglon['nombres'],
			    'apellidos'=>$renglon['apellidos'],
			    'telefono'=>$renglon['telefono'],
				'correo'=>$renglon['correo'] // NO LLEVA COMA
			);//fin del arreglo, NO BORRAR
		}//fin while, NO BORRAR
	}//fin del if, NO BORRAR
}else
{
	// si hubu un error, desplegarlo
	echo mysqli_error($conexion);
}
if($listaClientes!=0)// que existan registros, desplegar informacion
{
?>

<h2>Lista Clientes</h2>

<table border ="1">
     <tr>
	      <th>num_cliente</th>
	      <th>nombres</th>
	      <th>apellidos</th>
	      <th>telefono</th>
		  <th>correo</th>
	</tr>
            <?php
			// ciclo for each para arreglos
			  foreach ($listaClientes AS $campo)
			  {
				  ?>
				     <tr>
					       <td><?=$campo['num_cliente']?></td>
					       <td><?=$campo['nombres']?></td>
					       <td><?=$campo['apellidos']?></td>
					       <td><?=$campo['telefono']?></td>
						   <td><?=$campo['correo']?></td>
						   <td> <a href="http://localhost/servalia/?accion=EliminarCliente&num_cliente=<?=$campo['num_cliente']?>">Eliminar </a></td>
						   <td> <a href="http://localhost/servalia/?accion=verFormModificarCliente&num_cliente=<?=$campo['num_cliente']?>">Modificar </a></td>
				 
					 </tr>
				  <?php
			  }//Fin del foreach
             ?>			
	
</table>
<?php
}
// Fin del if NO BORRAR
?>