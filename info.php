<!DOCTYPE HTML>
<html lang="en">
<head>
        <link rel="stylesheet" href="style.css">
        <title>Assignment 1 — Information</title>
</head>
<body>
        <header>
                <h1>
                Roll no. G3F23UBSCS020
                Date:
                <?php
                date_default_timezone_set('Asia/Karachi');
                echo date('l jS F Y');
                ?>
                </h1>
	</header>
	<?php
		$studentName = "Muneeb Ali Shahzad";
		$studentId = "G3F23UBSCS020";
		$course = "Web Programming";
	?>
        <div id="myinfo">
		<p>
		Student:<?php echo $studentName ?>
		</p>
		<p>
		Student ID:<?php echo $studentId ?>
		</p>
		<p>
		Course:<?php echo $course ?>
		</p>
		<p>
		PHP version:<?php echo phpversion();
		?>
		</p>
	</div>
</body>
</html>

