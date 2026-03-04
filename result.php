<?php
session_start();

if(!empty($_SESSION ['user']))
{
    include("dbconnect.php");
    $user = $_SESSION['user'];
    $score = 0;
    if ($_SESSION['q1'] == "a") $score++;
    if ($_SESSION['q2'] == "b") $score++;
    if ($_SESSION['q3'] == "b") $score++;
    if ($_SESSION['q4'] == "b") $score++;
    if ($_SESSION['q5'] == "a") $score++;
    if ($_SESSION['q6'] == "c") $score++;
    if ($_SESSION['q7'] == "d") $score++;
    if ($_SESSION['q8'] == "b") $score++;
    if ($_SESSION['q9'] == "b") $score++;
    if ($_SESSION['q10'] == "c") $score++;

     if ($score <= 5) {
        $remark = "Failed";
    } else {
        $remark = "Passed";
    }

    $exam_date = date("Y-m-d");
    $update = "UPDATE exam SET score='$score', remark='$remark', exam_date='$exam_date' WHERE user='$user'";
    mysqli_query($con, $update);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Quiz Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>
<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card result-card shadow-lg p-5 rounded-4 text-center" style="max-width: 500px; width: 100%;">
        <h3 class="mb-4"><i class="bi bi-stars me-2"></i>Quiz Result</h3>
        <p class="fs-5">Hello, <strong><?php print $_SESSION['user']; ?></strong>!</p>
        <p class="fs-4">Your score is: <strong><?php print "$score/10"; ?></strong></p>
        <a href="index.php" class="btn btn-outline-primary mt-3">Retake?</a>
    </div>
</div>

<?php
} else {
    print '<div class="container d-flex justify-content-center align-items-center vh-100">';
    print '<div class="card result-card shadow-lg p-5 rounded-4 text-center" style="max-width: 500px; width: 100%;">';
    print '<h3 class="mb-4"><i class="bi bi-exclamation-triangle me-2"></i>Access Denied</h3>';
    print '<p class="fs-5">You are not logged in!</p>';
    print '<a href="index.php" class="btn btn-outline-primary mt-3">Login</a>';
    print '</div></div>';
}
session_destroy();
?>

</body>
</html>
