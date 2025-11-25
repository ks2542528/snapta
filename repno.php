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

 
}

table{
position:absolute;
background-color:silver;
top:270px;
left:430px;
color:black;
border:2px solid white;
border-spacing:9;
height:300px;
width:730px;
border-spacing:9;
}

th{
color:black;
}


.hn{
color:white;
position:absolute;
left:500px;
}

h1{
position:absolute;
top:10px;
left:30px;
}

.hn{
position:absolute;
top:200px;
left:700px;
color:black;
}


a{
position:absolute;
top:380px;
left:150px;
color:black;
height:40px;
width:150px;
background-color:silver;
border-radius:20px;
font-size:30px;
text-decoration:none;
}




</style>

    <body>

<center><h1><font color=white> SNAPTA PHARMACY
</font></h1></center>

<h2 class="hn"> MEDICINES </h2>
<center>
<?php

$n=$_POST['mname'];

$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select * from sold where cno='$n'");
?>

<table border=1>
<tr><th>Medicine Name</th><th>Sold To</th><th>Quantity</th><th>Price</th><th>Sold Date</th><th>Total</th><th>Contact Number</th>
</tr>

<?php
while($row=mysql_fetch_array($rs))
{
    echo "<tr><td>".$row[0] ."</td><td>".$row[6] ."</td><TD>". $row[1]. "</tD><td>".$row[2]. "</td><td>".$row[3]."</td><td>".$row[4]."</td><td>".$row[5]."</td></tr>" ;

}

?>
</table>
<a href="srcrep.html">Back</a>
 <BR><BR>

       


</body>
</html>
