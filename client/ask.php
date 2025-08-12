<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ask a Questions</title>
</head>

<body>
    <div class="container">
        <form action="./server/requests.php" method="post">
        <h1 class="heading">Ask a Questions</h1>
    <div class="col-6 offset-sm-3 margin-bottom-15">
        <label for="question" class="form-label">Question</label>
        <input type="text" name="question" class="form-control" id="question" placeholder="Ask a Question">
    </div>
    <div class="col-6 offset-sm-3 margin-bottom-15">
        <label for="description" class="form-label">Description</label>
        <textarea name="description" class="form-control" id="description" placeholder="Enter Description"></textarea> 
    </div>
    <div class="col-6 offset-sm-3 margin-bottom-15">
        <label for="catogroy" class="form-label">Catogroy</label>
        <?php include("catogroy.php"); ?>
    </div>
    <div class="col-6 offset-sm-3 margin-bottom-15 heading">
        <button type="submit" name="ask" class="btn btn-primary">Ask Question</button>
    </div>
    </form>
    </div>
</body>

</html>