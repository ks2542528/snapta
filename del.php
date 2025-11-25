<html>
    <body>

<center><h2><font color=purple>Suhas Pharmacy <hr>
</font></h2></center>
<center>
<h2> MEDICAL UPDATE SEARCH DETAILS DISPLAY FORM <hr width=500></h2>


<?php

$mname=$_POST['mname'];

echo "<BR> Searching Medicine Name = $mname <BR><BR>";

$con=mysql_connect("localhost","root","");
mysql_select_db("medical",$con);

$rs=mysql_query("select * from meds where name ='$mname'");

if($row=mysql_fetch_array($rs))
{
?>

<form method="post" action="updatesave.php">

Medicine Name : <input type="text" name="mname" readonly value="<?php echo $row[0];?>"> <BR><BR> 
Batch Number : <input type="text" name="bno" readonly value="<?php echo $row[1];?>"><BR><BR>

Enter Stock Change : 
<input type="text" name="stock" readonly value="<?php echo $row[6];?>"><BR><BR>
 <BR><BR>

<input type="submit" value="Update">
</form>


<?php
}
else
{
    echo "<br> INAVLID MEDICINE NAME ";
}

?>

<BR><BR>
<a href="main.html"> BACK  </a> <BR><BR>
       


</body>
</html>
