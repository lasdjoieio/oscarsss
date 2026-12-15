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
$query = "SELECT IDCategoria,NombreCategoria,Descripcion,Etiqueta FROM categorias";

//verificar que la consulta no tenga erores o que existan datos
if($resultado = mysqli_query($conexion, $query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$listaCategorias =array();
	
	//Hay registros?
	if(mysqli_num_rows($resultado)>0)
	{
		// mysqly_fetch_assoc, quiere 
		while($renglon= mysqli_fetch_assoc($resultado))
		{
			// los corchetes indican registros/renglones/espacios
			$listaCategorias[] = array(
			//Index del arreglo         campo de la base de datos
			    'IDCategoria'=>$renglon['IDCategoria'],
			    'NombreCategoria'=>$renglon['NombreCategoria'],
			    'Descripcion'=>$renglon['Descripcion'],
			    'Etiqueta'=>$renglon['Etiqueta'] // NO LLEVA COMA
			);//fin del arreglo, NO BORRAR
		}//fin while, NO BORRAR
	}//fin del if, NO BORRAR
}else
{
	// si hubu un error, desplegarlo
	echo mysqli_error($conexion);
}
print_r($listaCategorias);
if($listaCategorias!=0)// que existan registros, desplegar informacion
{
?>

<h2>Lista Categorias</h2>

<table border ="1">
     <tr>
	      <th>IDCategoria</th>
	      <th>NombreCategoria</th>
	      <th>Descripcion</th>
	      <th>Etiqueta</th>
	</tr>
            <?php
			// ciclo for each para arreglos
			  foreach ($listaCategorias AS $campo)
			  {
				  ?>
				     <tr>
					       <td><?=$campo['IDCategoria']?></td>
					       <td><?=$campo['NombreCategoria']?></td>
					       <td><?=$campo['Descripcion']?></td>
					       <td><?=$campo['Etiqueta']?></td>
						   <td> <a href="http://localhost/servalia/?accion=EliminarCategoria&IDCategoria=<?=$campo['IDCategoria']?>">Eliminar </a></td>
						   <td> <a href="http://localhost/servalia/?accion=verFormModificarCategoria&IDCategoria=<?=$campo['IDCategoria']?>">Modificar </a></td>
				 
					 </tr>
				  <?php
			  }//Fin del foreach
             ?>			
	
</table>
<?php
}
// Fin del if NO BORRAR
?>