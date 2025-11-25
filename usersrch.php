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

form{
background-color:silver;
display:flex;
border:2px solid black;
border-radius:25px;
justify-content:center;
position:absolute;
width:30%;
height:45%;
top:200px;
left:600px;
}




a{
position:absolute;
top:445px;
left:640px;
width:120px;
height:30px;
border:2px solid white;
border-radius:20px;
background:none;
font-size:20px;
color:white;
cursor:pointer;
text-decoration:none;
}


.bt{
position:absolute;
top:237px;
left:220px;
width:120px;
height:35px;
border:2px solid white;
border-radius:10px;
background-color:grey;
color:black;
cursor:pointer;
}

.s1{
position:absolute;
top:240px;
left:220px;
width:120px;
height:35px;
border:2px solid white;
border-radius:10px;
background-color:red;
color:black;
cursor:pointer;
}



h3{
font-size:40px;
position:absolute;
left:200px;
top:20px;
}

.nm{

border:3px solid white;
border-radius:20px;
position:absolute;
top:50px;
left:220px;
background:none;
height:20px;
width:180px;
color:black;
font-size:16px;
}


.nm1{

position:absolute;
top:50px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.bn{

border:3px solid white;
border-radius:20px;
position:absolute;
top:100px;
left:220px;
background:none;
height:20px;
width:180px;
color:black;
font-size:16px;
}

.bn2{

position:absolute;
top:100px;
left:20px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.st{

border:3px solid white;
border-radius:16px;
position:absolute;
top:150px;
left:220px;
background:none;
height:20px;
width:180px;
color:black;
font-size:16px;
}

.st3{

position:absolute;
top:150px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

h3{
position:absolute;
left:400px;
top:50px;
}

h4{
position:absolute;
top:130px;
left:600px;
color:white;
}

h2{
position:absolute;
top:-20px;
left:0px;
}

.f1{
display:flex;
background:none;
position:absolute;
top:200px;
left:440px;
border:none;

}

</style>
    <body>

<center><h2><font color=white>SNAPTA PHARMACY 
</font></h2></center>
<center>
<h3> MEDICINE DETAILS DISPLAY FORM</h3>


<?php

$mname=$_POST['nm'];


$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select * from meds where name ='$mname'");

if($row=mysql_fetch_array($rs))
{
?>

<form method="post" action="ordermed.php">

<label for="med"  class="nm1">Medicine Name : </label><input type="text" name="mname" class="nm" readonly value="<?php echo $row[0];?>"> <BR><BR> 
<label for="num" class="bn2">Batch Number :</label> <input type="text" name="bno" class="bn" readonly value="<?php echo $row[1];?>"><BR><BR>

<label for="sto" class="st3">Enter Stock Change : </label>
<input type="text" name="stock" class="st"readonly value="<?php echo $row[6];?>"><BR><BR>
 <BR><BR>

<input type="submit" class="bt" value="Order">

</form>
<form method="post" action="cartpage.php"class="f1">
<input type="submit" value="Add To Cart" class="s1">
</form>

<?php
}
else
{
    echo "<br><h4> MEDICINE NOT AVAILABLE ..! ";
}

?>

<BR><BR>

       


</body>
</html>
