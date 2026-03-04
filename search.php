<h1>LIST OF STUDENT SCORE RECORDS</h1>

<form action=search.php method=GET>
    Keywords: <input type=search name=find required>
    <input type=submit name=btnsearch value=Search>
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

print "<table border=1 align=center>
    <tr>
        <td>Exam date</td>
        <td>User</td>
        <td>Score</td>
        <td>Remark</td>
    </tr>";

while ($rows = mysqli_fetch_array($result, MYSQLI_ASSOC)) {
    $date = $rows['exam_date'];
    $user = $rows['user'];
    $score = $rows['score'];
    $remark = $rows['remark'];
    print "<tr><td>$date</td><td>$user</td><td>$score</td><td>$remark</td></tr>";
}
print "</table>$count Records in display!";
?>

<br>
<button><a href="insert.php" style="text-decoration:none;color:black;">Insert Another?</a></button>