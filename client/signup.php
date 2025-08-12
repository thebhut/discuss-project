<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign UP</title>
</head>

<body>
    <div class="container">
        <form action="./server/requests.php" method="post">
        <h1 class="heading">Sign Up</h1>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="user" class="form-label">User Name</label>
            <input type="text" name="username" class="form-control" id="user" placeholder="Enter User Name">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="email" class="form-label">User Email</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter User Email">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="password" class="form-label">User Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Enter User password">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15">
            <label for="address" class="form-label">User Address</label>
            <input type="text" name="address" class="form-control" id="address" placeholder="Enter User Address">
        </div>
        <div class="col-6 offset-sm-3 margin-bottom-15 heading">
            <button type="submit" name="signup" class="btn btn-primary">SignUp</button>
        </div>
        </form>
    </div>
</body>

</html>