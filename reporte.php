<?php
	require "conexion.php";

	$stmt = $pdo->query("SELECT * FROM registro_formulario");
	$registros = $stmt->fetchAll();

	
?>

<html>
	<head>
		<title>Inicio</title>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
		<link rel="stylesheet" href="css/bootstrap.min.css" >
		<link rel="stylesheet" href="css/bootstrap-theme.min.css" >
		<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>		
		<script src="js/bootstrap.min.js" ></script>
	</head>
	
	<body>
				
		<div class="container-fluid" style="margin-top:10px;">
			<nav class="navbar navbar-default mnu" ><!-- creamos barra de navegacion con tres opciones -->
				
				<div class="navbar-header" >
					<button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#mynavbar" aria-expanded="false" aria-controls="navbar">
						<span class="sr-only">Men&uacute;</span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
						<span class="icon-bar"></span>
					</button>
				</div>
				
				<div id="mynavbar" class="navbar-collapse collapse">
					<ul class="nav navbar-nav">
						<li class="active"><a href="index.php" style="background:#F39C12;color:white;font-weight: 400;">REGISTRAR FALLA</a></li>			
					</ul>
					<hr>
					<hr>	
					<div class="row">
						<h3 style="text-aling:center;">REPORTE DE FALLAS DE BA&Ntilde;OS ESCOLARES</h3>
						<table class="table table-bordered">
							<thead>								
								<tr>
									<th>ID</th>
									<th>FECHA DE REGISTRO</th>
									<th>TIPO DE BA&Ntilde;O</th>
									<th>TIPO DE FALLAS</th>
									<th>DESCRIPCION</th>
									<th>ESTATUS</th>
									<th></th>
									<th></th>
								</tr>
							</thead>
							<tbody>
								<?php
									foreach($registros as $fila){							
								?>
								<tr>
									<td><?php echo $fila['id'];?></td>
									<td><?php echo $fila['fecha'];?></td>
									<td><?php echo $fila['tipo_bano'];?></td>
									<td><?php echo $fila['tipo_falla'];?></td>
									<td><?php echo $fila['descripcion'];?></td>	
									<td><?php echo $fila['estatus'];?></td>
									<td><a href="seguimiento.php?id=<?php echo $fila['id'];?>">SEGUIMIENTO</a></td>		
									<td><a href="eliminar.php?id=<?php echo $fila['id'];?>">ELIMINAR</a></td>									
								</tr>
								<?php
									}
								?>
							</tbody>
					    </table>
					</div>
					
				</div>
				
			</nav>	
		</div>
			
			
			
		
		
		
		
		
	</body>
	
	
	
</html>