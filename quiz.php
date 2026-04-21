<?php
session_start();
include '_dbconnect.php';

$quizid = $_GET['quizid'];
$sql = "SELECT * FROM `quizes` WHERE `ID` = $quizid";
$result = mysqli_query($dbconnect, $sql);
$row = mysqli_fetch_all($result);
$id = $row[0][0];
$category = $row[0][1];

if (!isset($_SESSION['current_question'])) {
    $_SESSION['current_question'] = 1;
    $_SESSION['answers'] = array();
}

if ($_SERVER["REQUEST_METHOD"] == 'POST') {
    if (isset($_POST['submit'])) {
        if (isset($_POST["answer"])) {
            $selected_answer = $_POST["answer"];
            $_SESSION['answers'][$_SESSION['current_question']] = $selected_answer;
            $_SESSION['current_question']++;
        } else {
            echo "<script>alert('Oops! Please select an answer before submitting.');</script>";
        }
    } elseif (isset($_POST['back'])) {
        if ($_SESSION['current_question'] > 1) {
            $_SESSION['current_question']--;
        }
    }
}

$current_question_id = $_SESSION['current_question'];
$search = "SELECT * FROM `" . $category . " quiz` WHERE `ID` = $current_question_id";
$query = mysqli_query($dbconnect, $search);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz app - by Anuj Gupta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="quiz.css">
</head>

<body>
    <header>
        <span class="logo">AGdeveloper</span>
    </header>
    
    <?php

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        echo "<h1 class='question'>" . $row['ID'] . ". " . htmlspecialchars($row['question']) . "</h1>";
        echo "
            <form action='' method='POST'>
                <li>
                    <input type='radio' name='answer' value='a' id='option1'>
                    <label for='option1'>" . htmlspecialchars($row['option1']) . "</label>
                </li>
                <li>
                <input type='radio' name='answer' value='b' id='option2'>
                <label for='option2'>" . htmlspecialchars($row['option2']) . "</label>
                </li>
                <li>
                <input type='radio' name='answer' value='c' id='option3'>
                <label for='option3'>" . htmlspecialchars($row['option3']) . "</label>
                </li>
                <li>
                <input type='radio' name='answer' value='d' id='option4'>
                <label for='option4'>" . htmlspecialchars($row['option4']) . "</label>
                </li>
                <div class='button'>
                <div class='submit_btn'>
                <input type='submit' id='submit' name='submit' value='Next'>
                <button type='submit' id='back' name='back'>Back</button>
                </div>
                <input type='reset'>
                </div>
                </form>";
    } else {
        $sql = "SELECT * FROM `" . $category . " quiz`";
        $query = mysqli_query($dbconnect, $sql);
        $fetch = mysqli_fetch_all($query);
        $total_questions = mysqli_num_rows($query);
        
        $correct_answers = 0;
        $point_arr = array();
        for ($i = 1; $i <= $total_questions; $i++) {
            if ($_SESSION['answers'][$i] == $fetch[$i - 1][7]) {
                $correct_answers++;
                $point_arr[] = $i;
            }
        }
        $_SESSION['correct_answers'] = $correct_answers; 
        $_SESSION['total_questions'] = $total_questions;
        
        header('location:user_crtfct.php');
        exit(); 
    }
    ?>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
</body>

</html>