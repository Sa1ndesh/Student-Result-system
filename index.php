<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="IE=7" />

    <link
      rel="shortcut icon"
      href="./assets/logo and favicon/favicon.png"
      type="image/x-icon"
    />

    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.0/css/bootstrap.min.css"
      integrity="sha384-9aIt2nRpC12Uk9gS9baDl411NQApFmC26EwAOH8WgZl5MYYxFfc+NcPb1dKGj7Sk"
      crossorigin="anonymous"
    />

    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
      rel="stylesheet"
    />

    <link
      rel="stylesheet"
      href="https://stackpath.bootstrapcdn.com/font-awesome/4.7.0/css/font-awesome.min.css"
      integrity="sha384-wvfXpqpZZVQGK6TAh5PVlGOfQNHSoD2xbE+QkPxCAFlNEevoEH3Sl0sibVcOQVnN"
      crossorigin="anonymous"
    />

    <link rel="stylesheet" href="./css/navbar.css" />

    <link rel="stylesheet" href="./css/index.css" />

    <link rel="stylesheet" href="./css/footer.css" />

    <title>VSMSRKIT - VTU University | Best College in India - Placements</title>
  </head>

  <body>

    <nav class="navbar navbar-expand-lg" style="background-color: #1545b3 !important;">
      <a class="navbar-brand" href="./index.php">
        <img
          class="logo-one"
          src="assets/logo and favicon/University-Logo.png"
          alt="Navbar logo"
        />
      </a>
      <button
        class="navbar-toggler"
        type="button"
        data-toggle="collapse"
        data-target="#navbarSupportedContent"
        aria-controls="navbarSupportedContent"
        aria-expanded="true"
        aria-label="Toggle navigation"
      >
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a class="nav-link" href="./index.php">Home</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="./service-pages/result-form.php"
              >Result</a
            >
          </li>

          <li class="nav-item">
            <a class="nav-link" href="#about">About Us</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="#contact">Contact Us</a>
          </li>

          <li class="nav-item dropdown">
            <a
              class="nav-link btn btn-primary"
              href="#"
              id="navbarDropdown"
              role="button"
              data-toggle="dropdown"
              aria-haspopup="true"
              aria-expanded="false"
            >
              <span><?php echo (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) ? 'Logout' : 'Login'; ?></span>
            </a>
            <?php if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true): ?>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="./php/logout.php">Logout</a>
              </div>
            <?php else: ?>
              <div class="dropdown-menu" aria-labelledby="navbarDropdown">
                <a class="dropdown-item" href="./service-pages/admin-login.php">As Admin</a>
              </div>
            <?php endif; ?>
          </li>
        </ul>
      </div>
    </nav>

    <div style="padding: 3.4rem;" class="space"></div>

      <div id="carouselExampleIndicators" class="carousel slide" data-ride="carousel">
        <ol class="carousel-indicators">
          <li data-target="#carouselExampleIndicators" data-slide-to="0" class="active"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="1"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="2"></li>
          <li data-target="#carouselExampleIndicators" data-slide-to="3"></li>
        </ol>
        <div class="carousel-inner">
          <div class="carousel-item active">
            <img class="d-block w-100" src="./assets/images/awardnew-scaled-opt.png" alt="First slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="./assets/images/campus-opt.webp" alt="Second slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="./assets/images/main-banner9.png" alt="Third slide">
          </div>
          <div class="carousel-item">
            <img class="d-block w-100" src="./assets/images/main-banner10.png" alt="Fourth slide">
          </div>
        </div>
        <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon" aria-hidden="true"></span>
          <span class="sr-only">Previous</span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
          <span class="carousel-control-next-icon" aria-hidden="true"></span>
          <span class="sr-only">Next</span>
        </a>
      </div>



    <section id="about">
        <h1 class="heading">About Us</h1>

        <h5 class="about-text text-center">
            VSM Institute of Technology, Nipani established in the year 2010. And is offering multi-discipline Undergraduate programmes in First shift and Diploma in Second shift in Engineering field. The institute is approved by All India Council of Technical Education; New Delhi is affiliated to Visvesvaraya Technological University, Belgaum. The Diploma Courses are affiliated to Directorate of Technical Education Bangalore. The institute is situated in well laid out 13.38 acre of land on the outskirts of Nipani town Belgaum district on Jatrat road.

The main building houses, Administrative wing, all class rooms are constructed with par excellence. All the departments have well equipped laboratories with facilities for experiments and studies. The campus has a full-fledged 2 Mbps internet leased line Internet link. The network is supported by various state of the art servers, such as Web, Mail, DNS etc. Seminars, Contests, Short-term courses and continuous Education Programs are conducted regularly for students and staff.

It offers a thorough living and learning experience through its, spacious class rooms, scintillating air conditioned computer labs, latest pedagogy, learned staff, voluminous library, separate hostels for girls and boys, hygienic canteens, banking facility etc. undoubtedly every single stake holder appears to be proud and contended here. This institute is established with vision of empowering rural youth through technical education.
        </h5>
    </section>

    <div class="parallax1">
        <h5 class="about-text-2 text-center">
            VSM Institute of Technology, Nipani established in the year 2010. And is offering multi-discipline Undergraduate programmes in First shift and Diploma in Second shift in Engineering field. The institute is approved by All India Council of Technical Education; New Delhi is affiliated to Visvesvaraya Technological University, Belgaum.
    </div>

  

    <footer id="contact">
      <div class="footer-top">
        <div class="container">
          <div class="row">
            <div class="col-lg-4 col-md-6">
              <a href="./index.php">
                <img
                  class="logo2"
                  src="./assets/logo and favicon/University-Logo.png"
                  alt="logo2"
                />
              </a>
              <p class="content1">
               VSM Institute of Technology, Nipani established in the year 2010. And is offering multi-discipline Undergraduate programmes in First shift and Diploma in Second shift in Engineering field. The institute is approved by All India Council of Technical Education; New Delhi is affiliated to Visvesvaraya Technological University, Belgaum.
                 <br /><br />
                 Our vision is empowering the rural youth through technical education.
              </p>
            </div>

            <div class="col-lg-4 col-md-6">
              <h6 class="content2">CONTACT US</h6>
              <div class="social-icons">
                <a class="icon-link" href="https://www.instagram.com/vsmit_nipani/"
                  ><i class="fa fa-instagram" aria-hidden="true"></i
                ></a>
                <a
                  class="icon-link"
                  href="https://www.facebook.com/vsmit.nipani"
                  ><i class="fa fa-facebook" aria-hidden="true"></i
                ></a>
                <a class="icon-link" href="https://twitter.com/vsmit_nipani/"
                  ><i class="fa fa-twitter" aria-hidden="true"></i
                ></a>
                
                <a
                  class="icon-link"
                  href="https://www.youtube.com/vsmit_campus/"
                  ><i class="fa fa-youtube" aria-hidden="true"></i
                ></a>
              


                <br /><br />
                <p class="contact-details">
                  <i class="fa fa-envelope" aria-hidden="true"></i> &nbsp;
                  <a href="mailto:principalvsmit@gmail.com" style="color:#fff; text-decoration: none;"> principalvsmit@gmail.com</a>
                  <br /><br />
                  <i class="fa fa-phone" aria-hidden="true"></i> &nbsp;
                  08338221391 , 9880217636<br /><br />
                  <i class="fa fa-map-marker" aria-hidden="true"></i> &nbsp;
                  Basava Vidya Nagar, Shripewadi Rd, Nipani, Karnataka 591237
                </p>
              </div>
            </div>

            <div class="col-lg-4 mt-3">
              <h4>VSMSRKIT Nipani</h4>
              <div>
                <a href="https://www.google.com/maps/place/VSM's+Somashekhar+R+Kothiwale+Institute+of+Technology,+Nipani,+Karnataka/@16.4359527,74.382606,17z/data=!3m1!4b1!4m6!3m5!1s0x3bc0f1ea865539fb:0x7eb6cd1585fa4a7e!8m2!3d16.4359527!4d74.3851809!16s%2Fg%2F1tftjnlj?entry=ttu" target="_blank" rel="noopener noreferrer" class="btn btn-primary btn-block" style="padding: 10px; margin: 10px 0;">
                  <i class="fa fa-map-marker"></i> View on Google Maps
                </a>
              </div>
            </div>
          </div>
        </div>

        <div class="footer2">
          VSMSRKIT Nipani&nbsp;&copy;&nbsp;2025 All Rights Reserved.
        </div>
      </div>
    </footer>


    <!-- Optional JavaScript -->
    <!-- jQuery first, then Popper.js, then Bootstrap JS -->
    <script
      src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
      integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"
      integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN"
      crossorigin="anonymous"
    ></script>
    <script
      src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
      integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
      crossorigin="anonymous"
    ></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <script src="./javascript/index.js"></script>
   

  </body>
</html>
