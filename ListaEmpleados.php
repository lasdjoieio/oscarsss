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

//crear la consulta/sentencia
$query = "SELECT Id_empleado, apellidos,nombres,edad,correo FROM empleados";

//verificar que la consulta no tenga erores o que existan datos
if($resultado = mysqli_query($conexion, $query) )
{
	//si todo esta bien, agregar un arreglo para guardar la informacion 
	$listaEmpleados =array();
	
	//Hay registros?
	if(mysqli_num_rows($resultado)>0)
	{
		// mysqly_fetch_assoc, quiere 
		while($renglon= mysqli_fetch_assoc($resultado))
		{
			// los corchetes indican registros/renglones/espacios
			$listaEmpleados[] = array(
			//Index del arreglo         campo de la base de datos
			    'Id_empleado'=>$renglon['Id_empleado'],
			    'apellidos'=>$renglon['apellidos'],
			    'nombres'=>$renglon['nombres'],
			    'edad'=>$renglon['edad'],
				'correo'=>$renglon['correo'] // NO LLEVA COMA
			);//fin del arreglo, NO BORRAR
		}//fin while, NO BORRAR
	}//fin del if, NO BORRAR
}else
{
	// si hubu un error, desplegarlo
	echo mysqli_error($conexion);
}
if($listaEmpleados!=0)// que existan registros, desplegar informacion
{
?>

<h2>Lista Empleados</h2>

<table border ="1">
     <tr>
	      <th>Id_empleado</th>
	      <th>apellidos</th>
	      <th>nombres</th>
	      <th>edad</th>
		  <th>correo</th>
	</tr>
            <?php
			// ciclo for each para arreglos
			  foreach ($listaEmpleados AS $campo)
			  {
				  ?>
				     <tr>
					       <td><?=$campo['Id_empleado']?></td>
					       <td><?=$campo['apellidos']?></td>
					       <td><?=$campo['nombres']?></td>
					       <td><?=$campo['edad']?></td>
						   <td><?=$campo['correo']?></td>
						   <td> <a href="http://localhost/servalia/?accion=EliminarEmpleado&Id_empleado=<?=$campo['Id_empleado']?>">Eliminar </a></td>
						   <td> <a href="http://localhost/servalia/?accion=verFormModificarEmpleado&Id_empleado=<?=$campo['Id_empleado']?>">Modificar </a></td>
				 
					 </tr>
				  <?php
			  }//Fin del foreach
             ?>			
	
</table>
<?php
}
// Fin del if NO BORRAR
?>