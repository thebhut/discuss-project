<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
        <div class="container">
            <a class="navbar-brand" href="./"><img src="./public/logo.png" class="img-fluid" alt="Responsive image" />
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
                <div class="navbar-nav">
                    <a class="nav-link active" href="./">Home</a>
                    <?php 
                    if(isset($_SESSION['user']['username'])){ ?>
                        <a class="nav-link" href="./server/requests.php?logout=true">Logout(<?php echo ucfirst($_SESSION['user']['username']) ?>)</a>
                        <a class="nav-link" href="?ask=true">Ask a Question</a>
                        <a class="nav-link" href="?u-id=<?php echo $_SESSION['user']['id'] ?>">My Questions</a>
                    <?php }?>
                    <?php 
                    if(!isset($_SESSION['user']['username'])){ ?>
                        <a class="nav-link" href="?login=true">Login</a>
                        <a class="nav-link" href="?signup=true">SignUp</a>
                    <?php }?>
                    <a class="nav-link" href="?latest=true">Latest Questions</a>
                </div>
            </div>
            <form class="d-flex" action="">
                <input class="form-control me-2" name="search" type="search" placeholder="Search questions">
                <button class="btn btn-outline-success" type="submit">Search</button>
            </form>
        </div>
    </nav>
</body>

</html>