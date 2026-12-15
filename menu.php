<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="descripcion" content="pagina web para mostrar llegar a tu comodidad">
	<meta name="author" content="nombre APaterno">
	<meta name="keyword" content="Cafeteria, CETis 58, productos del CETis">
	  
	<link rel="icon" href="favicon.ico" type="image/x-icon"/>
	<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">

	<title>Servalia a tu casa</title>
	  
	<link rel="stylesheet" type="text/css" href="Estilos/formulario.css"/>
	<link rel="stylesheet" type="text/css" href="Estilos/login.css"/>
	<link rel="stylesheet" type="text/css" href="Estilos/menu.css"/>
	<link rel="stylesheet" type="text/css" href="Estilos/tabla.css"/>

	<style>
		body {
			background-color: #1a0d03;
			background-image: url("FondoS.jpg");
			background-size: cover;
			background-position: center;
			background-repeat: no-repeat;
			background-attachment: fixed;
			color: #fef3c7;
			margin: 0;
			padding: 16px;
		}

		h1, h2 {
			color: #fde68a;
			text-shadow: 0 2px 6px rgba(15, 7, 1, 0.85);
		}

		a,
		a:link,
		a:visited,
		a:active {
			color: #fbbf24;
			text-decoration: underline;
		}

		a:hover {
			color: #fffbeb;
		}

		.navbar-servalia {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			justify-content: space-between;
			gap: 10px;
			background-color: rgba(34, 18, 6, 0.94);
			border: 1px solid #b47b2b;
			border-radius: 6px;
			padding: 10px 14px;
			margin-bottom: 14px;
			color: #fef3c7;
		}

		.navbar-grupo-tabla {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 8px;
		}

		.navbar-servalia select,
		.navbar-servalia input[type="text"],
		.navbar-servalia button {
			background-color: #2f1909;
			color: #fef3c7;
			border: 1px solid #c98a2e;
			border-radius: 4px;
			padding: 6px 10px;
			font-family: inherit;
		}

		.navbar-servalia input[type="text"]::placeholder {
			color: #d6b88c;
		}

		.navbar-servalia select:disabled,
		.navbar-servalia input[type="text"]:disabled {
			opacity: 0.55;
			cursor: not-allowed;
		}

		.navbar-servalia button {
			background-color: #b47b2b;
			color: #1a0d03;
			font-weight: bold;
			cursor: pointer;
		}

		.navbar-servalia button:hover {
			background-color: #d99b38;
		}

		.navbar-servalia .form-busqueda {
			display: flex;
			flex-wrap: wrap;
			align-items: center;
			gap: 8px;
			margin: 0;
			padding: 0;
			background: transparent;
			border: none;
		}

		#resultadosBusqueda {
			background-color: rgba(34, 18, 6, 0.94);
			border: 1px solid #b47b2b;
			border-radius: 6px;
			padding: 12px;
			margin-bottom: 18px;
			color: #fef3c7;
		}

		#resultadosBusqueda:empty {
			display: none;
		}

		table td a,
		table td a:link,
		table td a:visited,
		table td a:active {
			color: #fbbf24;
		}

		table td a:hover,
		tr:hover td a {
			color: #fffbeb;
		}

		#carruselImagenes {
			text-align: center;
			margin: 30px auto;
			max-width: 520px;
			background-color: rgba(34, 18, 6, 0.94);
			border: 1px solid #b47b2b;
			border-radius: 6px;
			padding: 12px;
			color: #fef3c7;
		}

		#carruselImagenes img {
			background-color: #ffffff;
			padding: 6px;
			border-radius: 4px;
		}
	</style>
</head>
<body>

<h1>Servalia</h1>
<div id="logo">
	<!--<img src="imagenes/Saludo.gif" alt="Saludo a la pagina" width="300">-->	
</div>
<h2></h2>
<h2><q>Quien soy yo?</q></h2>

<div id="menu">
	<nav class="navbar-servalia" aria-label="Navegacion y busqueda">
		<!-- Cuadricula unica para elegir tabla y abrir su lista o registro -->
		<div class="navbar-grupo-tabla">
			<select id="menuSeccionTabla">
				<option value="">-- Tablas (Lista / Registrar) --</option>
				<option value="http://localhost/Servalia/?accion=verListaClientes">Clientes - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarCliente">Clientes - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaEmpleados">Empleados - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarEmpleado">Empleados - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaCategorias">Categorias - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarCategoria">Categorias - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaProductos">Productos - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarProducto">Productos - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaProveedores">Proveedores - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarProveedor">Proveedores - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaAlumnos">Alumnos - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarAlumno">Alumnos - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaUsuario">Usuarios - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarUsuario">Usuarios - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaEncuentro">Encuentros - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarEncuentro">Encuentros - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaTransaccion">Transacciones - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarTransaccion">Transacciones - Registrar</option>
				<option value="http://localhost/Servalia/?accion=verListaResena">Reseñas - Lista</option>
				<option value="http://localhost/Servalia/?accion=verFormRegistrarResena">Reseñas - Registrar</option>
			</select>
			<button type="button" id="btnIrTabla">Ir</button>
		</div>

		<!-- Buscador en cascada y tiempo real dentro del navbar -->
		<form action="http://localhost/Servalia/Index.php" method="GET" class="form-busqueda" onsubmit="return false;">
			<input type="hidden" name="accion" value="buscar">
			
			<select name="tabla" id="tabla" required>
				<option value="">-- Elegir tabla --</option>
				<option value="alumnos">Alumnos</option>
				<option value="categorias">Categorías</option>
				<option value="clientes">Clientes</option>
				<option value="empleados">Empleados</option>
				<option value="encuentros">Encuentros</option>
				<option value="productos">Productos</option>
				<option value="proveedor">Proveedores</option>
				<option value="resenas">Reseñas</option>
				<option value="transacciones">Transacciones</option>
				<option value="usuarios">Usuarios</option>
			</select>

			<select name="campo" id="campo" disabled required>
				<option value="">-- Elegir campo --</option>
			</select>
			
			<input type="text" name="termino" id="termino" placeholder="Valor a buscar..." disabled autocomplete="off" required>
		</form>
	</nav>

	<div id="resultadosBusqueda"></div>
</div>

<script>
var menuSeccionTabla = document.getElementById("menuSeccionTabla");
var btnIrTabla = document.getElementById("btnIrTabla");

if (menuSeccionTabla) {
	menuSeccionTabla.onchange = function() {
		if (menuSeccionTabla.value != "") {
			window.location.href = menuSeccionTabla.value;
		}
	};
}

if (btnIrTabla && menuSeccionTabla) {
	btnIrTabla.onclick = function() {
		if (menuSeccionTabla.value != "") {
			window.location.href = menuSeccionTabla.value;
		}
	};
}

var camposPorTabla = {
	alumnos: ["idAlumno", "APaterno", "AMaterno", "Nombre", "estatura", "edad", "grupo"],
	categorias: ["IDCategoria", "NombreCategoria", "Descripcion", "Etiqueta"],
	clientes: ["num_cliente", "nombres", "apellidos", "telefono", "correo"],
	empleados: ["Id_empleado", "apellidos", "nombres", "edad", "correo"],
	encuentros: ["ID_Encuentro", "ID_Transaccion", "Producto_Recibido", "Producto_Ofrecido", "FechaHora_Encuentro"],
	productos: ["IDProducto", "Imagen", "Nombre_Producto", "Precio", "Stock"],
	proveedor: ["num_proveedor", "nombre", "direccion", "telefono", "correo"],
	resenas: ["ID_Resena", "ID_Solicitud", "ID_Usuario", "Receptor", "Calificacion"],
	transacciones: ["ID_Transaccion", "ID_Solicitud", "ID_MetodoPago", "MandoTotal", "Estatus_Transaccion"],
	usuarios: ["ID_Usuario", "Nombre_Completo", "Correo_Electronico", "Num_Celular", "Fecha_Nacimiento"]
};

var selectTabla = document.getElementById("tabla");
var selectCampo = document.getElementById("campo");
var inputTermino = document.getElementById("termino");
var divResultados = document.getElementById("resultadosBusqueda");
var temporizador = null;

function deshabilitarElemento(el) {
	el.disabled = true;
	el.setAttribute("disabled", "disabled");
}

function habilitarElemento(el) {
	el.disabled = false;
	el.removeAttribute("disabled");
}

selectTabla.addEventListener("change", function() {
	var tabla = selectTabla.value;

	selectCampo.innerHTML = '<option value="">-- Elegir campo --</option>';
	deshabilitarElemento(selectCampo);
	inputTermino.value = "";
	deshabilitarElemento(inputTermino);
	divResultados.innerHTML = "";

	if (tabla == "" || !camposPorTabla[tabla]) {
		return;
	}

	var listaCampos = camposPorTabla[tabla];
	for (var i = 0; i < listaCampos.length; i++) {
		var opcion = document.createElement("option");
		opcion.value = listaCampos[i];
		opcion.text = listaCampos[i];
		selectCampo.appendChild(opcion);
	}

	habilitarElemento(selectCampo);
});

selectCampo.addEventListener("change", function() {
	inputTermino.value = "";
	divResultados.innerHTML = "";

	if (selectCampo.value != "") {
		habilitarElemento(inputTermino);
		inputTermino.focus();
	} else {
		deshabilitarElemento(inputTermino);
	}
});

inputTermino.addEventListener("input", function() {
	clearTimeout(temporizador);

	var tabla = selectTabla.value;
	var campo = selectCampo.value;
	var termino = inputTermino.value.trim();

	if (tabla == "" || campo == "" || termino == "") {
		divResultados.innerHTML = "";
		return;
	}

	temporizador = setTimeout(function() {
		var url = "buscar_ajax.php?modo=buscar"
			+ "&tabla=" + encodeURIComponent(tabla)
			+ "&campo=" + encodeURIComponent(campo)
			+ "&termino=" + encodeURIComponent(termino);

		var xhr = new XMLHttpRequest();
		xhr.open("GET", url, true);
		xhr.onreadystatechange = function() {
			if (xhr.readyState == 4 && xhr.status == 200) {
				var respuesta = JSON.parse(xhr.responseText);
				var filas = respuesta.filas || [];
				var columnas = respuesta.columnas || [];

				if (filas.length == 0) {
					divResultados.innerHTML = "<p>Sin resultados</p>";
					return;
				}

				var html = "<table border='1'><tr>";
				for (var c = 0; c < columnas.length; c++) {
					html += "<th>" + columnas[c] + "</th>";
				}
				html += "</tr>";

				for (var f = 0; f < filas.length; f++) {
					html += "<tr>";
					for (var k = 0; k < columnas.length; k++) {
						var col = columnas[k];
						var valor = filas[f][col] != null ? filas[f][col] : "";
						html += "<td>" + valor + "</td>";
					}
					html += "</tr>";
				}
				html += "</table>";

				divResultados.innerHTML = html;
			}
		};
		xhr.send();
	}, 200);
});
</script>

<?php
$carpetaImagenes = __DIR__ . "/imagenes";
$imagenesCarrusel = array();

if (is_dir($carpetaImagenes)) {
	$archivos = scandir($carpetaImagenes);
	if ($archivos !== false) {
		for ($i = 0; $i < count($archivos); $i++) {
			$archivo = $archivos[$i];
			$rutaCompleta = $carpetaImagenes . "/" . $archivo;
			if (is_file($rutaCompleta)) {
				$ext = strtolower(pathinfo($archivo, PATHINFO_EXTENSION));
				if ($ext == "jpg" || $ext == "jpeg" || $ext == "png" || $ext == "gif" || $ext == "webp") {
					$imagenesCarrusel[] = "imagenes/" . $archivo;
				}
			}
		}
	}
}
?>

<div id="carruselImagenes">
	<?php if (count($imagenesCarrusel) > 0) { ?>
		<img id="imagenCarrusel" src="<?php echo htmlspecialchars($imagenesCarrusel[0]); ?>" alt="Carrusel de imagenes" width="400">
		<br><br>
		<button type="button" id="btnAnterior">Anterior</button>
		<span id="contadorCarrusel">1 / <?php echo count($imagenesCarrusel); ?></span>
		<button type="button" id="btnSiguiente">Siguiente</button>
	<?php } else { ?>
		<p>No hay imagenes en la carpeta imagenes/</p>
	<?php } ?>
</div>

<script>
var listaImagenesCarrusel = <?php echo json_encode($imagenesCarrusel); ?>;
var indiceCarrusel = 0;
var imgCarrusel = document.getElementById("imagenCarrusel");
var contadorCarrusel = document.getElementById("contadorCarrusel");
var btnAnterior = document.getElementById("btnAnterior");
var btnSiguiente = document.getElementById("btnSiguiente");

function mostrarImagenCarrusel(nuevoIndice) {
	if (!imgCarrusel || listaImagenesCarrusel.length == 0) {
		return;
	}

	if (nuevoIndice < 0) {
		indiceCarrusel = listaImagenesCarrusel.length - 1;
	} else if (nuevoIndice >= listaImagenesCarrusel.length) {
		indiceCarrusel = 0;
	} else {
		indiceCarrusel = nuevoIndice;
	}

	imgCarrusel.src = listaImagenesCarrusel[indiceCarrusel];
	if (contadorCarrusel) {
		contadorCarrusel.textContent = (indiceCarrusel + 1) + " / " + listaImagenesCarrusel.length;
	}
}

if (btnAnterior) {
	btnAnterior.onclick = function() {
		mostrarImagenCarrusel(indiceCarrusel - 1);
	};
}

if (btnSiguiente) {
	btnSiguiente.onclick = function() {
		mostrarImagenCarrusel(indiceCarrusel + 1);
	};
}
</script>
</body>
</html>