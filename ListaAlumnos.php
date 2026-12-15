<?php
// Variable conexion a la base de datos
$conexion = new mysqli('localhost', 'root', '', 'servalia');

// Crear la consulta/sentencia 
$query = "SELECT idAlumno, APaterno, AMaterno, Nombre, estatura, edad, grupo FROM alumnos";

// Inicializar el arreglo afuera para evitar errores si la consulta falla
$listaAlumnos = array();

// Verificar que la consulta no tenga errores o que existan datos
if ($resultado = mysqli_query($conexion, $query)) {
    
    // Hay registros?
    if (mysqli_num_rows($resultado) > 0) {
        
        // mysqli_fetch_assoc acomoda la informacion respetando mayusculas y minusculas del SELECT
        while ($renglon = mysqli_fetch_assoc($resultado)) {
            $listaAlumnos[] = array(
                // INDICE de arreglo    CAMPO de la base de datos
                'idAlumno' => $renglon['idAlumno'],
                'APaterno' => $renglon['APaterno'],
                'AMaterno' => $renglon['AMaterno'],
                'Nombre'   => $renglon['Nombre'],
                'estatura' => $renglon['estatura'],
                'edad'     => $renglon['edad'],
                'grupo'    => $renglon['grupo'] // NO LLEVA COMA
            ); // Fin del arreglo, NO BORRAR
        } // Fin while, NO BORRAR
    } // Fin del if, NO BORRAR
} else {
    // Si hubo un error desplegarlo
    echo mysqli_error($conexion);
}
?>

<h2>Lista de Alumnos</h2>

<?php if (!empty($listaAlumnos)) { // Verifica que existan registros ?>
<table border="1"> 
    <tr>
        <th>Id del Alumno</th>
        <th>Apellido Paterno</th>
        <th>Apellido Materno</th>
        <th>Nombre</th>
        <th>Estatura</th>
        <th>Edad</th>
        <th>Grupo</th>
        <th colspan="2">Acciones</th>
    </tr>
   
    <?php 
    // El ciclo foreach es especial para arreglos
    foreach ($listaAlumnos as $campos) {
    ?>
    <tr>
        <td><?= $campos['idAlumno'] ?></td>
        <td><?= $campos['APaterno'] ?></td>
        <td><?= $campos['AMaterno'] ?></td>
        <td><?= $campos['Nombre'] ?></td>
        <td><?= $campos['estatura'] ?></td>
        <td><?= $campos['edad'] ?></td>
        <td><?= $campos['grupo'] ?></td>
        <!-- ? y & son para separar variables en las direcciones, envio de datos visible (GET) -->
        <td><a href="http://localhost/servalia/?accion=verEliminarAlumno&idAlumno=<?= $campos['idAlumno'] ?>">ELIMINAR</a></td>
        <td><a href="http://localhost/servalia/?accion=verFormModificarAlumno&idAlumno=<?= $campos['idAlumno'] ?>">MODIFICAR</a></td>
    </tr>
    <?php
    } // Fin del foreach, NO borrar
    ?>
</table>
<?php } else { ?>
    <p>No hay alumnos registrados.</p>
<?php } ?>