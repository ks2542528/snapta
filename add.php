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
top:170px;
left:430px;
color:black;
border:2px solid white;
border-spacing:9;
height:300px;
width:880px;
border-spacing:9;
}

th{
color:black;
}


.hn{
color:white;
position:absolute;
left:580px;
}

h1{
position:absolute;
top:10px;
left:30px;
}

.hn{
position:absolute;
top:100px;
left:780px;
color:black;
font-size:30px;
}

a{
position:absolute;
top:350px;
left:200px;
color:white;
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

$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select * from meds");
?>

<table border=1>
<tr><th>Medicine Name</th><th>Batch Number</th><th>Manufactured Date</th><th>Expiry Date</th><th>Purpose</th><th>Price</th><th>Stock</th>
</tr>

<?php
while($row=mysql_fetch_array($rs))
{
    echo "<tr><td>".$row[0] ."</td><TD>". $row[1]. "</tD><td>".$row[2]. "</td><td>".$row[3]."</td><td>".$row[4]."</td><td>".$row[5]."</td><td>".$row[6]."</td></tr>" ;
}

?>
</table>
<a href="usrlgn.php"><< Go Back</a>
 <BR><BR>

       


</body>
</html>
