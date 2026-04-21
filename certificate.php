<?php
session_start();
include '_dbconnect.php';

if (!$dbconnect) {
    die('Database connection failed: ' . mysqli_connect_error());
}

$username = mysqli_real_escape_string($dbconnect, $_SESSION['user_name']);
if (!$username) {
    die(header('location: index.php'));
}


$imagePath = 'Images/certificate.png';
if (!file_exists($imagePath)) {
    die('Certificate template not found.');
}

$image = imagecreatefrompng($imagePath);
if (!$image) {
    die('Failed to load the certificate template.');
}

$fontPath = 'fonts/GreatVibes.ttf';
if (!file_exists($fontPath)) {
    die('Font file not found.');
}

$red = imagecolorallocate($image, 163, 14, 38);

$fontSize = 100;


// Get image dimensions
$image_width = imagesx($image);
$image_height = imagesy($image);

// Calculate the bounding box of the text
$text_box = imagettfbbox($fontSize, 0, $fontPath, $username);
$text_width = $text_box[2] - $text_box[0]; // Text width
$text_height = $text_box[0] - $text_box[7]; // Text height

// Calculate coordinates to center the text
$x = ($image_width - $text_width) / 2; // Center horizontally
$y = ($image_height + $text_height) / 2; // Center vertically (baseline adjustment)

// Add the text to the image
imagettftext($image, $fontSize, 0, $x, $y, $red, $fontPath, $username);

// Output the generated image
$outputPath = 'Images/generated_image.png';
imagepng($image, $outputPath);

// Clean up resources
imagedestroy($image);

session_destroy();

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
    <header>
        <span class="logo">AGdeveloper</span>
        <button id="gotohome" onclick="goToHome()">Home</button>
    </header>

    <div class="certificate">
        <img src="<?php echo $outputPath; ?>" alt="Certificate" class="img-fluid">

        <button><a href='<?php echo $outputPath ?>' download>Download Certificate</a></button>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script>
        function goToHome() {
            window.location.href = "index.php";
        }
        window.addEventListener('load', () => {
            alert('Don\'t refresh this page');
        });
    </script>
</body>

</html>