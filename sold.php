<html>
<head>
<script>

function check(){
qt=document.frm.qty.value;
cno=document.frm.cno.value;
stk=document.frm.stk.value;
nm=document.frm.names.value;


if(nm=="")
{
        alert("please enter Customer Name");
        document.frm.names.focus();
        return false;
}
else
{
        var numericExpression = /^[a-zA-Z ]+$/;

                if(!document.frm.names.value.match(numericExpression))
                {
                        alert("Name should be in alphabets only");
                        document.frm.names.focus();
                        return false;
                }

}


if(cno=="")
{
        alert("please enter customer contact number");
        document.frm.cno.focus();
        return false;
}

else
{
        var numericExpression = /^[0-9]+$/;

                if(!document.frm.cno.value.match(numericExpression))
                {
                        alert("Contact Number should be in digits only");
                        document.frm.cno.focus();
                        return false;
                }
		else if(document.frm.cno.value.length!=10)
		{

			alert("Contact Number Should Be within 10 digits");
		 	document.frm.cno.focus();
         		return false;

		}



	}
if(qt=="")
{
        alert("please enter Quantity sold");
        document.frm.qty.focus();
        return false;
}
else
{
        var numericExpression = /^[0-9]+$/;

                if(!document.frm.qty.value.match(numericExpression))
                {
                        alert("Quantity Should Be in Digits Only");
                        document.frm.qty.focus();
                        return false;
                }



		else if(document.frm.qty.value>stk){
			alert("Please Select Available Quantity");
			document.frm.qty.focus();
			return false; 

		}
		

}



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

form{
background-color:silver;
display:flex;
border:2px solid black;
border-radius:25px;
justify-content:center;
position:absolute;
width:35%;
height:75%;
top:160px;
left:600px;
}


.bt{
position:absolute;
top:470px;
left:60px;
width:320px;
height:40px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
font-size:22px;
}

h3{
font-size:40px;
position:absolute;
left:200px;
top:20px;
}

.nm{

border:3px solid white;
border-radius:7px;
position:absolute;
top:100px;
left:220px;
background:none;
height:25px;
width:200px;
color:black;
font-size:16px;
}

.nam{

border:3px solid white;
border-radius:7px;
position:absolute;
top:40px;
left:220px;
background:none;
height:25px;
width:200px;
color:black;
font-size:16px;
}


.nm1{

position:absolute;
top:100px;
left:0px;
background:none;
height:20px;
width:220px;
color:black;
font-size:22px;
}



.name{

position:absolute;
top:40px;
left:0px;
background:none;
height:20px;
width:220px;
color:black;
font-size:22px;
}



.bn{

border:3px solid white;
border-radius:7px;
position:absolute;
top:160px;
left:220px;
background:none;
height:25px;
width:200px;
color:black;
font-size:16px;
}

.bn2{

position:absolute;
top:160px;
left:20px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.st{

border:3px solid white;
border-radius:7px;
position:absolute;
top:210px;
left:220px;
background:none;
height:25px;
width:200px;
color:black;
font-size:16px;
}



.st3{

position:absolute;
top:210px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.edt1{

position:absolute;
top:260px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.dte{

border:3px solid white;
border-radius:7px;
position:absolute;
top:260px;
left:220px;
background:none;
height:25px;
width:200px;
color:black;
font-size:16px;
}


.stck{

border:3px solid white;
border-radius:7px;
position:absolute;
top:310px;
left:220px;
background:none;
height:25px;
width:200px;
color:black;
font-size:16px;
}

.stk1{

position:absolute;
top:310px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.cno{

position:absolute;
top:370px;
left:30px;
background:none;
height:20px;
width:180px;
color:black;
font-size:22px;
}

.cno4{

border:3px solid white;
border-radius:7px;
position:absolute;
top:370px;
left:220px;
background:none;
height:25px;
width:200px;
color:black;
font-size:16px;
}



h3{
position:absolute;
left:400px;
top:50px;
}

h4{
position:absolute;
top:160px;
left:600px;
color:white;
}

h2{
position:absolute;
top:-20px;
left:0px;
}
.a11{
position:absolute;
top:530px;
left:660px;
width:120px;
height:40px;
border:2px solid white;
border-radius:20px;
background-color:grey;
color:black;
cursor:pointer;
text-decoration:none;
font-size:16px;
justify-content:center;
}

a{

position:absolute;
top:520px;
left:170px;
width:80px;
height:40px;
background:none;
color:black;
cursor:pointer;
font-size:22px;
}

.ap{
position:absolute;
top:150px;
font-size:36px;
}



</style>
</head>
    <body>

<center><h2><font color=white>SNAPTA PHARMACY 
</font></h2></center>
<center>
<h3> MEDICINE SOLD DETAILS REPORT FORM</h3>


<?php

$mname=$_POST['nm'];


$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select * from meds where name ='$mname'");


if($row=mysql_fetch_array($rs))
{
?>

<form name="frm" method="post" action="soldreport.php">

<label for="med"  class="bn2">Medicine Name : </label><input type="text" name="mname" class="bn" readonly value="<?php echo $row[0];?>" required> <BR><BR> 
<label for="qty" class="cno">Quantity :</label> <input type="text" name="qty" class="cno4" required><BR><BR>
<label for="pri" class="st3">Price:</label> <input type="text" name="prc" class="st" readonly value="<?php echo $row[5];?>"><BR><BR>
<label for="edt" class="edt1">Expiry Date:</label> <input type="text" name="et" class="dte" readonly value="<?php echo $row[3];?>"><BR><BR>
<label for="st" class="stk1">Stock:</label> <input type="text" name="stk" class="stck" readonly value="<?php echo $row[6];?>"><BR><BR>
<label for="num" class="nm1">Customer Number:</label> <input type="text" name="cno" class="nm" required><BR><BR>
<label for="nam" class="name">Customer Name:</label> <input type="text" name="names" class="nam" required><BR><BR>





<input type="submit" class="bt" value="add another medicine" onclick="return check();">
<br><br>
<a href="sold.html">Back</a>
</form>



<?php
}
else
{
    echo "<br><h4> INAVLID MEDICINE NAME ";
	?>
<a href="sold.html" class="ap">Back</a>
<?php
}

?>

<BR><BR>

       


</body>
</html>
