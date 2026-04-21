<?php
session_start();
if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true) {
    include '_dbconnect.php';
} else {
    header('Location: index.php');
    exit();
}

$dashid = $_GET['dash'];
$sql = "SELECT * FROM `dashboard` WHERE `ID` = $dashid";
$result = mysqli_query($dbconnect, $sql);
$row = mysqli_fetch_assoc($result);
$dashname = $row['name'];

$sql = "SELECT * FROM `$dashname`";
$dataresult = mysqli_query($dbconnect, $sql);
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
    <link rel="stylesheet" href="dashboard.css">
</head>

<body>
    <header>
        <span class="logo">Admin Panel</span>
        <a href="logout.php"><button class="user_btn" id="logout">Log Out</button></a>

    </header>
    <aside>
        <ul>
            <li><a href="dashboard.php">
                    <svg width="25px" height="25px" viewBox="0 -0.5 25 25" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-whiteidth="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M12.5 11.75C12.9142 11.75 13.25 11.4142 13.25 11C13.25 10.5858 12.9142 10.25 12.5 10.25V11.75ZM5.5 10.25C5.08579 10.25 4.75 10.5858 4.75 11C4.75 11.4142 5.08579 11.75 5.5 11.75V10.25ZM12.5 10.25C12.0858 10.25 11.75 10.5858 11.75 11C11.75 11.4142 12.0858 11.75 12.5 11.75V10.25ZM19.5 11.75C19.9142 11.75 20.25 11.4142 20.25 11C20.25 10.5858 19.9142 10.25 19.5 10.25V11.75ZM11.75 11C11.75 11.4142 12.0858 11.75 12.5 11.75C12.9142 11.75 13.25 11.4142 13.25 11H11.75ZM13.25 5C13.25 4.58579 12.9142 4.25 12.5 4.25C12.0858 4.25 11.75 4.58579 11.75 5H13.25ZM6.25 11C6.25 10.5858 5.91421 10.25 5.5 10.25C5.08579 10.25 4.75 10.5858 4.75 11H6.25ZM20.25 11C20.25 10.5858 19.9142 10.25 19.5 10.25C19.0858 10.25 18.75 10.5858 18.75 11H20.25ZM4.75 11C4.75 11.4142 5.08579 11.75 5.5 11.75C5.91421 11.75 6.25 11.4142 6.25 11H4.75ZM12.5 5.75C12.9142 5.75 13.25 5.41421 13.25 5C13.25 4.58579 12.9142 4.25 12.5 4.25V5.75ZM18.75 11C18.75 11.4142 19.0858 11.75 19.5 11.75C19.9142 11.75 20.25 11.4142 20.25 11H18.75ZM12.5 4.25C12.0858 4.25 11.75 4.58579 11.75 5C11.75 5.41421 12.0858 5.75 12.5 5.75V4.25ZM12.5 10.25H5.5V11.75H12.5V10.25ZM12.5 11.75H19.5V10.25H12.5V11.75ZM13.25 11V5H11.75V11H13.25ZM4.75 11V15H6.25V11H4.75ZM4.75 15C4.75 17.6234 6.87665 19.75 9.5 19.75V18.25C7.70507 18.25 6.25 16.7949 6.25 15H4.75ZM9.5 19.75H15.5V18.25H9.5V19.75ZM15.5 19.75C18.1234 19.75 20.25 17.6234 20.25 15H18.75C18.75 16.7949 17.2949 18.25 15.5 18.25V19.75ZM20.25 15V11H18.75V15H20.25ZM6.25 11V9H4.75V11H6.25ZM6.25 9C6.25 7.20507 7.70507 5.75 9.5 5.75V4.25C6.87665 4.25 4.75 6.37665 4.75 9H6.25ZM9.5 5.75H12.5V4.25H9.5V5.75ZM20.25 11V9H18.75V11H20.25ZM20.25 9C20.25 6.37665 18.1234 4.25 15.5 4.25V5.75C17.2949 5.75 18.75 7.20507 18.75 9H20.25ZM15.5 4.25H12.5V5.75H15.5V4.25Z" fill="white"></path>
                        </g>
                    </svg>
                    &nbsp; dashboard</a></li>
            <li class="cat" id="cat"><a href="#">
                    <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-whiteidth="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3 6.5C3 3.87479 3.02811 3 6.5 3C9.97189 3 10 3.87479 10 6.5C10 9.12521 10.0111 10 6.5 10C2.98893 10 3 9.12521 3 6.5Z" stroke="white" stroke-whiteidth="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path opacity="0.4" fill-rule="evenodd" clip-rule="evenodd" d="M14 6.5C14 3.87479 14.0281 3 17.5 3C20.9719 3 21 3.87479 21 6.5C21 9.12521 21.0111 10 17.5 10C13.9889 10 14 9.12521 14 6.5Z" stroke="white" stroke-whiteidth="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M3 17.5C3 14.8748 3.02811 14 6.5 14C9.97189 14 10 14.8748 10 17.5C10 20.1252 10.0111 21 6.5 21C2.98893 21 3 20.1252 3 17.5Z" stroke="white" stroke-whiteidth="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path fill-rule="evenodd" clip-rule="evenodd" d="M14 17.5C14 14.8748 14.0281 14 17.5 14C20.9719 14 21 14.8748 21 17.5C21 20.1252 21.0111 21 17.5 21C13.9889 21 14 20.1252 14 17.5Z" stroke="white" stroke-whiteidth="1.5" stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    &nbsp; Category <i>&#129171;</i>
                </a>
                <ul class="cat_list" id="cat_list">
                    <?php
                    $search_dash = "SELECT * FROM `quizes`";
                    $dash_query = mysqli_query($dbconnect, $search_dash);
                    $dash_rows = mysqli_num_rows($dash_query);
                    if ($dash_rows > 0) {
                        while ($fetch_dash = mysqli_fetch_assoc($dash_query)) {

                            $fetchname = $fetch_dash['Quiz name'];
                            echo "<li><a href='#'>" . $fetchname . "</a></li>";
                        }
                    }
                    ?>
                </ul>
            </li>

            <li><a href="admin.php?dash=2">
                    <svg width="20px" height="20px" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <g id="SVGRepo_bgCarrier" stroke-whiteidth="0"></g>
                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                        <g id="SVGRepo_iconCarrier">
                            <path d="M16 7C16 9.20914 14.2091 11 12 11C9.79086 11 8 9.20914 8 7C8 4.79086 9.79086 3 12 3C14.2091 3 16 4.79086 16 7Z" stroke="white" stroke-whiteidth="2" stroke-linecap="round" stroke-linejoin="round"></path>
                            <path d="M12 14C8.13401 14 5 17.134 5 21H19C19 17.134 15.866 14 12 14Z" stroke="white" stroke-whiteidth="2" stroke-linecap="round" stroke-linejoin="round"></path>
                        </g>
                    </svg>
                    &nbsp; Users
                </a></li>
        </ul>
    </aside>
    <main>
        <nav>
            <h4>Dashboard</h4>
            <a href="index.php">
                <svg xmlns="http://www.w3.org/2000/svg" x="0px" y="0px" width="20" height="20"
                    viewBox="0,0,300,150">
                    <g fill="#f8f8f8" fill-rule="nonzero" stroke="none" stroke-width="1" stroke-linecap="butt"
                        stroke-linejoin="miter" stroke-miterlimit="10" stroke-dasharray="" stroke-dashoffset="0"
                        font-family="none" font-weight="none" font-size="none" text-anchor="none"
                        style="mix-blend-mode: normal">
                        <g transform="scale(10.66667,10.66667)">
                            <path
                                d="M12,2.09961l-11,9.90039h3v9h7v-6h2v6h7v-9h3zM12,4.79102l6,5.40039v0.80859v8h-3v-6h-6v6h-3v-8.80859z">
                            </path>
                        </g>
                    </g>
                </svg> Home</a>
        </nav>
        <div class="dashboard">
            <table>
                <?php
                if (mysqli_num_rows($dataresult) > 0) {
                    $fetchcolumn = mysqli_fetch_fields($dataresult);

                    echo "<table border='1'>";
                    echo "<tr>";
                    foreach ($fetchcolumn as $column) {
                        $columnArray = (array) $column;
                        echo "<th>" . $columnArray['name'] . "</th>";
                    }
                    echo "</tr>";

                    while ($fetch = mysqli_fetch_array($dataresult)) {
                        echo "<tr>";
                        foreach ($fetch as $key => $value) {
                            if (is_string($key)) {
                                echo "<td>" . htmlspecialchars($value) . "</td>";
                            }
                        }
                        echo "</tr>";
                    }

                    echo "</table>";
                } else {
                    echo "No data available";
                }
                ?>

                ?>
            </table>

        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script>
        let cat = document.getElementById('cat');
        let clicked = false;

        cat.addEventListener("click", () => {
            clicked = !clicked;

            if (clicked) {
                document.getElementById('cat_list').style.display = 'block';
            } else {
                document.getElementById('cat_list').style.display = 'none';
            }
        });
        const logout = document.getElementById('logout');
        logout.addEventListener('click', (e) => {
        if (!confirm('Do you want to log out?')) {
            e.preventDefault();
        }
        });

    </script>
</body>

</html>