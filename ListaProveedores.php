<?php
//Establecer la conexion con la base de datos

//crear la conexion a la base de datos con una libreria

    //Requisitos:
	//1.Nombre del servidor
	//2.Nombre de usuario de acceso a la base de datos
	//3.La contraseña para el acceso a la base de datos
	//4.Nombre de la base de datos
	//5.La libreria para establecer el acceso


//variable de conexion a la base de datos

$conexion = new mysqli('localhost','root','','servalia');

//crear la consulta/sentencia
$query = "SELECT num_proveedor,nombre,direccion,telefono,correo FROM proveedor";

//verificar que la consulta no tenga erores o que existan datos
if($resultado = mysqli_query($conexion, $query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$listaProveedores =array();
	
	//Hay registros?
	if(mysqli_num_rows($resultado)>0)
	{
		// mysqly_fetch_assoc, quiere 
		while($renglon= mysqli_fetch_assoc($resultado))
		{
			// los corchetes indican registros/renglones/espacios
			$listaProveedores[] = array(
			//Index del arreglo         campo de la base de datos
			'num_proveedor'=>$renglon['num_proveedor'],
			'nombre'=>$renglon['nombre'],
			'direccion'=>$renglon['direccion'],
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

if($listaProveedores!=0)// que existan registros, desplegar informacion
{
?>

<h2>Lista Proveedores</h2>

<table border ="1">
     <tr>
	      <th>num_proveedor</th>
	      <th>nombre</th>
	      <th>direccion</th>
	      <th>telefono</th>
		  <th>correo</th>
	</tr>
            <?php
			// ciclo for each para arreglos
			  foreach ($listaProveedores AS $campo)
			  {
				  ?>
				     <tr>
					       <td><?=$campo['num_proveedor']?></td>
					       <td><?=$campo['nombre']?></td>
					       <td><?=$campo['direccion']?></td>
					       <td><?=$campo['telefono']?></td>
						   <td><?=$campo['correo']?></td>

				           <td> <a href="http://localhost/Servalia/?accion=EliminarProveedor&num_proveedor=<?=$campo['num_proveedor']?>">Eliminar </a></td>
						   <td> <a href="http://localhost/Servalia/?accion=verFormModificarProveedor&num_proveedor=<?=$campo['num_proveedor']?>">Modificar </a></td>
					 </tr>
				  <?php
			  }//Fin del foreach
             ?>			
	
</table>
<?php
}
// Fin del if NO BORRAR
?>