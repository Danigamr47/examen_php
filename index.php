<?php

require_once "./models/db_connect.php";
require_once "./controllers/pointController.php";
require_once "./models/pointModel.php";

$model = new PointModel();
$controller = new PointController($model);


if (isset($_GET['page'])) {
    
    $page = $_GET['page'];
    
    if ($page == 'add') {
        $controller->formulairePoint();
    } 

    if ($page == 'save') {
        $controller->savePoint();
    } 
    
    if ($page == 'delete') {
        $controller->removePoint();
    } 
    if ($page == 'list') {
        $controller->listPoint();
    }
    if ($page == 'edit') {
        $controller->editPoint();
    }
    if ($page == 'update') {
        $controller->updatePoint();
    }
} else {
    $controller->listPoint(); 
}
?>