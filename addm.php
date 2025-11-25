<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<style>
body {
  font-family: "Montserrat", sans-serif;
  background: linear-gradient(
      to right,
      rgba(80, 90, 100, 0.9),
      rgba(25, 25, 25, 0)
    ),
    url("phar.jpg");

  width:1080px;
  height:650px;

 
}


form{
background-color:silver;
display:flex;
border:2px solid white;
border-radius:25px;
justify-content:center;
position:absolute;
width:30%;
height:70%;
top:150px;
left:500px;
color:black;
font-size:25px;
}

.bt{
width:120px;
height:30px;
color:black;
position:absolute;
top:630px;
left:720px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;

}

.bts{
width:120px;
height:30px;
color:black;
position:absolute;
top:630px;
left:570px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;

}



.h2r{
position:absolute;
top:70px;
left:600px;
color:white;
}


</style>
    <body>

<h2><font color=white> SNAPTA PHARMACY
</font></h2>

<h2 class="h2r"> Upload New Medicine </h2>

<form>
<?php
        $mname=$_POST['mname'];
        $bno=$_POST['bno'];
        $mfd=$_POST['mfd'];
        $exp=$_POST['exp'];
	$pur=$_POST['pur'];
	$pri=$_POST['pri'];
	$stock=$_POST['stock'];

        echo "<BR> Medicine Name:&nbsp;$mname";
        echo "<BR><BR> Batch No:&nbsp;$bno";
        echo "<BR><BR> Manufactured date:&nbsp;$mfd";
        echo "<BR><BR> Expiry Date:&nbsp;$exp";
	echo "<BR><BR> Purpose:&nbsp;$pur";
	echo "<BR><BR> Price:&nbsp;$pri";
	echo "<BR><BR> Stock:&nbsp;$stock";
        
        $con=mysql_connect("localhost","root","");
        mysql_select_db("medical",$con);

        mysql_query("insert into meds values('$mname','$bno', '$mfd','$exp','$pur','$pri','$stock')");

        echo "<BR><BR>  Medicine Added Successfully...";
            


?>
</form>
<BR><BR>

<a href="add1.php"><button class="bt"> View Medicines </button> </a> <BR><BR>
<a href="add.html"><button class="bts"> Back </button> </a> <BR><BR>
</body>
</html>