<?php

session_start();

				  
 
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>MySQL Tutor</title>
<style type="text/css">
</style>
<link rel="stylesheet" type="text/css" href="project.css">

</head>

<body style="background-image:url('vid/cs.jpeg'); background-repeat:no-repeat; background-size:cover;">

<header style="height:10vh;">
  <nav>
  <section style="background-color:#6d92b5">
     <span> 
      WELCOME  <?php
	     if (isset($_SESSION['u_first'])){
        echo  $_SESSION['u_first'];
    }
	  ?>
  
      </span>
          <div class="nav-login">
    
  <?php
  

  
  
   	if (isset($_SESSION['u_uid'])){
		echo '<form action="includes/logout.inc.php" method="POST">
              <button type="submit" name="submit">Logout</button>
              </form>';
		}else
		{
			echo '<form action="includes/login.inc.php" method="POST">
				  <input type="text" name="uid" placeholder="Username/email">
				  <input type="password" name="pwd" placeholder="Password">
				  <button type="submit" name="submit">Login</button>
				  </form>
				  <a href="signup.php">SIGNUP</a>';
			}
?>
   
       </div>
  </section>
      <div class="main-wrapper">
   

      </div>
</nav>

</header>

