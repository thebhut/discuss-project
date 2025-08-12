<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questions</title>
    <link rel="stylesheet" href="css/style.css" type="text/css">
</head>
<body>
    <div class="container">
    <div class="row">
    <div class="col-8">
        <h1 class="heading">Questions</h1>
    <?php
    include('./common/db.php');
    include('client/commonFiles.php');
    if(isset($_GET['c-id'])){
        $query = "select * from `question` where catogroy_id=$cid";
    }elseif(isset($_GET['u-id'])){
        $query = "select * from `question` where user_id=$uid ORDER BY id DESC";
    }elseif(isset($_GET['latest'])){
        $query = "select * from `question` ORDER BY id DESC";
    }elseif(isset($_GET['search'])){
        $query = "select * from `question` where question like '%$search%'";
    }else{
        $query = "select * from `question`";
    }
        $results = $conn -> query($query);
            foreach($results as $result){
                $question = $result['question'];
                $id = $result['id'];
                echo "<div class='question-list '><h4 class='my-question'>
                <a href='?q-id=$id'>$question</a>";
                if (isset($_GET['u-id'])) {
                    echo "<a href='./server/requests.php?delete=$id'>Delete</a>";
                }
            echo "</h4></div>";
            }
    ?>
    </div>
    <div class="col-4">
            <?php include("catogroylist.php") ?>
    </div>
    </div>
    </div>
</body>
</html>
