<?php
include '_dbconnect.php';
$search = "SELECT * FROM `quizes`";
$query = mysqli_query($dbconnect, $search);

$rows =mysqli_num_rows($query);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Challenge your knowledge with our interactive quiz app! Test yourself on a variety of topics, track your progress, and compete with friends. Fun, educational, and easy to use – start quizzing today!">
    <title>Quiz app - by Anuj Gupta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="index.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Kanit:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');
    </style>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Dancing+Script:wght@400..700&display=swap');
        </style>
</head>

<body>
    <header>
        <span class="logo" >AGdeveloper</span>
        <a href="login.php"><button class="user_btn">Login</button></a>
    </header>
    <main>
        <h2>Unlock Knowledge</h2>
        <h1>Embrance the Quest</h1>
        <hr>
        <p>Where Every Question Unvells a World of Wisdon, Sparking the Flames of Learning <br> and Illuminating the path to Intellectual Billiance</p>
    </main>
    <div class="quiz-container">
        <h1><?php echo $rows ?></h1>
        <h2>Quiz Game</h2>
        <div class="quizes">
        <?php
            if ($rows > 0) {
                while ($fetch = mysqli_fetch_assoc($query)) {
                    echo '<div>
                            <a href="quiz.php?quizid='.$fetch['ID'].'"><img src="Images/'.$fetch['Quiz image'].'" alt="'.$fetch['Quiz image'].'"></a>
                            <h3>'.$fetch['Quiz name'].'</h3>
                        </div>';
                }
            }
        ?>
        </div>
    </div>
   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>