<html>
<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
</head>
<style>

body {
  font-family: "Montserrat", sans-serif;
  background: linear-gradient(
      to right,
      rgba(2, 82, 89, 0.9),
      rgba(255, 255, 255, 0)
    ),
    url("phar.jpg");
  background-position: center center;
  background-size: cover;
  background-repeat: no-repeat;
}

a{
text-0-decoration:none;
border-radius:20px;
}

.menu{

position:fixed;
top:opx;
left:10px;
height:95%;
width:100px;
background-color:purple;
border-radius:15px;
overflow:hidden;
padding:20px;
transition:0.5s;


}

.menu:hover{
width:200px;
padding-top:50px;
font-size:20px;

}

.an{

padding:10px 20px;
text-decoration:none;
font-size:18px;
color:cyan;
display:block;


}

h1{
text-decoration:underline;
}

.b1{
position:absolute;
top:150px;
left:300px;
height:150px;
width:250px;
transition:0.5s;
border-radius:10px;
background-color:purple;
color:white;
border:2px solid white;
cursor:pointer;

}

.b2{
position:absolute;
top:500px;
left:300px;
height:150px;
width:250px;
transition:0.5s;
border-radius:10px;
background-color:purple;
color:white;
border:2px solid white;
cursor:pointer;

}

.b3{
position:absolute;
top:500px;
left:1100px;
height:150px;
width:250px;
transition:0.5s;
border-radius:10px;
background-color:purple;
color:white;
border:2px solid white;
cursor:pointer;
}

.b4{
position:absolute;
top:150px;
left:1100px;
height:150px;
width:250px;
transition:0.5s;
border-radius:10px;
background-color:purple;
color:white;
border:2px solid white;
cursor:pointer;
}


.b1:hover{
width:200px;
padding-top:50px;
font-size:20px;
border-radius:20px;
background-color:purple;
color:white;
border:5px solid white;

}

.b2:hover{
width:250px;
height:200px;
padding-top:50px;
font-size:20px;
border-radius:20px;
background-color:purple;
color:white;
border:5px solid white;
font-size:20px;
}


.b3:hover{
width:200px;
padding-top:50px;
font-size:20px;
border-radius:20px;
background-color:purple;
color:white;
border:5px solid white;


}

.b4:hover{
width:200px;
padding-top:50px;
font-size:20px;
border-radius:20px;
background-color:purple;
color:white;
border:2px solid white;
}


.b5{
position:absolute;
top:300px;
left:700px;
height:150px;
width:250px;
transition:0.5s;
border-radius:10px;
background-color:purple;
font-size:20px;
color:white;
border:2px solid white;
cursor:pointer;


}



.b5:hover{
width:200px;
padding-top:50px;
font-size:20px;
border-radius:20px;
background-color:purple;
font-size:20px;
color:white;
border:2px solid white;
cursor:pointer;
}

.b6{
position:absolute;
top:600px;
left:740px;
color:white;
font-size:30px;
text-decoration:none;

}




</style>
<body>

<center>
<?php



	$con=mysql_connect("localhost", "root", "");
	mysql_select_db("medical",$con);

	

	echo"<br><h1><font color=white>SNAPTA PHARMACY";
	?>
	<br><br>
	<a href="add.html"><button class="b1"><i class="fa-solid fa-notes-medical" style="font-size:30px;"></i><br><br>ADD MEDICINE</button></a><br><br>
	<a href="update.html"><button class="b2"><i class="fa-solid fa-calendar-plus" style="font-size:30px;"></i><br><br>UPDATE MEDICINE STOCK</button></a><br><br>
	<a href="del.html"><button class="b3"><i class="fa-solid fa-prescription-bottle-medical" style="font-size:30px;"></i><br><br>DELETE EXPIRED MEDICINE</button></a><br><br>
	<a href="add1.php"><button class="b4"><i class="fa-solid fa-eye"></i><br><br>VIEW MEDICINE</button></a><br><br>

        <a href="th.html" class="b6"><< Go Back</a>


</center>
 
 <BR><BR>
</body>
</html>

	