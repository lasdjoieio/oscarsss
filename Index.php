<?php
// Este archivo es el punto de entrada principal y enruta según el parámetro GET 'accion'

$accion = isset($_GET['accion']) ? $_GET['accion'] : null;

include("menu.php");

switch ($accion) {
    // ==== BÚSQUEDA ====
    case 'buscar':
        include("Buscar.php");
        break;

    // ==== PRODUCTOS ====
    case 'verListaProductos':
        include("Productos/ListaProductos.php");
        break;

    case 'verAgregarProducto':
        include("Productos/AgregarProducto.php");
        break;

    case 'verFormRegistrarProducto':
        include("Productos/FormRegistrarProducto.php");
        break;

    case 'verFormModificarProducto':
        include("Productos/FormModificarProducto.php");
        break;

    case 'verModificarProductos':
        include("Productos/ModificarProductos.php");
        break;

    case 'verEliminarProducto':
    case 'EliminarProducto':
        include("Productos/EliminarProducto.php");
        break;

    // ==== CATEGORÍAS ====
    case 'verListaCategorias':
        include("ListaCategorias.php");
        break;

    case 'verFormRegistrarCategoria':
        include("categorias/FormRegistrarCategoria.php");
        break;

    case 'verFormModificarCategoria':
        include("categorias/FormModificarCategoria.php");
        break;

    case 'EliminarCategoria':
        include("categorias/EliminarCategoria.php");
        break;

    // ==== CLIENTES ====
    case 'verListaClientes':
        include("ListaClientes.php");
        break;

    case 'verFormRegistrarCliente':
        include("clientes/FormRegistrarCliente.php");
        break;

    case 'verFormModificarCliente':
        include("clientes/FormModificarCliente.php");
        break;

    case 'EliminarCliente':
        include("clientes/EliminarCliente.php");
        break;

    // ==== EMPLEADOS ====
    case 'verListaEmpleados':
        include("ListaEmpleados.php");
        break;

    case 'verFormRegistrarEmpleado':
        include("empleados/FormRegistrarEmpleado.php");
        break;

    case 'verFormModificarEmpleado':
        include("empleados/FormModificarEmpleado.php");
        break;

    case 'EliminarEmpleado':
        include("empleados/EliminarEmpleado.php");
        break;

    // ==== PROVEEDORES ====
    case 'verListaProveedores':
        include("ListaProveedores.php");
        break;

    case 'verFormRegistrarProveedor':
        include("Proveedores/FormRegistrarProveedor.php");
        break;

    case 'verFormModificarProveedor':
        include("Proveedores/FormModificarProveedor.php");
        break;

    case 'EliminarProveedor':
        include("Proveedores/EliminarProveedor.php");
        break;

    // ==== ALUMNOS ====
    case 'verListaAlumnos':
        include("ListaAlumnos.php");
        break;

    case 'verFormRegistrarAlumno':
        include("Alumnos/FormRegistrarAlumno.php");
        break;

    case 'verFormModificarAlumno':
        include("Alumnos/FormModificarAlumno.php");
        break;

    case 'verEliminarAlumno':
        include("Alumnos/EliminarAlumno.php");
        break;

    // ==== USUARIOS ====
    case 'verListaUsuario':
        include("Usuarios/ListaUsuario.php");
        break;

    case 'verAgregarUsuario':
        include("Usuarios/AgregarUsuario.php");
        break;

    case 'verFormRegistrarUsuario':
        include("Usuarios/FormRegistrarUsuario.php");
        break;

    case 'verFormModificarUsuario':
        include("Usuarios/FormModificarUsuario.php");
        break;

    case 'verModificarUsuario':
        include("Usuarios/ModificarUsuario.php");
        break;

    case 'verEliminarUsuario':
        include("Usuarios/EliminarUsuario.php");
        break;

    // ==== ENCUENTROS ====
    case 'verListaEncuentro':
        include("Encuentros/ListaEncuentro.php");
        break;

    case 'verAgregarEncuentro':
        include("Encuentros/AgregarEncuentro.php");
        break;

    case 'verFormRegistrarEncuentro':
        include("Encuentros/FormRegistrarEncuentro.php");
        break;

    case 'verFormModificarEncuentro':
        include("Encuentros/FormModificarEncuentro.php");
        break;

    case 'verModificarEncuentro':
        include("Encuentros/ModificarEncuentro.php");
        break;

    case 'verEliminarEncuentro':
        include("Encuentros/EliminarEncuentro.php");
        break;

    // ==== TRANSACCIONES ====
    case 'verListaTransaccion':
        include("Transacciones/ListaTransaccion.php");
        break;

    case 'verAgregarTransaccion':
        include("Transacciones/AgregarTransaccion.php");
        break;

    case 'verFormRegistrarTransaccion':
        include("Transacciones/FormRegistrarTransaccion.php");
        break;

    case 'verFormModificarTransaccion':
        include("Transacciones/FormModificarTransaccion.php");
        break;

    case 'verModificarTransaccion':
        include("Transacciones/ModificarTransaccion.php");
        break;

    case 'verEliminarTransaccion':
        include("Transacciones/EliminarTransaccion.php");
        break;

    // ==== RESEÑAS ====
    case 'verListaResena':
        include("Resenas/ListaResena.php");
        break;

    case 'verAgregarResena':
        include("Resenas/AgregarResena.php");
        break;

    case 'verFormRegistrarResena':
        include("Resenas/FormRegistrarResena.php");
        break;

    case 'verFormModificarResena':
        include("Resenas/FormModificarResena.php");
        break;

    case 'verModificarResena':
        include("Resenas/ModificarResena.php");
        break;

    case 'verEliminarResena':
        include("Resenas/EliminarResena.php");
        break;

    // ==== HOME ====
    default:
        include("Home.php");
        break;
}

include("PiePagina.php");
?>