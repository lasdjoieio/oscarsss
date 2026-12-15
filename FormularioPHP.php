<?php
//$REQUEST, es una variable global/superviable, es un arreglo
//print_r mostrar datos/arrelgos
//print_r($_REQUEST);

//es mostrar datos (variable o arreglo), pero muestra el tipo de datos
var_dump($_REQUEST);

//lectura de las variables donde tienen la informacion capturada el
$APaterno = $_REQUEST['txtxAPaterno'];
$Nombre = $_REQUEST['txtNombre'];
$AMaterno = $_REQUEST['txtAMaterno'];
$Grupo = $_REQUEST['txtGrupo'];
$Edad = $_REQUEST['txtEdad'];
$NombreUsuario = $_REQUEST['txtNombreUsuario'];
$Contrasena = $_REQUEST['txtContrasena'];
$Estado = $_REQUEST['txtEstado'];

//variable conexion a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'servalia');
print_r($conexion);

//sentencia de insertar datos
// el ID o llave primaria no se escribe en la sentencia
// sintaxis
//INSERT INTO NombreTable (campos) VALUES (datos a insertar/variables)
//la cantidad de campos son la misma que la cantidad de datos o variables
// el orden de los campos es el mismo que el orden de las variables o los datos
$query = "INSERT INTO alumnos (APaterno, AMaterno, Nombre, Grupo, Edad, NombreUsuario, Contrasena, Estado) values ($APaterno, $AMaterno, $Nombre, $Grupo, $Edad, $NombreUsuario, $Contrasena, $Estado)";

//verificar si hubo algunn error_get_last
if($resultado = mysqli_query($conexion, $query))
{
	//si todo salio bien se ejecuta la sentencia y se guardan los datos
	echo "Alumno registrado con exito ~.~";
}else
{
	//mostrar mensaje de error 
	echo "Error al registrar el alumno";
	echo exit(mysqli_error($conexion));//muestra el tipo de error
}
?>