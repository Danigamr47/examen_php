
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">


<!DOCTYPE html>
<html>
    <head>
        <title> Gestion points </title>
    </head>
    <a class="btn btn-primary" href="?page=add">Ajouter</a> 

<table class="table table-dark table-striped-columns" >
    <tr>
        <td>id</td>
        <td>longitude</td>
        <td>latitude</td>
        <td>Surface</td>
        <td>Zone</td>
        <td>Option</td>
    </tr>


         <?php
          foreach (pg_fetch_all($result,PGSQL_ASSOC) as $row) { ?>
              <tr>
        <td> <?=  $row['id'] ?> </td>
        <td> <?=  $row['longitude'] ?> </td>
        <td> <?=  $row['latitude'] ?> </td>
        <td> <?=  $row['surface'] ?> </td> 
        <td> <?=  isset($row['zone_nom']) ? $row['zone_nom'] : 'Non assignée' ?> </td> 
        <td>
            <a class="btn btn-success" href="?page=edit&id=<?=  $row['id'] ?>">Modifier</a>

            <a  class="btn btn-danger" href= "?page=delete&id=<?=  $row['id'] ?>" >Supprimer </a>
        </td>

              </tr>


          <?php } 
          
          ?>


</table>
