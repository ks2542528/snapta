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
top:150px;
left:300px;
font-size:25px;
color:white;
background-color:silver;
border:2px solid white;
border-radius:20px ;
border-spacing:9;
}

th{
color:yellow;
}

h1{
position:absolute;
top:70px;
left:500px;
color:white;
}

.bts{
width:120px;
height:70px;
position:absolute;
top:330px;
left:600px;
font-size:22px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:white;
cursor:pointer;

}


</style>
<body>
<?php

$s=$_POST['srch'];



$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);
$rs=mysql_query("select * from meds where name='$s' ");
?>
<center><h1>Searched Medicine</h1></center>

<table border=2>
<tr><td> Name </td><Td> Batch No </td><td> Mfd Date</td><td>Exp Date</td><td>Purpose</td><td>Price</td><td>Stock</td>
</tr>


<?php
while($row=mysql_fetch_array($rs))
{
    echo "<tr><td>".$row[0] ."</td><TD>". $row[1]. "</tD><td>".$row[2]. "</td><td>".$row[3]."</td><td>".$row[4]. "</td><td>".$row[5]. "</td><td>".$row[6]. "</td></tr>";
    
    
}

?>
</table>
<a href="usrlgn.php"><button class="bts"> Go Back </button> </a> <BR><BR>

</body>
</html>