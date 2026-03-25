
<?php

  class PointController{

    private $model ;

    function __construct($model){
        $this->model = $model;
    }

    function listPoint(){
       $result = $this->model->getAllPoint(); //model
       require_once './views/list.php'; //view
    }

    function formulairePoint(){
        require_once './views/add.php'; //view
    }

    function savePoint(){

        $longitude = $_POST['Longitude'];
        $latitude = $_POST['Latitude'];
        $surface = $_POST['Surface'];
        $zone_id = $_POST['zone'];

        $this->model->addPoint($longitude, $latitude, $surface, $zone_id); //model
        header('location:index.php');//view
    
    }

    function removePoint(){
         $id = $_GET['id'];
         $this->model->deletePoint($id); //model
         header('location:index.php'); //view
    }

    }

?>