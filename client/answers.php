<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <div class="offset-sm-1 col-6">
        <h5>Answers : </h5>
        <?php
        $query = "select * from answer where question_id = $qid";
        $answers = $conn -> query($query);
        foreach($answers as $item) {
            $data = $item['answer'];
            echo "<div class='row'>
                <p class='answer-wrapper'>$data</p>
            </div>";
}

?>
</div>
</div>
</body>
</html>