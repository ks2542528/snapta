<html>
<style>
	body {
		background-color: orange;
		background-repeat: no-repeat;
	}
</style>

<body>
	<center>
		<?php

		$n = $_POST['name'];
		$p = $_POST['pass'];D
		$con = mysql_connect("localhost", "root", "");
		mysql_select_db("medical", $con);
		$rs = mysql_query("select * from users where username='$n'&&password='$p';");

		if ($row = mysql_fetch_array($rs)) {

			echo "<br><h1><font color=black>Logged In Successfully";
		?>
			<br><br>
			<a href="reg.php">
				<button>Get Started</button>
			</a>
		<?php
		} else {

			echo "<br><h1><font color=white>User doesn't exist";
		}

		?>
	</center>
</body>

</html>