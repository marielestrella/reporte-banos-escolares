<?php
require_once 'conexion.php'; //llamamos la conexion
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $tipo_bano = trim($_POST['tipo_bano']);
    $tipo_falla = trim($_POST['tipo_falla']);
    $descripcion = trim($_POST['descripcion']);

    if($tipo_bano === '' || $tipo_falla ==='' || $descripcion === ''){
        exit('Completa los datos solicitados');
    }

    $sql = 'INSERT INTO registro_formulario (tipo_bano,tipo_falla,descripcion) VALUES (:tipo_bano, :tipo_falla, :descripcion)';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'tipo_bano' => $tipo_bano,
        'tipo_falla' => $tipo_falla,
        'descripcion' => $descripcion,
    ]);

    echo 'Registro Guardado correctamente con No.'. $pdo->lastInsertId();
}
?>
<html>
	<head>
	<meta charset="utf-8" />
	<title>FORMULARIO</title>
	<meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1">
	<link rel="stylesheet" href="css/bootstrap.min.css" >
	<link rel="stylesheet" href="css/bootstrap-theme.min.css" >
	<script src="js/bootstrap.min.js" ></script>
	<script type="text/javascript" src="js/jquery-3.2.1.min.js"></script>
	
	</head>
	
	<style>
		body {
		
		background:lightgrey;
		}
	</style>
	
	<body>
		<div class="container-fluid">
			<div class="col-md-12">				
					<center><img src="logo.png" alt="Logo" style="width:300px;"></center> 				
			</div>
			
			<div class="container">				
				
				<div class="col-md-12">
					<div >
						<div class="panel panel-primary" style="padding:5px;">
							
							<div class="panel-heading">
								<div class="panel-title"> FORMULARIO DE REPORTE DE BA&Ntilde;OS ESCOLARES<br><a href="reporte.php">Ver Reporte</a></div>
							</div>
							
							<form class="form-horizontal" method="post" action="<?php $_SERVER['PHP_SELF'] ?>" autocomplete="off" >
								<br>
								<div class="form-group">
                                    <div class="col-md-12">
									<label>TIPO DE BA&Ntilde;O</label>
                                    </div>
									<div class="col-md-12">
										<select class="form-control" id="tipo_bano" name="tipo_bano" required>
											<option value=""></option>
                                            <option value="INODORO CONVENCIONAL">INODORO CONVENCIONAL</option>	
                                            <option value="MINGITORIO">MINGITORIO</option>				
										</select>
									</div>
								</div>
                                <div class="form-group">
                                    <div class="col-md-12">
									<label>TIPO DE FALLA</label>
                                    </div>
									<div class="col-md-12">
										<select class="form-control" id="tipo_falla" name="tipo_falla" required>
											<option value=""></option>
                                            <option value="FALLAS HIDRAULICAS Y DE DRENAJE">FALLAS HIDRAULICAS Y DE DRENAJE</option>	
                                            <option value="DETERIORO DE INFRAESTRUCTURA">DETERIORO DE INFRAESTRUCTURA</option>
                                            <option value="DEFICIENCIAS DE HIGIENE E INSUMOS">DEFICIENCIAS DE HIGIENE E INSUMOS</option>				
										</select>
									</div>
								</div>
								<div class="form-group">
                                    <div class="col-md-12">
									<label>DESCRIPCI&Oacute;N:</label>
                                    </div>
									<div class="col-md-12">
										<textarea class="form-control" id="descripcion" name="descripcion"></textarea>
									</div>
								</div>
								
								<hr>
								<div class="form-group">                                      
									<div class="col-md-12" style="text-align:center;">
										<button id="btn-signup" type="submit" name="guardar" class="btn btn-warning" >Guardar</button>
										
									</div>
								</div>
								
							</form>
							
						</div>
					</div>
				</div>		
			</div>
			
		</div>
		
	</body>
</html>