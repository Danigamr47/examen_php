

<form action="?page=save" method="POST">
    <label>Longitude</label>
    <input type="number" step="any" min="0" max="200" name="Longitude" required>

    <label>Latitude</label>
    <input type="number" step="any" min="0" max="100" name="Latitude" required>

    <label>Surface</label>
    <input type="number" step="any" name="Surface" required>

    <label>Zone</label>
    <select name="zone">
        <option value="">Sélectionnez une zone</option>
        <?php
       
        global $connexion;
        $sql = "SELECT * FROM zones";
        $result = pg_query($connexion, $sql);
        while ($row = pg_fetch_assoc($result)) {
            echo "<option value='" . $row['id'] . "'>" . $row['nom_zone'] . "</option>";
        }
        ?>
    </select>



    <button type="submit" name = "submit">Ajouter</button>

</form>