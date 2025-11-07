<?php

session_start();
if(!isset($_SESSION['email'])){
    header("Location: index.php");
    exit();
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Page</title>
<link rel="stylesheet" href="stylesheet1.css"/>
</head>

<body style="background: #fff;">
    <div class="box">
            <h1>Welcome, <span><?= $_SESSION['name'];?></span></h1>
            <p>This is an <span>Admin </span> page</p>
            <button onclick="window.location.href='Logout.php'">Logout</button>
    </div>
</body>
</html>