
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

        // Validation séparée pour la longitude
        if ($longitude < 0 || $longitude > 200) {
            echo "<script>alert('Erreur : La longitude doit être comprise entre 0 et 200.'); window.location.href='?page=add';</script>";
            exit();
        }

        // Validation séparée pour la latitude
        if ($latitude < 0 || $latitude > 100) {
            echo "<script>alert('Erreur : La latitude doit être comprise entre 0 et 100.'); window.location.href='?page=add';</script>";
            exit();
        }

        $this->model->addPoint($longitude, $latitude, $surface, $zone_id);
        header('Location: index.php');

    }



    function removePoint(){
         $id = $_GET['id'];
         $this->model->deletePoint($id); //model
         header('Location: index.php');
        }

    function editPoint(){
        $id = $_GET['id'];
        $point = $this->model->getById($id); //model
        require_once './views/edit.php'; //view
        
        }

        function updatePoint(){
            $id = $_POST['id'];
            $longitude = $_POST['Longitude'];
            $latitude = $_POST['Latitude'];
            $surface = $_POST['Surface'];
            $zone_id = $_POST['zone'];


            $this->model->updatePoint($longitude, $latitude, $surface, $id, $zone_id);
            header('Location: index.php');



      }

    }

?>