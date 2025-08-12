<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
    <div class="row">
        <h1 class="heading">Question</h1>
            <div class='col-8'>
            <form action="./server/requests.php" method="post">
        <?php
        include('./common/db.php');
        $question = "select * from `question` where id=$qid";
            $results = $conn -> query($question);
            $row = $results -> fetch_assoc();
            $cid = $row['catogroy_id'];
            // print_r($row);
            echo "<h5 class= 'margin-bottom-15 question-title'> Quation : ".$row['question']."</h5>
            <p class='margin-bottom-15'> Description : ".$row['description']."</p>";
            include('./client/answers.php');
            ?>
        
        <form action="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post">
        <input type="hidden" name="question_id" value="<?php echo $qid; ?>">
        <textarea name="answer" id="answer" placeholder="Write Your Answer" class="form-control margin-bottom-15"></textarea>
        <button class="btn btn-primary margin-bottom-15">Submit Answer</button>
        </form>
    </div>
    <div class="col-4">
        <?php
            $catogroyResult = "select name from catogroy where id=$cid";
            $catogroyResult = $conn -> query($catogroyResult);
            $catogroyRow = $catogroyResult -> fetch_assoc();
            echo "<h3>".ucfirst($catogroyRow['name'])."</h3>";
            $query = "select * from `question` where catogroy_id=$cid and id!=$qid";
            $rquations = $conn -> query($query);
                foreach($rquations as $rquation){
                    $id = $rquation['id'];
                    $question = $rquation['question'];
                    echo "<div class='question-list '>
                    <h4><a href='?q-id=$id'>$question</a></h4></div>";
                }
        ?>
    </div>
</div>
</div>
</body>
</html>