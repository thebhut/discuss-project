<select class="form-control" id="catogroy" name="catogroy">
    <option>Select a Catogroy</option>
    <?php
        include('./common/db.php');
        $query = "select * from `catogroy`";
        $results = $conn -> query($query);
        foreach($results as $result){
            $name = ucfirst($result['name']);
            $id = $result['id'];
            echo "<option value='$id'>$name</option>";
        }
        ?>
</select>