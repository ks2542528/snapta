<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<script>

function hn(){

n=document.fd.nb.value;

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
top:280px;
left:400px;
color:white;
font-size:30px;
}

.ts{
position:absolute;
top:400px;
left:600px;
color:white;
font-size:44px;
}



input{
background:none;
border:none;
color:white;
font-size:30px;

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

a{
position:absolute;
top:520px;
left:680px;
font-size:44px;
width:150px;
height:32px;
background-color:black;
color:black;
font-size:30px;
border-radius:20px;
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

$rs=mysql_query("truncate newcart");



?>

<br><br>
<div class="to">
<h1>Order Has Been Reported</h1> 
</div>
<h1 class="ts">Thank You..!</h1>
<a href="sold.html"><input type="button" value="Back"></a>
</body>
</html>