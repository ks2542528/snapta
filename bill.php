<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>

function hn(){

n=document.fd.gtt.value;

 alert("Total Bill=\t"+n);
}
</script>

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

table{
position:absolute;
background-color:silver;
top:170px;
left:100px;
color:black;
border:2px solid white;
border-spacing:9;
height:300px;
width:880px;
border-spacing:9;
}


td{
text-align:center;
}


h2{
font-size:40px;
position:absolute;
left:10px;
top:-10px;
}

h3{
position:absolute;
top:150px;
left:550px;
color:white;
}


.to{
position:absolute;
top:400px;
left:1000px;
color:white;
font-size:30px;
}

input{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
}

.l1{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
left:0px;
top:-20px;
}


.gst{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
left:180px;
top:-20px;

}

.gstp{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
left:60px;
top:-20px;

}



.l2{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
left:-10px;
top:-80px;
width:200px;
}

.nb{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
left:190px;
top:-80px;
width:200px;

}

.l3{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
left:-30px;
top:40px;
width:200px;
}

.gtt{
background:none;
border:none;
color:white;
font-size:30px;
position:absolute;
left:150px;
top:40px;
width:200px;

}



.bl{
position:absolute;
top:100px;
left:30px;
height:40px;
width:150px;
background-color:silver;
color:black;
font-size:30px;
border-radius:20px;
cursor:pointer;
}


</style>
</head>

<body>
<center><h2><font color=white>SNAPTA PHARMACY 
</font></h2></center>
<center>
<h3> MEDICINE BILL FORM</h3>

<?php

$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select * from newcart");
$t=mysql_query("select sum(price) from newcart");


?>

<table border=0>
<tr><th>Medicine Name</th><th>Price</th><th>Quantity</th><th>Total</th>
</tr>

<?php

$t=0;
$ts=0;
$g=0;
$gt=0;
while($row=mysql_fetch_array($rs))
{
	$t=$t+$row['3'];
	$ts=$row['1']*$row['2'];
	$g=$t/100*12;
	$gt=$t+$g;

    echo "<tr><td>".$row[0] ."</td><TD>". $row[1]. "</tD><td>".$row[2]. "</td><td>".$ts."</td></tr>" ;

}




?>
</table>
<br><br>
<div class="to">
<form name="fd" method="post" action="billset.php" >
<label for="Total" class="l2">Net Amount =</label>
<input type="number" name="nb" class="nb" readonly value="<?php echo"".$t;?>">
<label for="Total" class="l1">GST</label><br><br>
<input type="text" name="gst" class="gstp" readonly value="(12%) =">
<input type="text" name="gst" class="gst" readonly value="<?php echo"".$g;?>">
<label for="Total" class="l3">Total Bill =</label><br><br>
<input type="number" name="gtt" class="gtt" readonly value="<?php echo"".$gt;?>">
<input type="submit" value="Bill" class="bl" onclick="hn();">
</form>
</div>

<?php


?>

</body>
</html>