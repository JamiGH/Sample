<?php
session_start();
include("dbconnect.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="css/login.css">
</head>
<body>

<?php
if (!empty($_POST['user'])) {
    $_SESSION['user'] = $_POST['user'];
    $user = $_POST['user'];
    $exam_date = date("y-m-d");
    $score = 0;
    $remark = "Not Taken";

    $search = "SELECT * FROM exam WHERE user='$user'";
    $result = mysqli_query($con, $search);
    $exists = mysqli_num_rows($result);

    if ($exists == 0) {
        $insert = "INSERT INTO exam(exam_date, user, score, remark) VALUES ('$exam_date', '$user', '$score', '$remark')";
        mysqli_query($con, $insert);
        header("Location: q1.php");
        exit();
    } else {
        $row = mysqli_fetch_assoc($result);
        if ($row['remark'] == "Not Taken") {
            header("Location: q1.php");
            exit();
        } else {

            print "
            <div class='container d-flex justify-content-center align-items-center vh-100'>
                <div class='card shadow-lg p-4 rounded-4 text-center' style='max-width: 500px; width: 100%;'>
                    <h4 class='mb-3 text-danger'><i class='bi bi-exclamation-circle-fill me-2'></i>$user has already taken the exam.</h4>
                    <div class='d-grid gap-2'>
                        <a href='display.php' class='btn btn-outline-primary'>Check full records</a>
                        <a href='login.php' class='btn btn-secondary'>Return to login</a>
                    </div>
                </div>
            </div>";
            exit();
        }
    }
}
?>

<div class="container d-flex justify-content-center align-items-center vh-100">
    <div class="card shadow-lg p-4 rounded-4" style="width: 100%; max-width: 400px;">
        <h4 class="text-center mb-4"><i class="bi bi-person-circle me-2"></i>Login</h4>
        <form action="login.php" method="post">
            <label class="form-label">Enter your User Pangalan</label>
            <input name="user" class="form-control mb-3" required>
            <input type="submit" value="login now" name="submit" class="btn btn-primary w-100 mb-2">
        </form>
    </div>
</div>

</body>
</html>
