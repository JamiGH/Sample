<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>List of Student Score Records</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="css/display.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h1 class="text-center mb-4">LIST OF STUDENT SCORE RECORDS</h1>

    <form action="display.php" method="GET" class="d-flex justify-content-center mb-4">
        <div class="input-group" style="max-width: 400px;">
            <input type="search" name="find" required class="form-control" placeholder="Search by username"
                value="<?php print isset($_GET['find']) ? $_GET['find'] : ''; ?>">
            <button type="submit" name="btnsearch" value="search" class="btn btn-primary">Search</button>
            <a href="display.php" class="btn btn-secondary">Reset</a>
        </div>
    </form>

    <?php
    include("dbconnect.php");

    if (!empty($_GET['btnsearch'])) {
        $find = $_GET['find'];
        $search = "SELECT * FROM exam WHERE user LIKE '%$find%'";
        $result = mysqli_query($con, $search);
    } else {
        $search = "SELECT * FROM exam";
        $result = mysqli_query($con, $search);
    }

    $count = mysqli_num_rows($result);

    if ($count > 0) {
        print "<div class='table-responsive'>
                <table class='table table-bordered table-striped text-center'>
                <thead class='table-dark'>
                    <tr>
                        <td>Exam date</td>
                        <td>User</td>
                        <td>Score</td>
                        <td>Remark</td>
                    </tr>
                </thead>
                <tbody>";

        while ($rows = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
            $date = $rows['exam_date'];
            $user = $rows['user'];
            $score = $rows['score'];
            $remark = $rows['remark'];

            $remarkClass = ($remark == "Passed") ? "text-success fw-bold" : "text-danger fw-bold";

            print "<tr>
                    <td>$date</td>
                    <td>$user</td>
                    <td>$score</td>
                    <td class='$remarkClass'>$remark</td>
                  </tr>";
        }

        print "</tbody></table></div>
        <div class='d-flex justify-content-center'>
            <div class='alert alert-info text-center mt-3 w-50' role='alert'>
                <strong>$count</strong> Records in display!
            </div>
        </div>";
    } else {
        print "<div class='alert alert-warning text-center mt-3' role='alert'>
                No records found for '<strong>{$_GET['find']}</strong>'
              </div>";
    }
    ?>

    <div class="text-center mt-3">
        <a href="index.php" class="btn btn-success">Return to login?</a>
    </div>
</div>

</body>
</html>
