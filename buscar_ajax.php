<?php
header('Content-Type: application/json; charset=utf-8');

$esquema = [
    'alumnos' => [
        'label' => 'Alumnos',
        'campos' => [
            'idAlumno' => 'ID Alumno',
            'Nombre' => 'Nombre',
            'APaterno' => 'Apellido Paterno',
            'AMaterno' => 'Apellido Materno',
            'estatura' => 'Estatura',
            'edad' => 'Edad',
            'grupo' => 'Grupo'
        ]
    ],
    'categorias' => [
        'label' => 'Categorías',
        'campos' => [
            'IDCategoria' => 'ID Categoría',
            'NombreCategoria' => 'Nombre Categoría',
            'Descripcion' => 'Descripción',
            'Etiqueta' => 'Etiqueta'
        ]
    ],
    'clientes' => [
        'label' => 'Clientes',
        'campos' => [
            'num_cliente' => 'Núm. Cliente',
            'nombres' => 'Nombres',
            'apellidos' => 'Apellidos',
            'telefono' => 'Teléfono',
            'correo' => 'Correo'
        ]
    ],
    'empleados' => [
        'label' => 'Empleados',
        'campos' => [
            'Id_empleado' => 'ID Empleado',
            'nombres' => 'Nombres',
            'apellidos' => 'Apellidos',
            'edad' => 'Edad',
            'correo' => 'Correo'
        ]
    ],
    'encuentros' => [
        'label' => 'Encuentros',
        'campos' => [
            'ID_Encuentro' => 'ID Encuentro',
            'ID_Transaccion' => 'ID Transacción',
            'Producto_Recibido' => 'Producto Recibido',
            'Producto_Ofrecido' => 'Producto Ofrecido',
            'FechaHora_Encuentro' => 'Fecha y Hora'
        ]
    ],
    'productos' => [
        'label' => 'Productos',
        'campos' => [
            'IDProducto' => 'ID Producto',
            'Nombre_Producto' => 'Nombre Producto',
            'Precio' => 'Precio',
            'Stock' => 'Stock'
        ]
    ],
    'proveedor' => [
        'label' => 'Proveedores',
        'campos' => [
            'num_proveedor' => 'Núm. Proveedor',
            'nombre' => 'Nombre',
            'direccion' => 'Dirección',
            'telefono' => 'Teléfono',
            'correo' => 'Correo'
        ]
    ],
    'resenas' => [
        'label' => 'Reseñas',
        'campos' => [
            'ID_Resena' => 'ID Reseña',
            'ID_Solicitud' => 'ID Solicitud',
            'ID_Usuario' => 'ID Usuario',
            'Receptor' => 'Receptor',
            'Calificacion' => 'Calificación'
        ]
    ],
    'transacciones' => [
        'label' => 'Transacciones',
        'campos' => [
            'ID_Transaccion' => 'ID Transacción',
            'ID_Solicitud' => 'ID Solicitud',
            'ID_MetodoPago' => 'Método de Pago',
            'MandoTotal' => 'Monto / Mando Total',
            'Estatus_Transaccion' => 'Estatus'
        ]
    ],
    'usuarios' => [
        'label' => 'Usuarios',
        'campos' => [
            'ID_Usuario' => 'ID Usuario',
            'Nombre_Completo' => 'Nombre Completo',
            'Correo_Electronico' => 'Correo Electrónico',
            'Num_Celular' => 'Celular',
            'Fecha_Nacimiento' => 'Fecha de Nacimiento'
        ]
    ]
];

$modo = $_GET['modo'] ?? '';

if ($modo === 'campos') {
    $tabla = $_GET['tabla'] ?? '';
    if (!isset($esquema[$tabla])) {
        echo json_encode(['campos' => []]);
        exit;
    }
    echo json_encode(['campos' => $esquema[$tabla]['campos']]);
    exit;
}

if ($modo === 'buscar') {
    $tabla = $_GET['tabla'] ?? '';
    $campo = $_GET['campo'] ?? '';
    $termino = trim($_GET['termino'] ?? '');

    if (!isset($esquema[$tabla]) || !isset($esquema[$tabla]['campos'][$campo])) {
        echo json_encode(['error' => 'Tabla o campo no válido', 'filas' => []]);
        exit;
    }

    if ($termino === '') {
        echo json_encode(['columnas' => array_keys($esquema[$tabla]['campos']), 'filas' => []]);
        exit;
    }

    $conexion = new mysqli('localhost', 'root', '', 'servalia');
    if ($conexion->connect_error) {
        echo json_encode(['error' => 'Error de conexión a la base de datos', 'filas' => []]);
        exit;
    }
    $conexion->set_charset('utf8mb4');

    $columnasSql = implode(', ', array_map(fn($c) => "`$c`", array_keys($esquema[$tabla]['campos'])));
    $sql = "SELECT $columnasSql FROM `$tabla` WHERE CAST(`$campo` AS CHAR) LIKE ? LIMIT 25";

    $stmt = $conexion->prepare($sql);
    $like = '%' . $termino . '%';
    $stmt->bind_param('s', $like);
    $stmt->execute();
    $res = $stmt->get_result();

    $filas = [];
    while ($row = $res->fetch_assoc()) {
        $filas[] = $row;
    }

    echo json_encode([
        'columnas' => array_keys($esquema[$tabla]['campos']),
        'etiquetas' => $esquema[$tabla]['campos'],
        'filas' => $filas
    ]);
    exit;
}

echo json_encode(['error' => 'Modo no reconocido', 'filas' => []]);