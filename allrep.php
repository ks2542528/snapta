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
left:360px;
color:black;
border:2px solid white;
border-spacing:9;
height:300px;
width:820px;
border-spacing:9;
}

input[type=button]{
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


th{
color:black;
justify-content:left;
}


</style>

<body>

<?php

$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);




$rs=mysql_query("select * from sold");
?>

<table border=1>
<tr><th>Customer Name</th><th>Customer Number</th><th>Medicine Name</th><th>Quantity</th><th>PriceDate</th><th>Sold Date</th><th>Total Price</th></tr>

<?php
while($row=mysql_fetch_array($rs))
{
    echo "<tr><td>".$row[6] ."</td><td>".$row[5] ."</td><td>".$row[0] ."</td><TD>". $row[1]. "</tD><td>".$row[2]. "</td><td>".$row[3]."</td><td>".$row[4]."</td></tr>" ;
}

?>
</table>
<a href="soldreports.html"><input type="button" value="Back"></a>



</body>
</html>