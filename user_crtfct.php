<?php
session_start();
include '_dbconnect.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($dbconnect, $_POST['user_name']);
    $useremail = mysqli_real_escape_string($dbconnect, $_POST['user_email']);
    $correct_answers = $_SESSION['correct_answers'];
    $insert = "INSERT INTO `users` (`ID`, `name`, `email`, `points`, `time`) 
               VALUES (NULL, '$username', '$useremail', '$correct_answers', current_timestamp())";
    $insert_query = mysqli_query($dbconnect, $insert);

    if ($insert_query) {
        $_SESSION['user_name'] = $username;
        echo "<script>alert('Data inserted successfully!');</script>";
        header('location: certificate.php');
        exit();
    } else {
        echo "<script>alert('Error: " . mysqli_error($dbconnect) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz App - by Anuj Gupta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="quiz.css">
</head>

<body>
    
    <div class="form_body" id="form_body" style="display:none;">
        <form method="POST" id="form">
            <span id="cut"> &#10006;</span><br>
            <label for="name">Name:</label> <br>
            <input type="text" id="name" name="user_name" required> <br>
            <label for="email">Email:</label> <br>
            <input type="email" id="email" name="user_email" required> <br>
            <input type="submit">
        </form>
    </div>
    <?php
    if (isset($_SESSION['correct_answers'])) {
        $correct_answers = $_SESSION['correct_answers'];
        $total_questions = $_SESSION['total_questions'];
        echo "
        <div class='center'>
            <lottie-player src='https://lottie.host/d902b181-07c9-4543-8264-83130faa864c/YZ6MHcricN.json' background='transparent' speed='0.8' style='width: 100%; height: 100%; position:absolute;' autoplay direction='1' mode='normal'></lottie-player>
            <h1 id='cong'>Congratulation!</h1>
            <lottie-player src='https://lottie.host/e3326742-e8bf-4460-8d10-9be51107bac4/4qUrwkGdLN.json' background='##FFFFFF' speed='1' style='width: 100%; height: 300px; margin:auto;'  autoplay direction='1' mode='normal' id='animated_check'></lottie-player>
            <h1 id='center'>Your Score :</h1>    
            <h3 id='center'> $correct_answers out of $total_questions</h3>
            <button id = 'gt_crt'>Get Certificate</button>
        </div>";
    } else {
        echo "<p>No quiz data available.</p>";
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script>
        const gt_crt = document.getElementById('gt_crt');
        const cut = document.getElementById('cut');
        const formBody = document.getElementById('form_body');

        gt_crt.addEventListener("click", () => {
            formBody.style.display = 'block';
        });
        cut.addEventListener('click', () => {
            formBody.style.display = 'none';
        });
        window.addEventListener('load', () => {
            alert('Don\'t refresh this page');
        });
    </script>
</body>

</html>