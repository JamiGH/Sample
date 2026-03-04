<?php 
session_start();
if (!empty($_POST['submit'])) {
    $_SESSION['q4'] = $_POST['q4'];
    header("Location: q5.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Question 4</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<?php
if(!empty($_SESSION ['user']))
{
?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4 rounded-4" style="width: 100%; max-width: 600px;">
        <h4 class="text-center mb-4"><i class="bi bi-question-circle me-2"></i>Question 4</h4>
        <form action="q4.php" method="post">
            <p class="mb-3">What does “Cogito, ergo sum” mean?</p>
            
            <div class="form-check mb-2">
                <input type="radio" value="a" name="q4" class="form-check-input" id="a" required>
                <label for="a" class="form-check-label">Knowledge is power</label>
            </div>
            <div class="form-check mb-2">
                <input type="radio" value="b" name="q4" class="form-check-input" id="b" required>
                <label for="b" class="form-check-label">I think, therefore I am</label>
            </div>
            <div class="form-check mb-2">
                <input type="radio" value="c" name="q4" class="form-check-input" id="c" required>
                <label for="c" class="form-check-label">To be is to be perceived</label>
            </div>
            <div class="form-check mb-2">
                <input type="radio" value="d" name="q4" class="form-check-input" id="d" required>
                <label for="d" class="form-check-label">The unexamined life is not worth living</label>
            </div>
            <input type="submit" value="submit" name="submit" class="btn btn-success w-100">
        </form>
    </div>
</div>

<?php
} else {
    print '<div class="container d-flex justify-content-center align-items-center vh-100">';
    print '<div class="card result-card shadow-lg p-5 rounded-4 text-center" style="max-width: 500px; width: 100%;">';
    print '<h3 class="mb-4"><i class="bi bi-exclamation-triangle me-2"></i>Access Denied</h3>';
    print '<p class="fs-5">You are not logged in!</p>';
    print '<a href="login.php" class="btn btn-outline-primary mt-3">Login</a>';
    print '</div></div>';
}
?>

</body>
</html>
