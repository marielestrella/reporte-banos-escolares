<?php
require_once 'conexion.php'; //llamamos la conexion
if(!isset($_GET['id']) || empty($_GET['id'])){
	die("ID no especificado");
}

$id = trim($_GET['id']); //recibimos el id del registro

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $estatus = trim($_POST['estatus']);

    if($estatus === ''){
        exit('Seleccione el estatus de la falla');
    }

    $sql = 'UPDATE registro_formulario SET estatus= :estatus WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $actualizado = $stmt->execute([
        'estatus' => $estatus,
        'id' => $id,
    ]);
	if($actualizado){
		echo 'Registro Actualizado <a href="reporte.php">Regresar</a>';
	}else{
		echo 'Error al actualizar el registro';
	}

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
								<div class="panel-title"> SEGUIMIENTO DE REPORTE DE BA&Ntilde;OS ESCOLARES<br><a href="reporte.php">Ver Reporte</a></div>
							</div>
							
							<form class="form-horizontal" method="post" action="<?php $_SERVER['PHP_SELF'] ?>" autocomplete="off" >
								<br>
								<div class="form-group">
                                    <div class="col-md-12">
									<label>SELECCIONE EL ESTATUS</label>
                                    </div>
									<div class="col-md-12">
										<select class="form-control" id="estatus" name="estatus" required>
											<option value=""></option>
                                            <option value="EN PROCESO">EN PROCESO</option>	
                                            <option value="ATENDIDO">ATENDIDO</option>				
										</select>
									</div>
								</div>
								
								<hr>
								<div class="form-group">                                      
									<div class="col-md-12" style="text-align:center;">
										<button id="btn-signup" type="submit" name="actualizar" class="btn btn-warning" >Actualizar</button>
										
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
