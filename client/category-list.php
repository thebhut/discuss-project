<div class="container">
        <form action="./server/requests.php" method="post">
        <h1 class="heading">Catogroy</h1>
    <?php
    include('./common/db.php');
    include('client/commonFiles.php');
        $query = "select * from `catogroy`";
        $results = $conn -> query($query);
            foreach($results as $result){
                $name = ucfirst($result['name']);
                $cid = $result['id'];
                echo "<div class='question-list '>
                <h4><a href='?c-id=$cid'>$name</a></h4></div>";
            }
    ?>
</div>