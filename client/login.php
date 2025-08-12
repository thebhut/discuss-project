<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>

<body>
    <div class="container">
        <form action="./server/requests.php" method="post">
        <h1 class="heading">Login Up</h1>
    <div class="col-6 offset-sm-3 margin-bottom-15">
        <label for="email" class="form-label">User Email</label>
        <input type="email" name="email" class="form-control" id="email" placeholder="Enter User Email">
    </div>
    <div class="col-6 offset-sm-3 margin-bottom-15">
        <label for="password" class="form-label">User Password</label>
        <input type="password" name="password" class="form-control" id="password" placeholder="Enter User password">
    </div>
    <div class="col-6 offset-sm-3 margin-bottom-15 heading">
        <button type="submit" name="login" class="btn btn-primary">Login</button>
    </div>
    </form>
    </div>
</body>

</html>