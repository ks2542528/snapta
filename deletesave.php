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


.bt{
position:absolute;
top:140px;
left:160px;
width:120px;
height:40px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
}

h2{
font-size:40px;
position:absolute;
left:40px;
top:-20px;
}




h4{
font-size:34px;
position:absolute;
left:30px;
top:110px;
color:white;
}



.f2{
background-color:silver;
position:absolute;
top:100px;
left:300px;
width:500px;
height:60%;
border-radius:20px;
}

h3{
position:absolute;
top:20px;
left:80px;
}



</style>
    <body>

<center><h2><font color=white>SNAPTA PHARMACY 
</font></h2></center>
<div class="f2">

<h3>Delete Medicine Form</h3>


<?php
        $mname=$_POST['mname'];
        $bno=$_POST['bno'];
	$stock=$_POST['stock'];
	
            
        $con=mysql_connect("localhost","root","");
        mysql_select_db("medical",$con);

	mysql_query("delete from meds where name='$mname'");
        echo "<BR><BR><h4>  Medicine Deleted Successfully...";
            
	

?>
<BR><BR>

<a href="del.html"> 
<input type="submit" class="bt" value="Back">
 </a> <BR><BR>
</div>
</body>
</html>
