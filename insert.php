<h1> INSERTION OF STUDENT SCORE RECORDS<h1>

<table border=1 align=center>
    <form action = insert.php method=GET>
        <tr>
            <td>User
                <td><input type=text name=user required>
        <tr>
            <td>Score
                <td><input type=number name=score required>
        <tr>
            <td><input type=submit value=Insert name=btninsert>
            <td><input type=reset value=Clear>
</form>
</table>

<?php

if (!empty($_GET['btninsert'])) {
    include("dbconnect.php");
    $user = $_GET['user'];
    $score = $_GET['score'];
    $exam_date = date("y-m-d");


    if ($score <= 5) {
        $remark = "Failed";
    } else {
        $remark = "Passed";
    }


    $search = "SELECT user FROM exam WHERE user='$user'";
    $result = mysqli_query($con, $search);
    $bilang = mysqli_num_rows($result);


    if ($bilang == 0) {
        $insert = "INSERT INTO exam(exam_date, user, score, remark) VALUES ('$exam_date', '$user', '$score', '$remark')";
        mysqli_query($con, $insert);
        print("$user has been successfully recorded!");
    } else {
        print("$user is already in records!");
    }

    
}
?>
<br>
<button> <a href = "search.php" style="text-decoration:none;color:black;">Check records?</button></a>

