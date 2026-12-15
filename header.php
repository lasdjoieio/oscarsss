<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8">
		<meta name="description" content="Encabezado de Servalia!">
		<meta name="keywords" content="programacion, programación, 4DL Aplicaciones web">
		<meta name="author" content="<?=AUTOR?>">
		<link rel="shortcut icon" href="favicon.ico" type="image/x-icon">
		<link rel="icon" href="favicon.ico" type="image/x-icon">
		
		<link rel="stylesheet" type="text/css" href="http://localhost/servalia/Estilos/miEstilo.css" /> 
		<link rel="stylesheet" type="text/css" href="http://localhost/servalia/Estilos/tabla.css" />
		<link rel="stylesheet" type="text/css" href="http://localhost/servalia/Estilos/menu.css" />
		<link rel="stylesheet" type="text/css" href="http://localhost/servalia/Estilos/formulario.css" />
		<!-- Aquí se agregó un archivo externo para el diseño de formulario -->
		
		<title> <?=SITENAME?> | <?=AUTOR?> </title>
	</head>
	<body>
		<div id="header"> <!-- el div es un contenedor o cajón -->
			<div id="logo">
				<img src="http://localhost/servalia/imagenes/Mascota.jpg" />
			</div>
			<div id="datosAlumnos">
				<?php 
					if(isset($_SESSION['user_session'])) //Aquí se consulta el nombre del usuario(alumno) que inició sesión
					{
						echo '<b>--- '.$_SESSION['user_session']['Nombre'].' ---</b>';
					}
					//print_r($_SESSION['user_session']);
				?>
				<b id="fechaActual"></b>
			</div>
			<h1>Librer&iacute;a Mary's</h1>
			<div id="menu">
				<ul>	
				<?php $puesto = $_SESSION['user_session']['Puesto'] ?? '';?>
				<?php if($puesto == 'CAPTURISTA' || $puesto =='SUPERVISOR' || $puesto =='SUPERADMIN') 
						{	?>	
						<li>Alumnos
							<ul>
								<li><a href="http://localhost/servalia/?accion=listAlumnos">Lista Alumnos</a></li>
								<li><a href="http://localhost/servalia/?accion=addAlumno">Registrar Alumno</a></li>
							</ul>			
						</li>
				<?php 	} 	?>
				<?php if($puesto == 'CAPTURISTA') 
						{	?>
						<li>Libros
							<ul>
								<li><a href="http://localhost/servalia/?accion=listLibros">Lista Libros</a></li>
							</ul>			
						</li>
				<?php 	} 	?>	
				<?php if($puesto =='SUPERVISOR' || $puesto =='SUPERADMIN') 
						{	?>		
						<li>Libros
							<ul>
								<li><a href="http://localhost/servalia/?accion=listLibros">Lista Libros</a></li>
								<li><a href="http://localhost/servalia/?accion=addLibro">Registrar Libros</a></li>
							</ul>			
						</li>
				<?php 	} 	?>	
				<?php if($puesto == 'CAPTURISTA' || $puesto =='SUPERVISOR' || $puesto =='SUPERADMIN') 
						{	?>		
						<li>Pr&eacute;stamos
							<ul>
								<li><a href="http://localhost/servalia/?accion=listPrestamos">Lista Pr&eacute;stamos</a></li>
								<li><a href="http://localhost/servalia/?accion=addPrestamos">Registrar Pr&eacute;stamo </a></li>
							</ul>			
						</li>
				<?php 	} 	?>
				<?php if($puesto == 'CAPTURISTA' || $puesto =='SUPERVISOR' || $puesto == 'GERENTE' || $puesto =='SUPERADMIN') 
						{	?>	
						<li>Ventas
							<ul>
								<li><a href="http://localhost/servalia/?accion=listVentas">Lista Ventas</a></li>
								<li><a href="http://localhost/servalia/?accion=addVentas">Registrar Ventas </a></li>
							</ul>			
						</li>
				<?php 	} 	?>
				<?php if($puesto =='DUENO' || $puesto == 'GERENTE' || $puesto =='SUPERADMIN') 
						{	?>
						<li><a href="http://localhost/servalia/?accion=reportes">Reportes</a></li>
				<?php 	} 	?>
				<?php if($puesto =='SUPERVISOR' || $puesto =='SUPERADMIN') 
						{	?>
						<li><a href="http://localhost/servalia/?accion=reportesSupervisor">ReportesSupervisor</a></li>
				<?php 	} 	?>
				<?php if($puesto == 'GERENTE' || $puesto =='SUPERADMIN') 
						{	?>
						<li>Usuarios
							<ul>
								<li><a href="http://localhost/servalia/?accion=listUsuarios">Lista Usuarios</a></li>
								<li><a href="http://localhost/servalia/?accion=addUsuario">Registrar Usuario</a></li>
							</ul>			
						</li>
				<?php 	} 	?>	
				
					<?php 	if(isset($_SESSION['user_session'])){?>
							
							<li><a href="Login/logout.php" >Cerrar Sesi&oacute;n</a></li>
						
					<?php }?>
						
				</ul>

				<!-- Barra de búsqueda por tabla -->
				<form action="http://localhost/servalia/Index.php" method="GET" class="form-busqueda">
					<input type="hidden" name="accion" value="buscar">
					
					<select name="tabla" required>
						<option value="">-- Elegir tabla --</option>
						<option value="alumnos" <?= (($_GET['tabla'] ?? '') === 'alumnos') ? 'selected' : '' ?>>Alumnos</option>
						<option value="categorias" <?= (($_GET['tabla'] ?? '') === 'categorias') ? 'selected' : '' ?>>Categor&iacute;as</option>
						<option value="clientes" <?= (($_GET['tabla'] ?? '') === 'clientes') ? 'selected' : '' ?>>Clientes</option>
						<option value="empleados" <?= (($_GET['tabla'] ?? '') === 'empleados') ? 'selected' : '' ?>>Empleados</option>
						<option value="productos" <?= (($_GET['tabla'] ?? '') === 'productos') ? 'selected' : '' ?>>Productos</option>
						<option value="proveedor" <?= (($_GET['tabla'] ?? '') === 'proveedor') ? 'selected' : '' ?>>Proveedores</option>
					</select>
					
					<input type="text" name="termino" placeholder="Valor a buscar..." value="<?= htmlspecialchars($_GET['termino'] ?? '') ?>" required>
					
					<button type="submit">Buscar</button>
				</form>
			</div>
		</div>
		<div id="contenedor">