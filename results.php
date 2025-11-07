<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'loginsystem');
$email = $_SESSION['email'];

$query = "SELECT * FROM results WHERE email = $email ORDER BY submitted_at DESC";
$result = mysqli_query($con, $query);
?>

<h2>Your Past Quiz Results</h2>
<table border="1">
  <tr>
    <th>Date</th>
    <th>Score</th>
    <th>Total Questions</th>
  </tr>
  <?php while ($row = mysqli_fetch_assoc($result)) { ?>
    <tr>
      <td><?= $row['submitted_at'] ?></td>
      <td><?= $row['score'] ?></td>
      <td><?= $row['total_questions'] ?></td>
    </tr>
  <?php } ?>
</table>
