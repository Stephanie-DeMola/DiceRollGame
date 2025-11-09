<!-- Chapter 2 Exercise -->
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Dice Roll Game</title>
</head>
<body style="background-color: papayawhip;">
	<h1>&#127922; Let's Roll Some Dice! &#127922;</h1>
	<!-- Start Game Button element -->
	<form method="post">
		<button type="submit" name="action">&#127922; Start Game</button>
		<button type="submit" name="reset">&#127922; Reset Game</button>
	</form>

	<?php

		//This lets data persist between game button
		session_start();

		

		// Global variables
		$FaceNamesSingular = array("one", "two", "three", "four", "five", "six");
		$FaceNamesPlural = array("ones", "twos", "threes", "fours", "fives", "sixes");
		
		// Definition of the checkForDoubles() function
		function checkForDoubles($Die1, $Die2) {
			global $FaceNamesSingular;
			global $FaceNamesPlural;
			
			if($Die1 == $Die2) {
				// We're here because we have doubles!
				echo "<p>The roll was double ", $FaceNamesPlural[$Die1-1], "</p>";
				return true;
			} else {
				echo "<p>The roll was a ", $FaceNamesSingular[$Die1-1], " and a ", $FaceNamesSingular[$Die2-1], "</p>";
				return false;
			}
		} // end of checkforDoubles()


		// Definition of displayScoreText() function
		function displayScoreText($Score) {
			// Analyze the $Score variable for multiple outcome messages
			switch($Score) {
				case 2:
					echo "<p>You rolled snake eyes!</p>";
					break;
				case 3:
					echo "<p>You rolled a loose deuce!</p>";
					break;
				case 5:
					echo "<p>You rolled a fever five!</p>";
					break;
				case 7:
					echo "<p>You rolled a natural!</p>";
					break;
				case 9:
					echo "<p>You rolled a nina!</p>";
					break;
				case 11:
					echo "<p>You rolled a yo!</p>";
					break;
				case 12:
					echo "<p>You rolled boxcars!</p>";
					break;
			} // end of switch
		} // end of displayScoreText()


		// We're back to global code again
		$Dice = array();

		// Check if the RESET button was clicked to kill the session
		if (isset($_POST["reset"])) {
			session_destroy();
			exit;
		}
		
		// Creates the doublescount vaiable if it hasn't been set already
		if(!isset($_SESSION["DoublesCount"])) {
			$_SESSION["DoublesCount"] = 0;

		}

		if(isset($_POST["action"])) {
			$Dice[0] = rand(1, 6);
			$Dice[1] = rand(1, 6);
			$Score = $Dice[0] + $Dice[1];
			echo "<p>The total score for the roll was: $Score</p>";
			$Doubles = checkForDoubles($Dice[0], $Dice[1]);
			displayScoreText($Score);
			if($Doubles == true) {
				++$_SESSION["DoublesCount"];
			}
			echo"<hr/>";
		} // end of IF statement

		if ($_SESSION["DoublesCount"] > 0) {
			echo "<p><strong>Doubles occured on {$_SESSION["DoublesCount"]} of your rolls! </strong></p>";			
		}
	?>
</body>
</html>