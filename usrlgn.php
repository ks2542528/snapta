<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <link
      href="https://cdn.jsdelivr.net/npm/remixicon@3.4.0/fonts/remixicon.css"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="stylez.css" />
        <link rel="stylesheet" href="stylee.css">
    <title>Web Design Mastery | Explore Destinations</title>
<style>


a{
text-decoration:none;
}

.sbt{
position:absolute;
top:40px;
left:800px;
width:80px;
height:20px;
background-color:black;
color:white;
border-radius:20px;
}

.btn{
position:absolute;
top:-54px;
left:950px;
border-radius:20px;
height:46px;
font-weight: 600;
color:white;
background-color:var(--secondary-color);
}




</style>
  </head>
  <body>
    <div class="container">
      <nav>
        <div class="nav__logo">
          <img src="logo.png" alt="logo" />
        </div>
 	

		
	    <form method="post" action="usrsearch.php" class="search">
          <input type="search"  name="srch" placeholder=""  class="srh"/>
          <span><input type="submit" value="Search" class="sbt"></span>
		
        
        </form>
        <a href="new.html"><div class="login">
         
        Back
        </div></a>
      </nav>
      <div class="destination__container">
        <img class="bg__img__1" src="bg-dots.png" alt="bg" />
        <img class="bg__img__2" src="bg-arrow.png" alt="bg" />
        <div class="socials">
        <span><i class="ri-twitter-fill"></i></span>
          <a href="https://www.facebook.com/Luv.you.TD.0706?mibextid=ZbWKwL"><span><i class="ri-facebook-fill"></i></span></a>
          <a href="https://www.instagram.com/x_a_l_o_n_e_1?utm_source=qr&igsh=dnoyczBza2Jqbmkw"><span><i class="ri-instagram-line"></i></span></a>
          <span><a href="https://www.youtube.com/@pharmahealthkannada/featured"><i class="ri-youtube-fill"></i></a></span>
        </div>
        <div class="content">
          <h1> SNAPTA<br/><span>PHARMACY</span></h1>
          <p>
            It encourages exploration of unfamiliar territories, embracing
            diverse cultures and landscapes, while pursuing the desired
            destination that captivates the heart and ignites a sense of wonder.
          </p>
          <a href="add.php">
          <button class="btn">View All Medicines</button></a>
        </div>
        <div class="destination__grid">
     <!--image slider start-->
    <div class="slider">
      <div class="slides">
        <!--radio buttons start-->
        <input type="radio" name="radio-btn" id="radio1">
        <input type="radio" name="radio-btn" id="radio2">
        <input type="radio" name="radio-btn" id="radio3">
        <input type="radio" name="radio-btn" id="radio4">
        <!--radio buttons end-->
        <!--slide images start-->
        <div class="slide first">
          <img src="lgn.jpg" alt="">
        </div>
        <div class="slide">
          <img src="tb.jpg" alt="">
        </div>
        <div class="slide">
          <img src="tab.jpg" alt="">
        </div>
        <div class="slide">
          <img src="doc.jpg" alt="">
        </div>
        <!--slide images end-->
        <!--automatic navigation start-->
        <div class="navigation-auto">
          <div class="auto-btn1"></div>
          <div class="auto-btn2"></div>
          <div class="auto-btn3"></div>
          <div class="auto-btn4"></div>
        </div>
        <!--automatic navigation end-->
      </div>
      <!--manual navigation start-->
      <div class="navigation-manual">
        <label for="radio1" class="manual-btn"></label>
        <label for="radio2" class="manual-btn"></label>
        <label for="radio3" class="manual-btn"></label>
        <label for="radio4" class="manual-btn"></label>
      </div>
      <!--manual navigation end-->
    </div>

        </div>
      </div>
    </div>
    <!--image slider end-->

    <script type="text/javascript">
    var counter = 1;
    setInterval(function(){
      document.getElementById('radio' + counter).checked = true;
      counter++;
      if(counter > 4){
        counter = 1;
      }
    }, 5000);
    </script>
  </body>
</html>