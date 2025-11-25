<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<script>

function check(){
name=document.frm.nm.value;


if(name=="")
{
        alert("please enter medicine name");
        document.frm.nm.focus();
        return false;
}
else
{
        var numericExpression = /^[a-zA-Z0-9 ]+$/;

                if(!document.frm.nm.value.match(numericExpression))
                {
                        alert("Name should be alphabets only");
                        document.frm.nm.focus();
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
font-size:28px;
 
}

.a11{
position:absolute;
top:500px;
left:960px;
width:110px;
height:38px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
text-decoration:none;
font-size:20px;
justify-content:center;
}


h4{
position:absolute;
top:250px;
left:740px;
color:white;
}

form{
background-color:silver;
display:flex;
border:2px solid black;
border-radius:25px;
justify-content:center;
position:absolute;
width:40%;
height:45%;
top:220px;
left:560px;
}

.ip{
position:absolute;
top:80px;
font-size:25px;
}

.bt{
position:absolute;
top:500px;
left:640px;
width:120px;
height:40px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
}

.sm{
position:absolute;
top:200px;
left:-60px;
width:120px;
height:40px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
}


h1{
font-size:40px;
position:absolute;
left:10px;
top:-10px;
}

input[type=text]{
border:3px solid white;
border-radius:20px;
position:absolute;
top:70px;
background:none;
height:25px;
width:180px;
color:black;
font-size:20px;

}


h2{
position:absolute;
top:100px;
left:560px;
}



label{
position:absolute;
top:60px;
left:-210px;
font-size:25px;
justify-content:center;

}

h2{
position:absolute;
top:5px;
left:150px;
font-size:20px;
color:black;
text-decoration:underline;
}

h3{
position:absolute;
top:100px;
left:600px;
}


</style>
    <body>
<?php
$dot=date('d/m/y');
$m=$_POST['names'];
$n=$_POST['mname'];
$q=$_POST['qty'];
$p=$_POST['prc'];
$e=$_POST['et'];
$t=$p*$q;
$st=$_POST['stk'];
$k=$st-$q;
$c=$_POST['cno'];


$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

mysql_query("insert into sold values('$n','$q','$p','$dot','$t','$c','$m');");
mysql_query("update meds set stock='$k' where name='$n'");
mysql_query("insert into newcart values('$n','$p','$q','$t')");

?>

<center><h1><font color=white>SNAPTA PHARMACY 
</font></h1></center>
<center>
<h3> SOLD REPORT FORM </h3>

<form name="frm" method="post" action="sold.php">
<h2>Add Another Medicine To Bill</h2>
<div class="ip">

<label for="name"><b> Enter Medicine Name</b></label><br><br> <input type="text" name="nm"> <br> <Br>

<input type="submit" class="sm" value="Search Medicine"  onclick="return check();">
</div>
</form>
<a href="sold.html">
<input type="button" class="bt" value="Back"> 
</a> <BR><BR>
<a href="bill.php"><input type="button" value="Bill" class="a11"> </a>


</body>
</html>