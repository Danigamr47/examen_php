<!DOCTYPE html>
<html>
<head>
    <title>Modifier un Point</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2>Modifier un Point</h2>
        <form action="?page=update" method="POST">
            <input type="hidden" name="id" value="<?= $point['id'] ?>">

            <div class="mb-3">
                <label for="longitude" class="form-label">Longitude</label>
                <input type="number" step="any" min="0" max="200" class="form-control" id="longitude" name="Longitude" value="<?= $point['longitude'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="latitude" class="form-label">Latitude</label>
                <input type="number" step="any" min="0" max="100" class="form-control" id="latitude" name="Latitude" value="<?= $point['latitude'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="surface" class="form-label">Surface</label>
                <input type="number" step="any" class="form-control" id="surface" name="Surface" value="<?= $point['surface'] ?>" required>
            </div>

            <div class="mb-3">
                <label for="zone" class="form-label">Zone</label>

                <select class="form-select" id="zone" name="zone" required>

                    <option value="">Sélectionnez une zone</option>
                    
                    <?php
                    global $connexion;
                    $sql = "SELECT id, nom_zone FROM zones";
                    $result = pg_query($connexion, $sql);
                    while ($row = pg_fetch_assoc($result)) {
                        $selected = ($row['id'] == $point['zone_id']) ? 'selected' : '';
                        echo "<option value='" . $row['id'] . "' " . $selected . ">" . $row['nom_zone'] . "</option>";
                    }
                    ?>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Mettre à jour</button>
            <a href="index.php" class="btn btn-secondary">Annuler</a>
        </form>
    </div>
</body>
</html>