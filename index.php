<?php
session_start();

if (!isset($_SESSION['username'])) {
    $_SESSION['msg'] = "You must log in first";
    header('location: login.php');
    exit();
}
?><!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Index</title>
  <meta content="" name="description">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="assets/img/favicon.png" rel="icon">
  <link href="assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
<!-- Bootstrap Icons CDN -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
</head>

<body class="index-page">
  

  <header id="header" class="header d-flex flex-column justify-content-center">

    <i class="header-toggle d-xl-none bi bi-list"></i>

    <nav id="navmenu" class="navmenu">
      <ul>
          <li><a href="#hero" class="active"><i class="bi bi-house navicon"></i><span>Home</span></a></li>
          <li><a href="#about"><i class="bi bi-person navicon"></i><span>About</span></a></li>
          <li><a href="#resume"><i class="bi bi-file-earmark-text navicon"></i><span>Performance</span></a></li>
          <li><a href="#portfolio"><i class="bi bi-images navicon"></i><span>Corps</span></a></li>
          <li><a href="#services"><i class="bi bi-hdd-stack navicon"></i><span>Bookings and Scheduling</span></a></li>
          <li><a href="#contact"><i class="bi bi-envelope navicon"></i><span>Feedback</span></a></li>

            <li><a href="#" onclick="confirmLogout(event)"><i class="bi bi-box-arrow-right navicon"></i><span>Logout</span></a></li>
        </ul>
  </nav>
  

  </header>

  <main class="main">

    <!-- Hero Section -->
    <section id="hero" class="hero section">

      <img src="assets/img/front.jpg" alt="">

      <div class="container" data-aos="zoom-in">
        <div class="row justify-content-center">
          <div class="col-lg-9">
            <h2>BANDSYNC</h2>
            <h1>Drum, Bugle and Lyre Corps</h1>
            <p>We Are <span class="typed" data-typed-items="The Most Trusted, The Most Lively Team, Hospitable, Extraordinary">The Most Trusted</span><span class="typed-cursor typed-cursor--blink" aria-hidden="true"></span></p>
            
          </div>
        </div>
      </div>

    </section><!-- /Hero Section -->

    <!-- About Section -->
    <section id="about" class="about section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>About</h2>
        <p>BandSync is the leading booking system for drum bugle and lyre corps in Bohol, providing seamless and efficient services for both performers and organizers. Our platform has become the most trusted and widely used solution in the province, making it easier than ever to manage bookings for music ensembles, performances, and events.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4 justify-content-center">
          <div class="col-lg-4">
            <img src="assets/img/logo.png" class="img-fluid" alt="">
          </div>
          <div class="col-lg-8 content">
            <h2>Here, you will know more about the band.</h2>
            <p class="fst-italic py-3">
              The primary goal of BandSync is to revolutionize the booking process for drum bugle and lyre corps in Bohol, providing a centralized, efficient, and user-friendly platform for both performers and event organizers. We aim to streamline the coordination of performances, ensuring that artists and organizers can focus on what truly matters—creating exceptional musical experiences. By continually improving our services, expanding our reach, and fostering a community of talented performers, our goal is to be the go-to platform for booking music ensembles in Bohol, setting a new standard of excellence in the music and events industry.
            </p>
            <div class="row">
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Location:</strong> <span>Magsija, Balilihan, Bohol</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Website:</strong> <span>www.bandsync.com</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Phone:</strong> <span>09266093822</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Destinations:</strong> <span>Across Bohol</span></li>
                </ul>
              </div>
              <div class="col-lg-6">
                <ul>
                  <li><i class="bi bi-chevron-right"></i> <strong>Since:</strong> <span>1930</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Head:</strong> <span>John Doe</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Email:</strong> <span>johndoe@gmail.com</span></li>
                  <li><i class="bi bi-chevron-right"></i> <strong>Status:</strong> <span>Licensed</span></li>
                </ul>
              </div>
            </div>
            <p class="py-3">
              BandSync has become the go-to solution in Bohol for booking drum bugle and lyre corps due to its reliability and ease of use. Our platform ensures that both performers and event organizers can easily schedule, manage, and confirm their bookings, all while ensuring transparency and efficiency. From small gatherings to large-scale performances, BandSync provides the tools you need for a smooth and successful event.
            </p>
          </div>
        </div>

      </div>

    </section><!-- /About Section -->

    <!-- Stats Section -->
    <section id="stats" class="stats section">

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-emoji-smile"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="20" data-purecounter-duration="1" class="purecounter"></span>
              <p>National rank</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-journal-richtext"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="521" data-purecounter-duration="1" class="purecounter"></span>
              <p>Overall Bookings</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-headset"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1" class="purecounter"></span>
              <p>Partnered Schools</p>
            </div>
          </div><!-- End Stats Item -->

          <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
            <i class="bi bi-people"></i>
            <div class="stats-item">
              <span data-purecounter-start="0" data-purecounter-end="15980" data-purecounter-duration="1" class="purecounter"></span>
              <p>Band Members</p>
            </div>
          </div><!-- End Stats Item -->

        </div>

      </div>

    </section><!-- /Stats Section -->

    <!-- Skills Section -->
    <section id="skills" class="skills section">

    <!-- Resume Section -->
    <section id="resume" class="resume section">
      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>PERFORMANCES</h2>
        <p>Top Contributors of our Band</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="row skills-content skills-animation">

          <div class="col-lg-6">

            <div class="progress">
              <span class="skill"><span>Tagbilaran City</span> <i class="val">100%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="100" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div><!-- End Skills Item -->

            <div class="progress">
              <span class="skill"><span>Municipality of Balilihan</span> <i class="val">90%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div><!-- End Skills Item -->

            <div class="progress">
              <span class="skill"><span>Municipality of Corella</span> <i class="val">75%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div><!-- End Skills Item -->

          </div>

          <div class="col-lg-6">

            <div class="progress">
              <span class="skill"><span>Municipality of Tubigon</span> <i class="val">80%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div><!-- End Skills Item -->

            <div class="progress">
              <span class="skill"><span>Municipality of Clarin</span> <i class="val">90%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div><!-- End Skills Item -->

            <div class="progress">
              <span class="skill"><span>Municipality of Loon</span> <i class="val">55%</i></span>
              <div class="progress-bar-wrap">
                <div class="progress-bar" role="progressbar" aria-valuenow="55" aria-valuemin="0" aria-valuemax="100"></div>
              </div>
            </div><!-- End Skills Item -->

          </div>

        </div>

      </div>

    </section><!-- /Skills Section -->


      <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <h2>Testimonials</h2>
        <p>Here are the testimonies from various Municipalities in Bohol.</p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
            {
              "loop": true,
              "speed": 600,
              "autoplay": {
                "delay": 5000
              },
              "slidesPerView": "auto",
              "pagination": {
                "el": ".swiper-pagination",
                "type": "bullets",
                "clickable": true
              }
            }
          </script>
          <div class="swiper-wrapper">

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row gy-4 justify-content-center">
                  <div class="col-lg-6">
                    <div class="testimonial-content">
                      <p>
                        <i class="bi bi-quote quote-icon-left"></i>
                        <span>BandSync made our event in Tagbilaran City truly unforgettable! Booking a drum, lyre, and bugle corps was so easy, and the group we worked with was professional, well-coordinated, and brought an electrifying energy to our parade. The seamless process and clear communication made all the difference. Highly recommended!</span>
                        <i class="bi bi-quote quote-icon-right"></i>
                      </p>
                      <h3>TAGBILARAN CITY</h3>
                      <h4>Mayor Jane Yap</h4>
                      <div class="stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 text-center">
                    <img src="assets/img/testimonials/testimonials-1.jpg" class="img-fluid testimonial-img" alt="">
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row gy-4 justify-content-center">
                  <div class="col-lg-6">
                    <div class="testimonial-content">
                      <p>
                        <i class="bi bi-quote quote-icon-left"></i>
                        <span>We’ve always struggled with organizing performances for our town festival, but BandSync changed that! The drum and bugle corps we booked for our event in Loon was outstanding—on time, well-rehearsed, and brought an amazing presence to our celebration. The platform made everything so smooth and hassle-free.</span>
                        <i class="bi bi-quote quote-icon-right"></i>
                      </p>
                      <h3>LOON</h3>
                      <h4>Mayor Elvi Relampagos</h4>
                      <div class="stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 text-center">
                    <img src="assets/img/testimonials/munloon.jpg" class="img-fluid testimonial-img" alt="">
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row gy-4 justify-content-center">
                  <div class="col-lg-6">
                    <div class="testimonial-content">
                      <p>
                        <i class="bi bi-quote quote-icon-left"></i>
                        <span>The Municipality of Balilihan extends its heartfelt gratitude to Bandsync for bringing organization, excellence, and passion to our local drum, bugle, lyre, and corps. Your support has helped showcase the incredible talent of our youth, making every performance a source of pride for our community. With Bandsync, our musicians have found a platform that elevates their skills and brings joy to our celebrations. Thank you for being a partner in preserving our musical heritage and inspiring the next generation!</span>
                        <i class="bi bi-quote quote-icon-right"></i>
                      </p>
                      <h3>BALILIHAN</h3>
                      <h4>Mayor Trisha Chatto</h4>
                      <div class="stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 text-center">
                    <img src="assets/img/testimonials/testimonials-3.jpg" class="img-fluid testimonial-img" alt="">
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

            <div class="swiper-slide">
              <div class="testimonial-item">
                <div class="row gy-4 justify-content-center">
                  <div class="col-lg-6">
                    <div class="testimonial-content">
                      <p>
                        <i class="bi bi-quote quote-icon-left"></i>
                        <span>The Municipality of Corella sincerely thanks Bandsync for its invaluable support in organizing and uplifting our drum, bugle, lyre, and corps. Your platform has made it easier for our talented youth to shine, bringing discipline, passion, and excellence to every performance. Through your efforts, our town festivals and events have become even more vibrant, uniting our community through the power of music. We appreciate your dedication and look forward to more successful collaborations!</span>
                        <i class="bi bi-quote quote-icon-right"></i>
                      </p>
                      <h3>CORELLA</h3>
                      <h4>Mayor Juan Lim</h4>
                      <div class="stars">
                        <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                      </div>
                    </div>
                  </div>
                  <div class="col-lg-2 text-center">
                    <img src="assets/img/testimonials/testimonials-4.jpg" class="img-fluid testimonial-img" alt="">
                  </div>
                </div>
              </div>
            </div><!-- End testimonial item -->

          </div>
          <div class="swiper-pagination"></div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->


          </div>

        </div>

      </div>

    </section><!-- /Resume Section -->

  <!-- Portfolio Section -->
<section id="portfolio" class="portfolio section">

  <!-- Section Title -->
  <div class="container section-title" data-aos="fade-up">
    <h2>CORPS & PERFORMERS</h2>
    <p>We are consists of 340 performers each town. This symbolizes how united we are across the province.</p>
  </div><!-- End Section Title -->

  <div class="container">

    <div class="isotope-layout" data-default-filter=".filter-app" data-layout="masonry" data-sort="original-order">
    
      <ul class="portfolio-filters isotope-filters" data-aos="fade-up" data-aos-delay="100">
        <li data-filter=".filter-app" class="active">DISTRICT 1</li>
        <li data-filter=".filter-product" class="active">DISTRICT 2</li>
        <li data-filter=".filter-branding" class="active">DISTRICT 3</li>
      </ul><!-- End Portfolio Filters -->
        
      <div class="container section-title" data-aos="fade-up">
    
    </div>
      <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
    
        <!-- District 1 Images -->
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
          <img src="assets/img/district1/Alburquerque, Bohol.jpg" class="img-fluid" alt="District 1 Image 1">
          <div class="portfolio-info">
            <h4>ALBURQUERQUE</h4>
            <p>Alburquerque National High School</p>
          </div>
        </div>
    
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
          <img src="assets/img/district1/Antequera.jpg" class="img-fluid" alt="District 1 Image 2">
          <div class="portfolio-info">
            <h4>ANTEQUERA</h4>
            <p>Christ the King Academy</p>
          </div>
        </div>
    
        <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
          <img src="assets/img/district1/Baclayon.jpg" class="img-fluid" alt="District 1 Image 3">
          <div class="portfolio-info">
            <h4>BACLAYON</h4>
            <p>Immaculada High School</p>
          </div>
        </div>
    
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                    <img src="assets/img/district1/Balilihan.jpg" class="img-fluid" alt="District 1 Image 4">
                    <div class="portfolio-info">
                        <h4>BALILIHAN</h4>
                        <p>Carmel Academy</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                    <img src="assets/img/district1/Calape, Bohol.jpg" class="img-fluid" alt="District 1 Image 5">
                    <div class="portfolio-info">
                        <h4>CALAPE</h4>
                        <p>Calape National High School</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                    <img src="assets/img/district1/Catigbian, Bohol drum corps.jpg" class="img-fluid" alt="District 1 Image 6">
                    <div class="portfolio-info">
                        <h4>CATIGBIAN</h4>
                        <p>Immaculate Conception Academy</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                    <img src="assets/img/district1/Corella, Bohol.jpg" class="img-fluid" alt="District 1 Image 7">
                    <div class="portfolio-info">
                        <h4>CORELLA </h4>
                        <p>Corella National High School</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                    <img src="assets/img/district1/Cortes bohol drum corps.jpg" class="img-fluid" alt="District 1 Image 8">
                    <div class="portfolio-info">
                        <h4>CORTES</h4>
                        <p>Infant King Academy</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-app">
                    <img src="assets/img/district1/loon.jpg" class="img-fluid" alt="District 1 Image 9">
                    <div class="portfolio-info">
                        <h4>LOON</h4>
                        <p>Saint Teresa Academy</p>
                    </div>
                </div>
    
                <!-- District 2 Images -->
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/Bien Unido, Bohol.jpg" class="img-fluid" alt="District 2 Image 1">
                    <div class="portfolio-info">
                        <h4>BIEN UNIDO</h4>
                        <p>Bien Unido National High School</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/Buenavista, Bohol.jpg" class="img-fluid" alt="District 2 Image 2">
                    <div class="portfolio-info">
                        <h4>BUENAVISTA</h4>
                        <p>Buenavista High School</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/Clarin, Bohol drum corps.jpg" class="img-fluid" alt="District 2 Image 3">
                    <div class="portfolio-info">
                        <h4>SAGBAYAN</h4>
                        <p>San Agustin National High School</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/Dagohoy, bohol.jpg" class="img-fluid" alt="District 2 Image 4">
                    <div class="portfolio-info">
                        <h4>DAGOHOY</h4>
                        <p>Dagohoy National High School</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/Danao, Bohol.png" class="img-fluid" alt="District 2 Image 5">
                    <div class="portfolio-info">
                        <h4>Danao</h4>
                        <p>Danao National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/inabanga.png" class="img-fluid" alt="District 2 Image 6">
                    <div class="portfolio-info">
                        <h4>Inabanga</h4>
                        <p>Inabanga High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/PCPG.jpg" class="img-fluid" alt="District 2 Image 7">
                    <div class="portfolio-info">
                        <h4>San Isidro</h4>
                        <p>San Isidro National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/sagbayan.jpg" class="img-fluid" alt="District 2 Image 8">
                    <div class="portfolio-info">
                        <h4>Clarin</h4>
                        <p>San Agustin National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-product">
                    <img src="assets/img/district2/san isidro.jpg" class="img-fluid" alt="District 2 Image 9">
                    <div class="portfolio-info">
                        <h4>Ubay</h4>
                        <p>Ubay National Science High School.</p>
                    </div>
                </div>
    
                <!-- District 3 Images -->
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/Alicia, bohol.jpg" class="img-fluid" alt="District 3 Image 1">
                    <div class="portfolio-info">
                        <h4>Alicia</h4>
                        <p>Alicia Technical Vocational High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/anda.png" class="img-fluid" alt="District 3 Image 2">
                    <div class="portfolio-info">
                        <h4>Anda</h4>
                        <p>Anda National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/batuan.jpg" class="img-fluid" alt="District 3 Image 3">
                    <div class="portfolio-info">
                        <h4>Batuan</h4>
                        <p>Batuan National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/Bilar, Bohol Drum Corps.jpg" class="img-fluid" alt="District 3 Image 4">
                    <div class="portfolio-info">
                        <h4>Bilar</h4>
                        <p>Bilar National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/Candijay, Bohol.jpg" class="img-fluid" alt="District 3 Image 5">
                    <div class="portfolio-info">
                        <h4>Candijay</h4>
                        <p>Candijay National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/Carmen, Bohol.png" class="img-fluid" alt="District 3 Image 6">
                    <div class="portfolio-info">
                        <h4>Carmen</h4>
                        <p>Carmen National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/Duero, Bohol.png" class="img-fluid" alt="District 3 Image 7">
                    <div class="portfolio-info">
                        <h4>Duero</h4>
                        <p>Duero National High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/garcia hernandes.jpg" class="img-fluid" alt="District 3 Image 8">
                    <div class="portfolio-info">
                        <h4>Garcia Hernandez</h4>
                        <p>Garcia Hernandez High School.</p>
                    </div>
                </div>
    
                <div class="col-lg-4 col-md-6 portfolio-item isotope-item filter-branding">
                    <img src="assets/img/district3/Guindulman(parade).jpg" class="img-fluid" alt="District 3 Image 9">
                    <div class="portfolio-info">
                        <h4>Guindulman</h4>
                        <p>Guinacot National High Schoolw                             .</p>
                    </div>
                </div>
    
                    </div><!-- End Portfolio Container -->
    
        </div>
    
    </div><!-- End Container -->
    
        </section>
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Isotope.js -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/isotope/3.0.6/isotope.pkgd.min.js"></script>

<script>
  // Initialize Isotope on the portfolio container
  $(document).ready(function() {
    var $grid = $('.isotope-container').isotope({
      itemSelector: '.portfolio-item',
      layoutMode: 'masonry'
    });

    // Filter items on button click
    $('.portfolio-filters').on('click', 'li', function() {
      var filterValue = $(this).attr('data-filter');
      $grid.isotope({ filter: filterValue });
    });
  });
</script>
    
    
    
    

    <!-- Services Section -->
    <section id="services" class="services section">

      <!-- Section Title -->
      <div class="container section-title" data-aos="fade-up">
        <div class="text-center"> <h2>Services</h2>
        <p>
          At BANDSYNC, we offer a wide range of services designed to bring your event to life. Whether you're planning a wedding, a corporate gathering, or a private party, we provide professional entertainment that perfectly suits your occasion. Our team of experts, including musicians, sound technicians, and event coordinators, work seamlessly together to ensure everything runs smoothly from start to finish.</p>
<h2>
  </h2>
<p>Our talented musicians bring an extensive repertoire of music, covering everything from contemporary hits to classic favorites. Whether you need a lively band for dancing or soothing background music, we have the right ensemble to match the mood and theme of your event. We also offer a variety of performance options, including soloists, duos, or full bands, ensuring that your event is unique and memorable.</p>
<h2>
  
</h2>
<p>At BANDSYNC, we understand that every event is different, which is why we pay close attention to your specific needs and preferences. Our dedicated event coordinators will work with you to customize every detail, ensuring that your vision is brought to life. With our exceptional customer service and commitment to excellence, BANDSYNC guarantees high-quality performances that will elevate your event and leave a lasting impression on your guests.</p>
         </div><!-- End Section Title -->

   <!-- Button to Open the Modal -->
<div class="text-center">
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#contactModal">
    BOOK NOW!!
  </button>
</div>
<!-- Contact Form Modal -->
<div class="modal fade" id="contactModal" tabindex="-1" aria-labelledby="contactModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title" id="contactModalLabel">BOOKING FORM</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <?php if (isset($_SESSION['pending_message'])) : ?>
  <div class="alert">
    <?php
      echo $_SESSION['pending_message'];
      unset($_SESSION['pending_message']);
    ?>
    <br><a href="book.php">Want to book again?</a>
  </div>
<?php endif; ?>
<style>
.alert {
  background-color: rgba(255, 193, 7, 0.9);
  padding: 15px;
  margin: 20px auto;
  border-radius: 8px;
  width: 90%;
  max-width: 500px;
  color: #000;
  font-weight: bold;
  text-align: center;
}
</style>


      <div class="modal-body">
<!-- FORM SECTION -->
<form id="contactForm" method="POST" action="book.php">

  <!-- Full Name -->
  <div class="mb-3">
    <label for="nameInput" class="form-label">Full Name</label>
    <input type="text" class="form-control" id="nameInput" name="full_name" required>
  </div>

  <!-- Contact Number -->
  <div class="mb-3">
    <label for="contactInput" class="form-label">Contact Number</label>
    <input type="text" class="form-control" id="contactInput" name="contact_number" required>
  </div>

  <!-- Email -->
  <div class="mb-3">
    <label for="emailInput" class="form-label">Email Address</label>
    <input type="email" class="form-control" id="emailInput" name="email" required>
  </div>

  <!-- Password -->
  <div class="mb-3">
    <label for="passwordInput" class="form-label">Password</label>
    <input type="password" class="form-control" id="passwordInput" name="password" required>
  </div>

  <!-- Event Name -->
  <div class="mb-3">
    <label for="eventInput" class="form-label">Event Name</label>
    <input type="text" class="form-control" id="eventInput" name="event_name" required>
  </div>

  <!-- Event Date -->
  <div class="mb-3">
    <label for="dateInput" class="form-label">Event Date</label>
    <input type="date" class="form-control" id="dateInput" name="event_date" required>
  </div>

  <!-- Event Time -->
  <div class="mb-3">
    <label for="timeInput" class="form-label">Event Time</label>
    <input type="time" class="form-control" id="timeInput" name="event_time" required>
  </div>

  <!-- Number of Members -->
  <div class="mb-3">
    <label for="membersInput" class="form-label">Number of Members</label>
    <input type="number" class="form-control" id="membersInput" name="members_count" required>
  </div>

  <!-- District -->
  <div class="mb-3">
    <label for="districtSelect" class="form-label">Select District</label>
    <select class="form-select" id="districtSelect" name="district" required>
      <option value="" disabled selected>Select District</option>
      <option value="district1">District 1</option>
      <option value="district2">District 2</option>
      <option value="district3">District 3</option>
    </select>
  </div>

  <!-- Municipality -->
  <div class="mb-3">
    <label for="municipalitySelect" class="form-label">Select Municipality</label>
    <select class="form-select" id="municipalitySelect" name="municipality" required>
      <option value="" disabled selected>Select Municipality</option>
    </select>
  </div>

  <!-- Terms and Conditions -->
  <div class="mb-3 form-check">
    <input type="checkbox" class="form-check-input" id="check1" name="terms_agree" required>
    <label class="form-check-label" for="check1">I agree to the terms and conditions</label>
  </div>

  <!-- Submit Button -->
  <button type="submit" class="btn btn-primary">Submit Booking</button>
</form>

<!-- CONFIRMATION SECTION -->
<div id="confirmationSection" style="display: none;">
  <div class="alert alert-info mt-3">
    <h6>Review Your Information</h6>
    <ul id="confirmationList" class="mb-0"></ul>
  </div>

  <!-- Payment Status -->
  <div class="alert alert-warning"><strong>Status:</strong> Pending Payment</div>

  <div class="d-flex justify-content-between mt-3">
    <button class="btn btn-secondary" id="editBtn">Back to Edit</button>
    <button class="btn btn-success" id="confirmBtn">Confirm and Submit</button>
  </div>
</div>

<!-- Final Success Message -->
<div id="finalSuccess" class="alert alert-success mt-3" style="display: none;">
  <strong>Thank you!</strong> Your information has been confirmed and is now pending payment.
</div>

<!-- Optional Modal Footer -->
<div class="modal-footer">
  <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Okay</button>
</div>

<!-- JavaScript Logic -->
<script>
  const form = document.getElementById('contactForm');
  const confirmationSection = document.getElementById('confirmationSection');
  const confirmationList = document.getElementById('confirmationList');
  const editBtn = document.getElementById('editBtn');
  const confirmBtn = document.getElementById('confirmBtn');
  const finalSuccess = document.getElementById('finalSuccess');

  form.addEventListener('submit', function(event) {
    event.preventDefault();

    const data = {
      name: document.getElementById('nameInput').value,
      contact: document.getElementById('contactInput').value,
      event: document.getElementById('eventInput').value,
      date: document.getElementById('dateInput').value,
      time: document.getElementById('timeInput').value,
      members: document.getElementById('membersInput').value,
      email: document.getElementById('emailInput').value,
      district: document.getElementById('districtSelect').value,
      municipality: document.getElementById('municipalitySelect').value
    };

    confirmationList.innerHTML = `
      <li><strong>Full Name:</strong> ${data.name}</li>
      <li><strong>Contact:</strong> ${data.contact}</li>
      <li><strong>Event:</strong> ${data.event}</li>
      <li><strong>Date:</strong> ${data.date}</li>
      <li><strong>Time:</strong> ${data.time}</li>
      <li><strong>Members:</strong> ${data.members}</li>
      <li><strong>Email:</strong> ${data.email}</li>
      <li><strong>District:</strong> ${data.district}</li>
      <li><strong>Municipality:</strong> ${data.municipality}</li>
    `;

    form.style.display = 'none';
    confirmationSection.style.display = 'block';
  });

  editBtn.addEventListener('click', () => {
    form.style.display = 'block';
    confirmationSection.style.display = 'none';
  });

  confirmBtn.addEventListener('click', () => {
    confirmationSection.style.display = 'none';
    finalSuccess.style.display = 'block';
  });

  // Dynamic Municipality Population
  document.getElementById('districtSelect').addEventListener('change', function () {
    const district = this.value;
    const municipalitySelect = document.getElementById('municipalitySelect');

    const options = {
      district1: ['Alburquerque', 'Antequera', 'Baclayon', 'Balilihan', 'Calape', 'Catigbian', 'Corella', 'Cortes', 'Loon'],
      district2: ['Bien Unido', 'Buenavista', 'Clarin', 'Dagohoy', 'Danao', 'Inabanga', 'PCPG', 'Sagbayan', 'San Isidro'],
      district3: ['Alicia', 'Anda', 'Batuan', 'Bilar', 'Candijay', 'Carmen', 'Dimiao', 'Duero', 'Garcia Hernandez']
    };

    municipalitySelect.innerHTML = '<option value="" disabled selected>Select Municipality</option>';

    if (options[district]) {
      options[district].forEach(function (municipality) {
        const opt = document.createElement('option');
        opt.value = municipality;
        opt.textContent = municipality;
        municipalitySelect.appendChild(opt);
      });
    }
  });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  <!-- Payment Section -->
<section id="payment" class="payment section py-5" style="background-color:rgb(37, 154, 201);">
  <div class="container" data-aos="fade-up">

    <!-- Logo -->
    <div class="text-center mb-4">
      <img src="assets/img/your-logo.png" alt="Site Logo" width="120" class="img-fluid">
    </div>

    <!-- Title and Description -->
    <div class="section-title text-center">
      <h2>Payment</h2>
      <p>Select a payment method by clicking a card below.</p>
    </div>

    <!-- Payment Form -->
    <form id="paymentForm" class="bg-white p-4 rounded shadow text-center">

      <!-- Payment Method Cards -->
      <div class="row g-3 justify-content-center mb-4">
        <!-- GCash Card -->
        <div class="col-md-3">
          <div class="card payment-card" data-method="gcash">
            <div class="card-body">
              <img src="assets/img/gcash-logo.png" alt="GCash" width="80" class="mb-2">
              <h5 class="card-title">GCash</h5>
            </div>
          </div>
        </div>

        <!-- PayMaya Card -->
        <div class="col-md-3">
          <div class="card payment-card" data-method="paymaya">
            <div class="card-body">
              <img src="assets/img/paymaya-logo.png" alt="PayMaya" width="80" class="mb-2">
              <h5 class="card-title">PayMaya</h5>
            </div>
          </div>
        </div>

        <!-- Cash Card -->
        <div class="col-md-3">
          <div class="card payment-card" data-method="cash">
            <div class="card-body">
              <img src="assets/img/cash-icon.png" alt="Cash on Hand" width="80" class="mb-2">
              <h5 class="card-title">Cash on Hand</h5>
            </div>
          </div>
        </div>
      </div>

      <!-- Hidden Input to Store Selected Method -->
      <input type="hidden" id="paymentMethod" name="paymentMethod" required>

      <!-- Payment Amount Field (Smaller Form) -->
      <div class="mb-3" id="paymentAmountField" style="display: none;">
        <label for="paymentAmount" class="form-label">Enter Payment Amount:</label>
        <input type="number" class="form-control form-control-sm" id="paymentAmount" placeholder="Enter amount, if Cash On Hand, input 0!" required>
      </div>

      <!-- Submit Button -->
      <button type="button" class="btn btn-primary px-5 mt-3" style="display: none;" id="submitPaymentButton">Proceed</button>

    </form>

    <!-- Success Message (Hidden Initially) -->
    <div id="paymentSuccess" class="alert alert-success mt-3" style="display: none;">
        <strong>Success!</strong> Your payment has been submitted.
    </div>

  </div>
</section>

<!-- Confirmation Modal -->
<div class="modal fade" id="paymentConfirmationModal" tabindex="-1" aria-labelledby="paymentConfirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="paymentConfirmationModalLabel">Payment Confirmation</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="alert alert-info mt-3">
          <h6>Review Your Payment Information</h6>
          <ul id="confirmationList" class="mb-0">
            <!-- Payment details will be dynamically filled here -->
          </ul>
        </div>

        <div class="alert alert-warning"><strong>Status:</strong> Pending Payment</div>

        <div class="d-flex justify-content-between">
          <button class="btn btn-secondary" id="editBtn">Back to Edit</button>
          <button class="btn btn-success" id="confirmBtn">Confirm and Submit</button>
          <div class="d-flex justify-content-between mt-3">
  <button class="btn btn-secondary" id="editBtn">Back to Edit</button>
  
  <!-- Proceed to Payment Button -->
  <button class="btn btn-success d-flex align-items-center gap-2" id="proceedToPaymentBtn">
    <img src="assets/img/payment-icon.png" alt="Payment Logo" style="width: 24px; height: 24px; object-fit: contain;">
    Proceed to Payment
  </button>
</div>

        </div>
        
      </div>
    </div>
  </div>
</div>

<!-- Success Message for Final Confirmation -->
<div id="finalSuccess" class="alert alert-success mt-3" style="display: none;">
  <strong>Thank you!</strong> Your payment has been confirmed and is now pending processing.
</div>
<script>
  document.addEventListener("DOMContentLoaded", function () {
    const paymentMethod = document.getElementById("paymentMethod");
    const paymentAmountField = document.getElementById("paymentAmountField");
    const submitButton = document.getElementById("submitPaymentButton");
    const paymentAmount = document.getElementById("paymentAmount");
    const confirmationList = document.getElementById("confirmationList");
    const paymentForm = document.getElementById("paymentForm");
    const paymentConfirmationModal = new bootstrap.Modal(document.getElementById('paymentConfirmationModal'));
    const finalSuccess = document.getElementById("finalSuccess");

// Proceed to Payment button logic
const proceedToPaymentBtn = document.getElementById('proceedToPaymentBtn');
const paymentSection = document.getElementById('payment');

proceedToPaymentBtn.addEventListener('click', () => {
  // Hide current sections
  confirmationSection.style.display = 'none';
  finalSuccess.style.display = 'none';

  // Scroll to payment section
  paymentSection.scrollIntoView({ behavior: 'smooth' });
});

    // Show/Hide payment form based on selected method
    document.querySelectorAll('.payment-card').forEach(card => {
      card.addEventListener('click', function () {
        document.querySelectorAll('.payment-card').forEach(c => {
          c.classList.remove('selected');
          c.style.transform = 'scale(1)';
        });

        this.classList.add('selected');
        this.style.transform = 'scale(1.1)';

        paymentMethod.value = this.dataset.method;
        paymentAmountField.style.display = 'block';
        submitButton.style.display = 'inline-block';
      });
    });

    // Show confirmation modal on proceed
    submitButton.addEventListener("click", function () {
      confirmationList.innerHTML = `
        <li><strong>Payment Method:</strong> ${paymentMethod.value}</li>
        <li><strong>Amount:</strong> ${paymentAmount.value}</li>
      `;
      paymentConfirmationModal.show();
    });

    // Confirm and show SMS message
    document.getElementById("confirmBtn").addEventListener("click", function () {
      paymentConfirmationModal.hide();

      setTimeout(() => {
        Swal.fire({
          icon: 'success',
          title: 'Booking Submitted!',
          text: 'We will contact you via SMS once your booking is approved.',
          confirmButtonText: 'Okay'
        }).then(() => {
          finalSuccess.style.display = "block";
          paymentForm.reset();
          document.querySelectorAll('.payment-card').forEach(c => {
            c.classList.remove('selected');
            c.style.transform = 'scale(1)';
          });
          paymentAmountField.style.display = 'none';
          submitButton.style.display = 'none';
          setTimeout(() => {
            finalSuccess.style.display = "none";
          }, 3000);
        });
      }, 500);
    });

    // Back to edit
    document.getElementById("editBtn").addEventListener("click", function () {
      paymentConfirmationModal.hide();
    });
  });
</script>


<style>
  .payment-card {
    cursor: pointer;
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    border: 2px solid transparent;
  }

  .payment-card:hover {
    transform: scale(1.05);
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
  }

  .payment-card.selected {
    border: 2px solid #007bff;
    background-color: #eaf4ff;
  }
</style>

<script>
  function confirmLogout(event) {
    event.preventDefault(); // Prevent the link from navigating immediately
    const confirmBox = confirm("Are you sure you want to log out?");
    if (confirmBox) {
      window.location.href = "logout.php";
    }
  }
</script>

     </div>
     </div>
     </div>
     </div>
     </div>
     
 <!-- Contact Section -->
 <section id="contact" class="contact section">
  <h6 class="text-center">Are you a Boholano Band Manager?</h6>
  <h4 class="text-center" >REGISTER NOW!</h4>
  <h4>       </h4>
      <div class="container" data-aos="fade" data-aos-delay="100">

        <div class="row gy-4">

          <div class="col-lg-4">
            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p>Magsija, Balilihan, Bohol</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p>0987 987 9064</p>
              </div>
            </div><!-- End Info Item -->

            <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p>bandsync.com</p>
              </div>
            </div><!-- End Info Item -->

          </div>
          <div class="col-lg-8 mx-auto">
            <form id="contactForm" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                <div class="row gy-4">
        
                    <!-- Name Input -->
                    <div class="col-md-6 mx-auto">
                        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
                    </div>
        
                    <!-- Email Input -->
                    <div class="col-md-6 mx-auto">
                        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
                    </div>
        
                    <!-- Subject Input -->
                    <div class="col-md-12 mx-auto">
                        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
                    </div>
        
                    <!-- Comment Textarea -->
                    <div class="form-floating col-md-12 mx-auto">
                        <textarea class="form-control" placeholder="Leave a comment here" id="floatingTextarea" name="message" required></textarea>
                        <label for="floatingTextarea"> </label>
                    </div>
        
                    <!-- Submit Button -->
                    <div class="col-md-12 text-center">
                        <button type="submit" class="btn btn-primary mt-3">Submit</button>
                    </div>
        
                    <!-- Error and Success Messages -->
                    <div id="errorMessage" class="alert alert-danger mt-3" style="display: none;">
                        <strong>Error!</strong> Please fill out all fields.
                    </div>
        
                    <div id="successMessage" class="alert alert-success mt-3" style="display: none;">
                        <strong>Thank you!</strong> Your message has been submitted successfully.
                    </div>
                </div>
            </form>
        </div>
        
        <!-- JavaScript for validation -->
        <script>
            // Handle form submission
            document.getElementById('contactForm').addEventListener('submit', function(e) {
                e.preventDefault(); // Prevent form from refreshing the page
        
                // Get all the input fields and check if any of them are empty
                var formFields = document.querySelectorAll('#contactForm input, #contactForm textarea');
                var isValid = true;
        
                formFields.forEach(function(field) {
                    if (!field.value.trim()) {
                        isValid = false;
                    }
                });
        
                // Show appropriate message
                if (isValid) {
                    // Show success message
                    document.getElementById('successMessage').style.display = 'block';
                    document.getElementById('errorMessage').style.display = 'none';
        
                    // Optionally, you can reset the form after successful submission
                    document.getElementById('contactForm').reset();
                } else {
                    // Show error message
                    document.getElementById('errorMessage').style.display = 'block';
                    document.getElementById('successMessage').style.display = 'none';
                }
            });
        </script>
        
      </div>
      </div></section></div></section></main>


  <footer id="footer" class="footer position-relative light-background">
    <div class="container">
      <h3 class="sitename">THANK YOU FOR VISITING BANDSYNC</h3>
      <p>May God Bless You!</p>
      <div class="social-links d-flex justify-content-center">
        <a href=""><i class="bi bi-twitter-x"></i></a>
        <a href=""><i class="bi bi-facebook"></i></a>
        <a href=""><i class="bi bi-instagram"></i></a>
        <a href=""><i class="bi bi-skype"></i></a>
        <a href=""><i class="bi bi-linkedin"></i></a>
      </div>
      <div class="container">
        <div class="copyright">
          <span>Copyright</span> <strong class="px-1 sitename">Group 7</strong> 
          <h1><span>All Rights Reserved</span></h1>
        </div>
        <div class="credits">
          <!-- All the links in the footer should remain intact. -->
          <!-- You can delete the links only if you've purchased the pro version. -->
          <!-- Licensing information: https://bootstrapmade.com/license/ -->
          <!-- Purchase the pro version with working PHP/AJAX contact form: [buy-url] -->
         
        </div>
      </div>
    </div>
  </footer>

  <!-- Scroll Top -->
  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <!-- Preloader -->
  <div id="preloader"></div>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/typed.js/typed.umd.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/waypoints/noframework.waypoints.js"></script>
  <script src="assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <script>
  document.querySelectorAll('.payment-card').forEach(card => {
    card.addEventListener('click', function () {
      // Remove previous selections
      document.querySelectorAll('.payment-card').forEach(c => c.classList.remove('selected'));

      // Add selection
      this.classList.add('selected');

      // Set value in hidden input
      document.getElementById('paymentMethod').value = this.dataset.method;
    });
  });

  // Optional: Prevent submission if no method is selected
  document.getElementById('paymentForm').addEventListener('submit', function (e) {
    if (!document.getElementById('paymentMethod').value) {
      e.preventDefault();
      alert('Please select a payment method.');
    }
  });
</script>
<!-- SMS Confirmation Modal -->
 <!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<div class="modal fade" id="smsConfirmationModal" tabindex="-1" aria-labelledby="smsConfirmationModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title" id="smsConfirmationModalLabel">Booking Notice</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p>We will contact you via SMS when the booking is approved.</p>
      </div>
      <div class="modal-footer justify-content-center">
        <button type="button" class="btn btn-primary" id="smsOkayBtn">Okay</button>
      </div>
    </div>
  </div>
</div>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>