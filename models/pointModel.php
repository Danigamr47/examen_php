<?php

class PointModel{

    function __construct(){
        
    }

 function addPoint($longitude,$latitude,$surface,$zone_id){
        global $connexion;
        $sql = "INSERT INTO points(longitude,latitude,surface,zone_id) values($longitude,$latitude,$surface,$zone_id)" ;
        pg_query($connexion, $sql);
    }
    function updatePoint($longitude,$latitude,$surface,$id,$zone_id){
        global $connexion ;
        $sql = "UPDATE points SET longitude = $longitude, latitude = $latitude,
        surface = $surface, zone_id = $zone_id where id = $id";
        pg_query($connexion, $sql);
    
    }

    function getById($id){
        global $connexion ;
        $sql = "SELECT * FROM points  where id = $id" ;
        $result = pg_query($connexion, $sql);
        return  pg_fetch_row($result);
    }

    

    function deletePoint($id){
        $sql = "DELETE FROM points WHERE id = $id" ;
        global $connexion ;
        $result = pg_query($connexion, $sql);
    }

    function getAllPoint(){
        //$sql = "SELECT * FROM points " ;
        $sql = "SELECT points.*, zones.nom_zone AS zone_nom 
                FROM points 
                INNER JOIN zones ON points.zone_id = zones.id" ;
        global $connexion ;
        $result = pg_query($connexion, $sql);
        return $result;

   

    }



   }
    




?>