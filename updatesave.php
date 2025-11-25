<html>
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
font-size:28px;
 
}

.f1{
background-color:silver;
position:absolute;
left:400px;
width:500px;
border-radius:30px;

}


.sb{
position:absolute;
top:510px;
left:190px;
color:black;
font-size:30px;

}


.bt{
position:absolute;
top:450px;
left:175px;
width:130px;
height:40px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
}

h4{
color:black;
}

</style>
    <body>

<h2><font color=white>SNAPTA PHARMACY
</font></h2>
<center>
<div class="f1">
<h3> Medicine FORM</h3><hr>


<?php
        $mname=$_POST['mname'];
        $bno=$_POST['bno'];
	$stock=$_POST['stock'];
	 

	if($stock<=0)
	{
		echo" Invalid Amount , Stock should be greater than 0";
	}
	else
	{
      

        
        echo "<BR><h4> Medicine Name:$mname";
        echo "<BR><h4> Current Stock:$stock";
            
        $con=mysql_connect("localhost","root","");
        mysql_select_db("medical",$con);

	mysql_query("update meds set stock='$stock' where name='$mname'");
        echo "<BR><BR><h4>  Stocks Updated Successfully...";
            
	}

?>
<BR><BR>
<a href="add1.php"><button class="bt"> View Medicines </button> </a> <BR><BR>
<a href="del.html" class="sb">BACK  </a> <BR><BR>
</div>
</body>
</html>