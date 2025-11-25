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
top:100px;
left:400px;
font-size:25px;
color:white;
background-color:silver;
border:2px solid white;
border-radius:20px ;
border-spacing:9;
}

h2{
position:absolute;
top:-10px;
left:10px;
font-size:32px;
}


h3{
position:absolute;
top:10px;
left:600px;
font-size:32px;

}

a{
position:absolute;
top:300px;
left:1270px;
color:cyan;
font-size:40px;
}


</style>
    <body>

<center><h2><font color=white> SNAPTA PHARMACY
</font></h2></center>
<center>
<h3>SOLD REPORTS</h3>

<?php
$dot=date('d/m/y');

$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select * from sold ");
?>

<table border=2>
<tr><td> Name </td><Td> Quantity </td><td> Price</td><td>Sold Date</td><td>Expiry Date</td><td>Total</td>
</tr>


<?php
while($row=mysql_fetch_array($rs))
{
    echo "<tr><td>".$row[0] ."</td><TD>". $row[1]. "</tD><td>".$row[2]. "</td><td>".$row[3]."</td><td>".$row[4]. "</td><td>".$row[5]. "</td></tr>";
    
    
}

?>
</table>

<a href="sold.html"> BACK  </a> <BR><BR>
       


</body>
</html>