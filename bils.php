<html>
<style>
  body {
    font-family: "Montserrat", sans-serif;
    background: linear-gradient(to right,
        rgba(80, 90, 100, 0.9),
        rgba(25, 25, 25, 0)),
      url("phar.jpg");

    width: 1080px;
    height: 650px;
    font-size: 28px;

  }

  form {
    background-color: silver;
    display: flex;
    border: 2px solid black;
    border-radius: 25px;
    justify-content: center;
    position: absolute;
    width: 30%;
    height: 35%;
    top: 200px;
    left: 600px;
  }


  .bt {
    position: absolute;
    top: 200px;
    left: 180px;
    width: 120px;
    height: 40px;
    border: 2px solid white;
    border-radius: 20px;
    background-color: grey;
    color: black;
    cursor: pointer;
  }

  h3 {
    font-size: 40px;
    position: absolute;
    left: 200px;
    top: 20px;
  }

  .nm {

    border: 3px solid white;
    border-radius: 20px;
    position: absolute;
    top: 50px;
    left: 220px;
    background: none;
    height: 20px;
    width: 180px;
    color: black;
    font-size: 16px;
  }


  .nm1 {

    position: absolute;
    top: 50px;
    left: 30px;
    background: none;
    height: 20px;
    width: 180px;
    color: black;
    font-size: 22px;
  }

  .bn {

    border: 3px solid white;
    border-radius: 20px;
    position: absolute;
    top: 100px;
    left: 220px;
    background: none;
    height: 20px;
    width: 180px;
    color: black;
    font-size: 16px;
  }

  .bn2 {

    position: absolute;
    top: 100px;
    left: 20px;
    background: none;
    height: 20px;
    width: 180px;
    color: black;
    font-size: 22px;
  }

  .st {

    border: 3px solid white;
    border-radius: 16px;
    position: absolute;
    top: 150px;
    left: 220px;
    background: none;
    height: 20px;
    width: 180px;
    color: black;
    font-size: 16px;
  }

  .st3 {

    position: absolute;
    top: 150px;
    left: 30px;
    background: none;
    height: 20px;
    width: 180px;
    color: black;
    font-size: 22px;
  }

  .sbi {
    position: absolute;
    left: 90px;
    top: 110px;
color:white;
 
 }


      

       h3 {
        position: absolute;
        left:400px;
        top:80px;
      }

      h4 {
        position: absolute;
        top: 170px;
        left: 600px;
        color: white;
      }

      h2 {
        position: absolute;
        top:0px;
        left:0px;
      }
</style>

<body>

  <center>
    <h2>
      <font color=white>SNAPTA PHARMACY
      </font>
    </h2>
  </center>
  <center>
    <h3> MEDICAL DELETE DETAILS DISPLAY FORM</h3>


    <?php

    $mname = $_POST['mname'];


    $con = mysql_connect("localhost", "root", "");
    mysql_select_db("medical", $con);

    $rs = mysql_query("select * from newcart where name ='$mname'");

    if ($row = mysql_fetch_array($rs)) {
    ?>

      <form method="post" action="deletesave.php">

        <label for="med" class="nm1">Medicine Name : </label><input type="text" name="mname" class="nm" readonly value="<?php echo $row[0]; ?>"> <BR><BR>
        <label for="num" class="bn2">Batch Number :</label> <input type="text" name="bno" class="bn" readonly value="<?php echo $row[1]; ?>"><BR><BR>

        <label for="sto" class="st3">Enter Stock Change : </label>
        <input type="text" name="stock" class="st" readonly value="<?php echo $row[6]; ?>"><BR><BR>
        <BR><BR>

        <input type="submit" class="bt" value="Delete">
      </form>


    <?php
    } else {
      echo "<br><h4> INAVLID MEDICINE NAME ";
    ?>


	<a href="reg.php" class="sbi"><< Back</a>
    <?php

    }



    ?>
    <BR><BR>




</body>

</html>