<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">


 <script>

function check(){
name=document.frm.name.value;
pass=document.frm.pass.value;

if(name=="")
{
        alert("please enter username");
        document.frm.name.focus();
        return false;
}
else
{
        var numericExpression = /^[a-zA-Z ]+$/;

                if(!document.frm.name.value.match(numericExpression))
                {
                        alert("Name should be alphabets only");
                        document.frm.name.focus();
                        return false;
                }
}

if(pass=="")
{
        alert("please enter password");
        document.frm.pass.focus();
        return false;
}

}

</script>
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

			</a>
		<?php
		} else {

			echo "<br><h1><font color=white>User doesn't exist";
		}

		?>
	</center>
</body>

</html>