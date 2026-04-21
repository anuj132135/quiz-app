<?php 
$showalert = false;
$showconform = false;
if ($_SERVER["REQUEST_METHOD"] == "POST") {
  include '_dbconnect.php';
    if ($_POST['email'] === 'anujgupta@gmail.com' && $_POST['pass'] === 'anuj1234') {
        $showconform = true;
        session_start();
        $_SESSION['loggedin'] = true;
        header('location: dashboard.php');
      } else {
        $showalert = true;
      }
    }
  ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Challenge your knowledge with our interactive quiz app! Test yourself on a variety of topics, track your progress, and compete with friends. Fun, educational, and easy to use – start quizzing today!">
    <title>Quiz app - by Anuj Gupta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="login.css">
</head>
<body>
<?php
    if ($showconform) {
        echo
        '<div class="alert alert-success alert-dismissible fade show" role="alert">
        <strong>Success!</strong>You are logged in.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
   
    if ($showalert) {
        echo
        '<div class="alert alert-danger alert-dismissible fade show" role="alert">
        <strong>Alert!</strong> Your email or password don\'t match.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>';
    }
     ?>
    <main>
        <form action=""method="POST">
            <h4>Login</h4>
            <label for="email">Gmail:</label><br>
            <input type="email" id="email" name="email"><br>
            <label for="password">Password:</label><br>
            <input type="password" id="password" name="pass"><br><br>
            <input type="submit" name="submit" id="submit">
            <small>Forget Password?</small>
        </form>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>
</body>
</html>