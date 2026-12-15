<?php
$conexion = new mysqli('localhost', 'root', '', 'servalia');

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}
$conexion->set_charset("utf8mb4");

$tabla = $_GET['tabla'] ?? '';
$termino = trim($_GET['termino'] ?? '');
$resultados = [];
$columnas = [];
$llavePrimaria = '';
$accionEliminar = '';
$accionModificar = '';
$error = '';

if ($tabla !== '' && $termino !== '') {
    switch ($tabla) {
        case 'alumnos':
            $columnas = ['idAlumno', 'APaterno', 'AMaterno', 'Nombre', 'estatura', 'edad', 'grupo'];
            $llavePrimaria = 'idAlumno';
            $accionEliminar = 'verEliminarAlumno';
            $accionModificar = 'verFormModificarAlumno';
            break;

        case 'categorias':
            $columnas = ['IDCategoria', 'NombreCategoria', 'Descripcion', 'Etiqueta'];
            $llavePrimaria = 'IDCategoria';
            $accionEliminar = 'EliminarCategoria';
            $accionModificar = 'verFormModificarCategoria';
            break;

        case 'clientes':
            $columnas = ['num_cliente', 'nombres', 'apellidos', 'telefono', 'correo'];
            $llavePrimaria = 'num_cliente';
            $accionEliminar = 'EliminarCliente';
            $accionModificar = 'verFormModificarCliente';
            break;

        case 'empleados':
            $columnas = ['Id_empleado', 'apellidos', 'nombres', 'edad', 'correo'];
            $llavePrimaria = 'Id_empleado';
            $accionEliminar = 'EliminarEmpleado';
            $accionModificar = 'verFormModificarEmpleado';
            break;

        case 'productos':
            $columnas = ['IDProducto', 'Nombre_Producto', 'Precio', 'Stock'];
            $llavePrimaria = 'IDProducto';
            $accionEliminar = 'EliminarProducto';
            $accionModificar = 'verFormModificarProducto';
            break;

        case 'proveedor':
            $columnas = ['num_proveedor', 'nombre', 'direccion', 'telefono', 'correo'];
            $llavePrimaria = 'num_proveedor';
            $accionEliminar = 'EliminarProveedor';
            $accionModificar = 'verFormModificarProveedor';
            break;

        default:
            $error = 'La tabla seleccionada no es válida.';
            break;
    }

    if ($error === '') {
        $condiciones = [];
        foreach ($columnas as $col) {
            $condiciones[] = "CAST($col AS CHAR) LIKE ?";
        }
        $whereSQL = implode(' OR ', $condiciones);
        $listaColumnasSQL = implode(', ', $columnas);

        $sql = "SELECT $listaColumnasSQL FROM $tabla WHERE $whereSQL";
        $stmt = $conexion->prepare($sql);

        $busqueda = "%$termino%";
        $tipos = str_repeat('s', count($columnas));
        $params = array_fill(0, count($columnas), $busqueda);

        $stmt->bind_param($tipos, ...$params);
        $stmt->execute();
        $res = $stmt->get_result();

        while ($fila = $res->fetch_assoc()) {
            $resultados[] = $fila;
        }
        $stmt->close();
    }
}
?>

<h2>Resultados de b&uacute;squeda en: <?= htmlspecialchars(ucfirst($tabla)) ?></h2>
<p>T&eacute;rmino buscado: <strong><?= htmlspecialchars($termino) ?></strong></p>

<?php if ($error !== ''): ?>
    <p><?= htmlspecialchars($error) ?></p>
<?php elseif (count($resultados) === 0): ?>
    <p>No se encontraron coincidencias para "<?= htmlspecialchars($termino) ?>" en la tabla <?= htmlspecialchars($tabla) ?>.</p>
<?php else: ?>
    <table border="1">
        <tr>
            <?php foreach ($columnas as $col): ?>
                <th><?= htmlspecialchars($col) ?></th>
            <?php endforeach; ?>
            <th colspan="2">Acciones</th>
        </tr>
        <?php foreach ($resultados as $campo): ?>
            <tr>
                <?php foreach ($columnas as $col): ?>
                    <td><?= htmlspecialchars($campo[$col]) ?></td>
                <?php endforeach; ?>
                <td>
                    <a href="http://localhost/Servalia/?accion=<?= $accionEliminar ?>&<?= $llavePrimaria ?>=<?= urlencode($campo[$llavePrimaria]) ?>">Eliminar</a>
                </td>
                <td>
                    <a href="http://localhost/Servalia/?accion=<?= $accionModificar ?>&<?= $llavePrimaria ?>=<?= urlencode($campo[$llavePrimaria]) ?>">Modificar</a>
                </td>
            </tr>
        <?php endforeach; ?>
    </table>
<?php endif; ?>