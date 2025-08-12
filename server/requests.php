<?php
include("../common/db.php");
session_start();

if (isset($_POST['signup'])) {
    $username = $_POST['username'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $address  = $_POST['address'];

    $stmt = $conn->prepare("INSERT INTO `users` (`name`, `email`, `password`, `address`) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $username, $email, $password, $address);
    $result = $stmt->execute();

    if ($result) {
        $user_id = $conn->insert_id; 
        $_SESSION['user'] = [
            "username" => $username,
            "email"    => $email,
            "id"       => $user_id
        ];
        header("Location: /discuss");
        exit;
    } else {
        echo "Something went wrong!";
    }

}elseif((isset($_POST['login']))){
    $email = $_POST['email'];
    $password = $_POST['password'];
    $username = "";
    $user_id = 0;
    
    $query ="SELECT * FROM users WHERE email='$email' AND password='$password'";
    $result = $conn -> query($query);
    if($result -> num_rows == 1){
        foreach($result as $row){
            $username = $row['name'];
            $user_id = $row['id'];
        }
            $_SESSION['user'] = ["username" => $username, "email" => $email, "id" => $user_id];
            header("location:/discuss");
        }else{
            echo "Somthing is Wrong!!";
        }
}elseif((isset($_GET['logout']))){
        session_unset();
        header("location:/discuss");
} elseif (isset($_POST['ask'])) {
    if (!isset($_SESSION['user']['id'])) {
        die("User not logged in");
    }
    $question    = $_POST['question'];
    $description = $_POST['description'];
    $catogroy_id = $_POST['catogroy'];
    $user_id     = $_SESSION['user']['id']; 

    $stmt = $conn->prepare("INSERT INTO `question` (`question`, `description`, `catogroy_id`, `user_id`) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssii", $question, $description, $catogroy_id, $user_id);
    $result = $stmt->execute();

    if ($result) {
        header("Location: /discuss");
        exit;
    } else {
        echo "Something went wrong!";
    }


} elseif(isset($_POST['answer'])){
    $answer = $_POST['answer'];
    $question_id = $_POST['question_id'];
    $user_id = $_SESSION['user']['id'];
    $answer = $conn -> prepare("INSERT INTO `answer` (`id`, `answer`, `question_id`,`user_id`) VALUES (null, '$answer', '$question_id', '$user_id')");
    $result = $answer -> execute();
    if($result){
        header("location:/discuss");
    }else{
        echo "Somthing is Wrong!!";
    }
} elseif(isset($_GET['delete'])){
    $qid = $_GET['delete'];
    $delete = $conn -> prepare("Delete from `question` where id=$qid");  
    $result = $delete -> execute();
    if($result){
        header("location:/discuss");
    }else{
        echo "Somthing is Wrong!!";
    }
}
?>