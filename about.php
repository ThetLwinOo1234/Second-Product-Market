<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link rel="shortcut icon" type="x-icon" href="https://images.app.goo.gl/GFXWwNuyNqTcKkSU7">
        <title>Second Mart</title>
        <link rel="stylesheet" href="https://pro.fontawesome.com/releases/v5.10.0/css/all.css" />
      

        <link rel="stylesheet" href="about.css">
      <!-------------------------Font Awesome Icons --------------->  
  <script src="https://kit.fontawesome.com/dad03e859c.js" crossorigin="anonymous"></script>
  <!----------x---------------Font Awesome Icons --------x------->

  <!----------x---------------Google font --------x------->
      <link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Alkatra&family=Berkshire+Swash&family=Comic+Neue:wght@700&family=Gentium+Book+Plus:wght@400;700&family=Lato:ital,wght@0,400;0,700;0,900;1,700&family=Lexend+Deca:wght@500&family=Lexend:wght@500&family=Montserrat:wght@500&family=Open+Sans:wght@500;800&family=Roboto:wght@100;400&family=Sue+Ellen+Francisco&family=Work+Sans:wght@400;700;900&display=swap" rel="stylesheet">
      
      <link href="https://fonts.googleapis.com/css2?family=Spartan:wght@100;200;300;400;500;600;700;800;900;&display:swap">
       <!----------x---------------Google font --------x----------------->
 
    </head>

    <body>

      <section id="header">
        <div class="logo">
            <img src="logo.jpg" alt="Logo">
            <h3><span>Second </span>Hand</h3>
        </div>
        <div>
            <ul id="navbar">
                <li><a href="home.php" ><i class="fas fa-home fa-2x"></i> Home</a></li>
                <li><a href="shop.html" id="shop-link"><i class="fas fa-store fa-2x"></i> Shop</a></li>
                <li><a href="about.php" class="active"><i class="fas fa-info-circle fa-2x"></i> About</a></li>
                <li><a href="vp.php" id="profile-link"><i class="fas fa-user fa-2x"></i> Profile</a></li>
                <li><a href="login.php"><i class="fas fa-sign-in-alt fa-2x"></i> Login</a></li>
            </ul>
        </div>
    </section>
        


        <div class="company">
            <div class="img1">
              <img src="https://raw.githubusercontent.com/pico-india/main-django/main/static/about-team.jpg" alt="" />
            </div>
            <div class="company-info" style="text-align: justify;">
              <span>Second <span class="our">Hand</span></span>
              <p style="text-align: justify;">
             <b>Affordable option </b>– If you don’t have enough money to buy something new, second-hand products are a good choice.<br>


             <b>Good for the environment</b> – Reusing products helps reduce waste and protects the environment.</br>
                
                
            <b> Sometimes good quality</b> – Some second-hand items are still high quality. You can find good products if you choose carefully.
              </p>
            </div>
          </div>
            

          <div class="team"><span>OUR TEAM</span></div>
          <div class="container">
            <div class="card">
              <div class="card-image loading"><img src="uploads/pyae.jpg" alt="" /></div>
              <div class="card-info">
                <h3 class="card-title loading"><span>Pyae <span class="yellow-surname">Phyo Zaw</span></span></h3>
                <p class="card-description loading">
                  <span class="personal-info">
                    <span class="info">Backend & fornt end Design Head</span> <br>
                    POLYTECHNIC UNIVERSTY (MYEIK)<br>
                    Email: <a href="mailto:'pyaephyoaw667@gmail.com'">pyaephyoaw667@gmail.com</a>
                  </span>
                </p>
                <div class="card-mediaIcons">
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="{% url 'viewprofile' 9 %}" class="loading" target="on_blank"><i><img
                        src="https://raw.githubusercontent.com/pico-india/main-django/main/static/PICO-LOGO-SHORT.png" alt="Pico"></a></i>
                  <a href="https://www.instagram.com/yashfalke77/" class="loading" target="on_blank"><i
                      class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
            
            <div class="card">
              <div class="card-image loading"><img src="uploads/thet1.jpg" alt="" /></div>
              <div class="card-info">
                <h3 class="card-title loading"><span>Thet  <span class="yellow-surname">Lwin Oo</span></span></h3>
                <p class="card-description loading">
                  <span class="personal-info">
                    <span class="info">Founder & Backend Design Head</span> <br>
                    POLYTECHNIC UNIVERSTY (MYEIK) <br>
                    Email: <a href="mailto:'thetlwinoo7869@gmail.com'">thetlwinoo7869@gmail.com</a>
                  </span>
                </p>
                <div class="card-mediaIcons">
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="{% url 'viewprofile' 7 %}" class="loading" target="on_blank"><i><img
                        src="https://raw.githubusercontent.com/pico-india/main-django/main/static/PICO-LOGO-SHORT.png" alt="Pico"></i></a>
                  <a href="https://www.instagram.com/harshsunwani/" class="loading" target="on_blank"><i
                      class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>

            <div class="card">
              <div class="card-image loading"><img src="uploads/zin.jpg" alt="" /></div>
              <div class="card-info">
                <h3 class="card-title loading"><span>Zin <span class="yellow-surname">Nyi Nyi</span></span></h3>
                <p class="card-description loading">
                  <span class="personal-info">
                    <span class="info">Word Design</span> <br>
                    POLYTECHNIC UNIVERSTY (MYEIK) <br>
                    Email: <a href="mailto:'nikjaiswal21@gmail.com'">nikjaiswal21@gmail.com</a>
                  </span>
                </p>
                <div class="card-mediaIcons">
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="{% url 'viewprofile' 6 %}" class="loading" target="on_blank"><i><img
                        src="https://raw.githubusercontent.com/pico-india/main-django/main/static/PICO-LOGO-SHORT.png" alt="Pico"></a></i>
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
          <div class="container">
            <div class="card">
              <div class="card-image loading"><img src="uploads/nwe.jpg" alt="" /></div>
              <div class="card-info">
                <h3 class="card-title loading"><span>Nway <span class="yellow-surname">Nway Hlaing</span></span></h3>
                <p class="card-description loading">
                  <span class="personal-info">
                    <span class="info">Search Data & word Design</span> <br>
                    POLYTECHNIC UNIVERSTY (MYEIK) <br>
                    Email: <a href="mailto:'nwaynwayhlaing034@gmail.com'">nwaynwayhlaing034@gmail.com</a>
                  </span>
                </p>
                <div class="card-mediaIcons">
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="{% url 'viewprofile' 9 %}" class="loading" target="on_blank"><i><img
                        src="https://raw.githubusercontent.com/pico-india/main-django/main/static/PICO-LOGO-SHORT.png" alt="Pico"></a></i>
                  <a href="https://www.instagram.com/yashfalke77/" class="loading" target="on_blank"><i
                      class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
            <div class="card">
              <div class="card-image loading"><img src="uploads/eain.jpg" alt="" /></div>
              <div class="card-info">
                <h3 class="card-title loading"><span>Eaindera <span class="yellow-surname">Su Pyae</span></span></h3>
                <p class="card-description loading">
                  <span class="personal-info">
                    <span class="info">Search Data & word Design</span> <br>
                    POLYTECHNIC UNIVERSTY (MYEIK) <br>
                    Email: <a href="mailto:'meesuepyi@gmail.com'">meesuepyi@gmail.com</a>
                  </span>
                </p>
                <div class="card-mediaIcons">
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="{% url 'viewprofile' 7 %}" class="loading" target="on_blank"><i><img
                        src="https://raw.githubusercontent.com/pico-india/main-django/main/static/PICO-LOGO-SHORT.png" alt="Pico"></i></a>
                  <a href="https://www.instagram.com/harshsunwani/" class="loading" target="on_blank"><i
                      class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
            <div class="card">
              <div class="card-image loading"><img src="uploads/kyal.jpg" alt="" /></div>
              <div class="card-info">
                <h3 class="card-title loading"><span>Kyal<span class="yellow-surname">Sin Wain</span></span></h3>
                <p class="card-description loading">
                  <span class="personal-info">
                    <span class="info">Word Design</span> <br>
                    POLYTECHNIC UNIVERSTY (MYEIK) <br>
                    Email: <a href="mailto:'nikjaiswal21@gmail.com'">kyal1234@gmail.com</a>
                  </span>
                </p>
                <div class="card-mediaIcons">
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-facebook-f"></i></a>
                  <a href="{% url 'viewprofile' 6 %}" class="loading" target="on_blank"><i><img
                        src="https://raw.githubusercontent.com/pico-india/main-django/main/static/PICO-LOGO-SHORT.png" alt="Pico"></a></i>
                  <a href="#" class="loading" target="on_blank"><i class="fab fa-instagram"></i></a>
                </div>
              </div>
            </div>
          </div>




    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
       
    
    <script src="about.js"></script>
        </body>
    
    </html>