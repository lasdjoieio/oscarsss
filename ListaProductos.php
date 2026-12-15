<?php
//Establecer la conexion con la base de datos

//crear la conexion a la base de datos con una libreria

    //Requisitos:
	//1.Nombre del servidor
	//2.Nombre de usuario de acceso a la base de datos
	//3.La contrasena para el acceso a la base de datos
	//4.Nombre de la base de datos
	//5.La libreria para establecer el acceso


//variable de conexion a la base de datos

$conexion = new mysqli('localhost','root','','servalia');
print_r($conexion);

//crear la consulta/sentencia
$query = "SELECT IDProducto,Nombre_Producto,Precio,Stock FROM productos";

//verificar que la consulta no tenga erores o que existan datos
if($resultado = mysqli_query($conexion, $query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$listaProductos =array();
	
	//Hay registros?
	if(mysqli_num_rows($resultado)>0)
	{
		// mysqly_fetch_assoc, quiere 
		while($renglon= mysqli_fetch_assoc($resultado))
		{
			// los corchetes indican registros/renglones/espacios
			$listaProductos[] = array(
			//Index del arreglo         campo de la base de datos
			    'IDProducto'=>$renglon['IDProducto'],
			    'Nombre_Producto'=>$renglon['Nombre_Producto'],
			    'Precio'=>$renglon['Precio'],
			    'Stock'=>$renglon['Stock'] // NO LLEVA COMA
			);//fin del arreglo, NO BORRAR
		}//fin while, NO BORRAR
	}//fin del if, NO BORRAR
}else
{
	// si hubu un error, desplegarlo
	echo mysqli_error($conexion);
}
print_r($listaProductos);
if($listaProductos!=0)// que existan registros, desplegar informacion
{
?>

<h2>Lista Productos</h2>

<table border ="1">
     <tr>
	      <th>IDProducto</th>
	      <th>Nombre_Producto</th>
	      <th>Precio</th>
	      <th>Stock</th>
	</tr>
            <?php
			// ciclo for each para arreglos
			  foreach ($listaProductos AS $campo)
			  {
				  ?>
				     <tr>
					       <td><?=$campo['IDProducto']?></td>
					       <td><?=$campo['Nombre_Producto']?></td>
					       <td><?=$campo['Precio']?></td>
					       <td><?=$campo['Stock']?></td>
						   <td> <a href="http://localhost/servalia/?accion=EliminarProducto&IDProducto=<?=$campo['IDProducto']?>">Eliminar </a></td> 
						   <td> <a href="http://localhost/servalia/?accion=verFormModificarProducto&IDProducto=<?=$campo['IDProducto']?>">Modificar </a></td>
				 
					 </tr>
				  <?php
			  }//Fin del foreach
             ?>			
	
</table>
<?php
}
// Fin del if NO BORRAR
?>