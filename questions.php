<?php
	  include_once 'header1.php';
	  
	  
	  $con = mysqli_connect('localhost','root');
		mysqli_select_db($con, 'loginsystem');

?>
<section style="overflow:scroll; height:75vh; margin-top:-10px; font-size:14px;padding:20px; background-color:white;color:black">

				<div class="bug">
				<h2 a>
            	Welcome 
		         You have to select only 1 out of 4. Best of LUCK:)</h2>
        </div> 
        
              
		<form action="check.php" method="post">
        <div>
  <?php
			for($i=1; $i<7; $i++){	
		$q = "SELECT * FROM questions WHERE qid=$i";
		$query = mysqli_query($con, $q);
		mysqli_select_db($con, "loginsystem");
		while ($rows = mysqli_fetch_array($query)){
			?>
         
            <div>
	          <h4>  
    <?php   echo $rows['question'];?>   </h4>
            </div>
            
            
            <div >
    <?php
					$q = "SELECT * FROM answer WHERE ans_id=$i";
					$query = mysqli_query($con, $q);
					mysqli_select_db($con, "loginsystem");
					while ($rows = mysqli_fetch_array($query)){
						?>
              
            </div>
          <div>
              
            <div>
              <input type="radio" name="quizcheck[<?php echo $rows['ans_id'];?>]" value="<?php echo $rows['aid'];?>">
                <?php
						echo $rows['answer'];
						?>
            </div>
          </div>
            			
                    <?php
            
			}
		}
			}
			
			?>
            <br />
                    <input type="submit" name="submit" value="submit" class="btn" />
                  </div>
                  
  </form>
</div>
            
</div>
<div>
</section>
<?php
	  include_once 'footer.php';
?>
