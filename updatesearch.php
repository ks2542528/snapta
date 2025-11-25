<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script>

function check(){
st=document.frm.stock.value;

if(name=="")
{
        alert("please enter stock to update");
        document.frm.stock.focus();
        return false;
}
else
{
        var numericExpression = /^[0-9]+$/;

                if(!document.frm.stock.value.match(numericExpression))
                {
                        alert("Stock should be in digits only");
                        document.frm.stock.focus();
                        return false;
                }
}

}

</script>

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
border:2px solid black;
border-radius:25px;
justify-content:center;
position:absolute;
width:30%;
height:55%;
top:150px;
left:550px;
}

h4{
position:absolute;
top:200px;
left:550px;
font-size:30px;
}



.nm{

border:3px solid black;
border-radius:7px;
position:absolute;
top:50px;
left:220px;
background:none;
height:30px;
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

border:3px solid black;
border-radius:7px;
position:absolute;
top:150px;
left:220px;
background:none;
height:30px;
width:180px;
color:black;
font-size:16px;
}

.bn2{

position:absolute;
top:150px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.st{

border:3px solid black;
border-radius:7px;
position:absolute;
top:250px;
left:220px;
background:none;
height:30px;
width:180px;
color:black;
font-size:16px;
}

.st3{

position:absolute;
top:250px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}





.bt{
position:absolute;
top:340px;
left:205px;
width:130px;
height:40px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
}

h1{
position:absolute;
top:10px;
left:50px;
font-size:28px;
}


h2{
position:absolute;
top:80px;
left:520px;
font-size:24px;
color:white;
}
a{
position:absolute;
top:498px;
left:590px;
color:black;
font-size:30px;

}

.sbi{
position:absolute;
top:198px;
left:120px;
color:black;
font-size:30px;

}



</style>
    <body>





<center><h1><font color=white>SNAPTA PHARMACY
</font></h1></center>
<center>
<h2> SEARCHING MEDICINE TO UPDATE</h2>


<?php

$mname=$_POST['mname'];



$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select*from meds where name='$mname'");

if($row=mysql_fetch_array($rs))         
{
?>

<form name="frm" method="post" action="updatesave.php">

<label for="name" class="nm1">Medicine Name:</label> <input type="text" name="mname" class="nm" readonly value="<?php echo $row[0];?>"> <BR><BR> 
<label for="bno" class="bn2">Batch Number:</label> <input type="text" name="bno" class="bn" readonly value="<?php echo $row[1];?>"><BR><BR>

<label for="stock" class="st3">Update Stock:</label> 
<input type="text" name="stock" class="st" value="<?php echo $row[6];?>"><BR><BR>
 <BR><BR>

<input type="submit" value="Update" class="bt" onclick="return check();">
</form>
<a href="reg.php" class="sb">BACK  </a> <BR><BR>


<?php
}
else
{
    echo "<br><h4> INAVLID MEDICINE NAME ";
?>
<a href="reg.php" class="sbi">BACK  </a> <BR><BR>
<?php
}

?>

<BR><BR>

       


</body>
</html>