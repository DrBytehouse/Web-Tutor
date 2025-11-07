<?php
session_start();
$con = mysqli_connect('localhost', 'root', '', 'loginsystem');

// Get user ID from session
$email = $_SESSION['email']; // Make sure this is set during login

$score = 0;
$total_questions = count($_POST['quizcheck']);

if (isset($_POST['quizcheck'])) {
    foreach ($_POST['quizcheck'] as $question_id => $selected_aid) {
        $query = "SELECT aid FROM answer WHERE ans_id = $question_id AND is_correct = 1";
        $result = mysqli_query($con, $query);
        $row = mysqli_fetch_assoc($result);

        if ($row['aid'] == $selected_aid) {
            $score++;
        }
    }

    // Save score to database
    $stmt = $con->prepare("INSERT INTO results (email, score, total_questions) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $email, $score, $total_questions);
    $stmt->execute();
}
?>
<?php
// check.php
$backgroundImage = 'vid/cs.jpeg'; // adjust path if needed

?>
<!DOCTYPE html>
<html>
<head>
 <title>Quiz Result</title>
    <link rel="stylesheet" href="stylesheet1.css"/>
  <style>
    body {
      margin: 0;
      padding: 0;
      background-image: url('<?php echo $backgroundImage; ?>');
      background-size: cover;
      background-position: center;
      background-repeat: no-repeat;
      height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
    }

    .result-box {
      background-color: rgba(0,0,0,0.0);
      padding: 40px;
      border-radius: 50px;
      text-align: center;
      box-shadow: 0 0 15px rgba(0,0,0,0.3);
    }

    h2 {
      margin-bottom: 10px;
      font-size: 30px;
      color: #FFFFFF;
    }

    p {
      font-size: 18px;
      color: #FFF000;
    }
       </style>
</head>
<body>
    <div class="fire">
        <div class="score-box">
  <h2>🎉 Your Score: <?= $score ?> out of <?= $total_questions ?></h2>
  <p>Thanks for participating, <?= $_SESSION['name'] ?>!</p>
    </div>
        </div>
    <div class="box">
            <button onClick="window.location.href='logout.php'">Logouts</button>
    </div>
</body>
</html>
