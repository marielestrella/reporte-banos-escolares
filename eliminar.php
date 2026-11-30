<?php
require_once 'conexion.php'; //llamamos la conexion
if(!isset($_GET['id']) || empty($_GET['id'])){
	die("ID no especificado");
}
    $id = trim($_GET['id']);
    $sql = 'DELETE FROM registro_formulario WHERE id = :id ';
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        'id' => $id,
    ]);
    if($stmt->rowCount()>0){
        echo 'Registro eliminado corrrectamente <a href="reporte.php">Regresar</a>';
    }else{
        echo 'No se encontro ningun registro';
    }

?>