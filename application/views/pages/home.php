<!DOCTYPE html>
<html lang="en" data-wf-page="5f775d9aa6e41d02fdcb27b1">

<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ikris Pharma Network | Supplier and Distributor | International Pharmaceutical Wholesale</title>
  <meta name="description" content="Ikris Pharma Network is a leading Indian company specializing in Named Patient Medicine Supply. We provide global access to life-saving medicines for Indian patients with rare or critical needs.">
  <link rel="stylesheet" href="<?= base_url(); ?>assets/scss/home.css">

  <!-- End Google Tag Manager -->
  <script>
    // Validate reCAPTCHA before form submission
    function validateCaptcha() {
      const response = grecaptcha.getResponse();
      if (response.length === 0) {
        alert("Please verify you are not a robot.");
        return false;
      }
      return true;
    }
  </script>
</head>

<body>
  <section class="hero">
    <div class="hero-left">
      <h1>The Biggest Indian Company for Named Patient Medicine Supply</h1>
      <p>
        We specialize in delivering life-saving medicines through our trusted Named Patient Medicine Supply service, ensuring timely global access for Indian patients with rare or critical needs.
      </p>
      <a href="<?= site_url('get-quote'); ?>" class="btn">Get a Quote</a>
      <a href="<?= site_url('services'); ?>" class="btn-outline">View All Services</a>
    </div>

    <div class="hero-right">
      <!-- NOTE: this uses the CSS .slider_1 rules -->
      <div class="slider_1">
        <img src="<?= base_url(); ?>assets/uploads/partners_image/1211701060354_Mask-Group-28.png" class="slide active" alt="slide 1">
        <img src="<?= base_url(); ?>assets/img/support.png" class="slide" alt="slide 2">
        <img src="<?= base_url(); ?>assets/img/top-img.jpeg" class="slide" alt="slide 3">
      </div>
    </div>
  </section>

  <!-- TRACKING -->
  <section class="tracking-section">
    <div class="tracking-box">
      <input type="text" placeholder="Enter your Tracking ID Number">
      <a href="<?= site_url('services'); ?>" class="track-btn">Track Now</a>
    </div>
  </section>

  <!-- GLOBAL / ABOUT -->
  <section class="global_section wow fadeInUp">
    <div class="container-1">
      <div class="row align-items-center">

        <!-- LEFT CONTENT -->
        <div class="col-lg-6">
          <div class="about-content">

            <div class="section-title text-left style1">
              <h2>Named Patient Programs <br> (NPPs)</h2>
              <p>Ikris Pharma Network is a leading Indian company in the field of Named Patient Programs (NPPs). We help patients and healthcare providers access life-saving therapies not yet available in the Indian market.</p>
            </div>

            <div class="helpline-content">
              <div class="row pt-60">

                <div class="col-sm-6">
                  <div class="helpline-number">
                    <div class="number-icon">
                      <img src="<?= base_url(); ?>assets/img/globe-outline.svg">
                    </div>
                    <div class="number-text">
                      <h3>Over 10+ Years</h3>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="helpline-number">
                    <div class="number-icon">
                      <img src="<?= base_url(); ?>assets/img/fitness-outline.svg">
                    </div>
                    <div class="number-text">
                      <h3>10,000+ Patients</h3>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="helpline-number">
                    <div class="number-icon">
                      <img src="<?= base_url(); ?>assets/img/business-outline.svg">
                    </div>
                    <div class="number-text">
                      <h3>EU-GDP Certified Warehouse</h3>
                    </div>
                  </div>
                </div>

                <div class="col-sm-6">
                  <div class="helpline-number">
                    <div class="number-icon">
                      <img src="<?= base_url(); ?>assets/img/medical-outline.svg">
                    </div>
                    <div class="number-text">
                      <h3>1.5M+ Product Lines</h3>
                    </div>
                  </div>
                </div>

              </div>

              <button class="npp-btn">Learn more →</button>
            </div>

          </div>
        </div>

        <!-- RIGHT VIDEO -->
        <div class="col-lg-6">
          <div class="globe-video-container">
            <video loop muted autoplay class="global-video-1" src="<?= base_url(); ?>assets/img/Ikris-Global-Presence-Section.mp4"></video>
          </div>
        </div>

      </div>
    </div>
  </section>


  <!-- CATEGORIES -->
  <section class="category-section">
    <h2>Find Medicines by Category,<br>Made Simple for You</h2>
    <p>Helping patients and doctors connect with the right therapies</p>

    <div class="category-grid">
      <?php
      $categories = [
        "ONCOLOGY",
        "HEMATOLOGY",
        "NEUROLOGY",
        "IMMUNOLOGY",
        "NEPHROLOGY",
        "GASTROENTEROLOGY",
        "CARDIOLOGY",
        "RARE DISEASE"
      ];
      foreach ($categories as $cat):
      ?>
        <div class="category-card">
          <div class="cat-img"></div>
          <h4><?= $cat ?></h4>
          <a href="#">Read more →</a>
        </div>
      <?php endforeach; ?>
    </div>
  </section>

  <section class="category-section-1">
    <h2>India’s Leading Platform for <br> Named Patient Medicine Access</h2>
    <p>Providing structured product categories with safe, compliant, and reliable global access</p>

    <div class="product-slider">
      <button class="slider-btn prev">←</button>
      <button class="slider-btn next">→</button>
    </div>

    <div class="category-grid">
      <?php
      $categories = [
        "Kinerent",
        "Retevmo",
        "Elunate",
        "Lysodren"
      ];

      foreach ($categories as $cat): ?>
        <div class="category-card">
          <div class="cat-img"></div>
          <h4><?= $cat ?></h4>
          <a href="#">Read more →</a>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="center-btn">
      <button class="view-btn"><a href="<?= site_url('services'); ?>">View Product List ➜</a></button>
    </div>
  </section>

  <section class="named-patient-section">
    <div class="container grid">
      <div class="left-image">
        <img src="<?= base_url(); ?>assets/img/Group-38.png" alt="">
      </div>

      <div class="right-content">
        <h2>Reliable Named Patient Services for Global Medicine Access</h2>
        <p>Our Named Patient Services help doctors and patients access medicines not locally available. With global connections, regulatory compliance, and patient-focused support, we provide a safe, structured, and transparent pathway for essential treatments.</p>

        <div class="helpline-content">
          <div class="row pt-60">
            <div class="col-sm-6">
              <div class="helpline-number">
                <div class="number-icon">
                  <img src="<?= base_url(); ?>assets/img/globe-outline.svg" alt="Countries Served">
                </div>
                <div class="number-text">
                  <h3>Hassle-Free Import</h3>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="helpline-number">
                <div class="number-icon">
                  <img src="<?= base_url(); ?>assets/img/fitness-outline.svg" alt="Patients Served">
                </div>
                <div class="number-text">
                  <h3>Access Global Medicines</h3>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="helpline-number">
                <div class="number-icon">
                  <img src="<?= base_url(); ?>assets/img/business-outline.svg" alt="Year In Business">
                </div>
                <div class="number-text">
                  <h3>Trusted Patient Support</h3>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="helpline-number">
                <div class="number-icon">
                  <img src="<?= base_url(); ?>assets/img/medical-outline.svg" alt="Medicines">
                </div>
                <div class="number-text">
                  <h3>Regulatory-Compliant Supply</h3>
                </div>
              </div>
            </div>
          </div>
        </div>
        <a class="learn-more" href="#">Learn more ➜</a>
      </div>
    </div>
  </section>

  <!-- ========== Trusted Expertise Section ========== -->
  <section class="expertise-section">
    <div class="container">
      <h2>Trusted Expertise in Global<br>Medicine Access and Support</h2>
      <p>Providing compliant access, reliable logistics, and dedicated support for patient needs</p>

      <div class="stats-row">
        <div class="stat-box">
          <h3><strong>10+</strong></h3>
          <span>Years of Expertise</span>
        </div>
        <div class="stat-box">
          <h3><strong>15,000+</strong></h3>
          <span>Patients Served</span>
        </div>
        <div class="stat-box">
          <h3><strong>1.5 Million+</strong></h3>
          <span>Product Lines</span>
        </div>
        <div class="stat-box">
          <h3><strong>24/7</strong></h3>
          <span>Temperature Monitoring</span>
        </div>
      </div>

      <div class="stats-row">
        <div class="stat-box">
          <h3><strong>2+</strong></h3>
          <span>EU-GDP Certified<br>Warehouses</span>
        </div>
      </div>

      <div class="center-btn">
        <a class="btn-outline" href="#">Learn more ➜</a>
      </div>
    </div>
  </section>




  <!-- ========== Latest News Section ========== -->
  <section class="news-section">
    <div class="container">
      <h2>Latest News and Updates</h2>
      <p>Stay informed with our recent developments, insights, and announcements</p>

      <div class="news-grid">
        <div class="news-left">
          <img src="<?= base_url(); ?>assets/img/support.png" alt="">
          <h4>Extensive-Stage Small Cell Lung Cancer (ES-SCLC):</h4>
          <p>Small-cell lung cancer (SCLC) makes up 10 to 15% of lung cancer cases. SCLC</p>
          <a href="#">Read more ➜</a>
        </div>

        <div class="news-right">
          <div class="news-item">
            <h4>Advanced Systemic Mastocytosis (AdvSM):</h4>
            <p>Advanced Systemic Mastocytosis (AdvSM) is classified as a rare and aggressive</p>
            <a href="#">Read more ➜</a>
          </div>

          <div class="news-item">
            <h4>How is Ayvakyt (avapritinib) Effective in PDGFRA GIST Treatment</h4>
            <p>Avapritinib, supplied under the brand name Ayvakyt, is a prescription medicine used to treat</p>
            <a href="#">Read more ➜</a>
          </div>
        </div>
      </div>

      <div class="center-btn">
        <a class="btn-outline" href="#">Learn more ➜</a>
      </div>
    </div>
  </section>

  <section class="expertise-section-1">
    <div class="container">
      <h2>Seamless Global Medicine <br>Access Journey</h2>
      <p>Experience a smooth, transparent, and reliable process ensuring patients receive vital medicines securely across borders</p>
    </div>
  </section>

  <section class="step-process">
    <div class="steps-wrapper">

      <div class="step-box">
        <div class="step-number"><strong>01</strong></div>
        <h4>Search & Request</h4>
        <p>Patient/doctor searches for the medicine and submits a query.</p>
      </div>

      <div class="step-box">
        <div class="step-number"><strong>02</strong></div>
        <h4>Expert Review</h4>
        <p>Our pharma experts verify availability and eligibility.</p>
      </div>

      <div class="step-box">
        <div class="step-number"><strong>03</strong></div>
        <h4>Quote Provided</h4>
        <p>We share transparent pricing & delivery timelines.</p>
      </div>

      <div class="step-box">
        <div class="step-number"><strong>04</strong></div>
        <h4>Legal Documentation</h4>
        <p>Patient/doctor submits required prescription and approvals.</p>
      </div>

      <div class="step-box">
        <div class="step-number"><strong>05</strong></div>
        <h4>Import & Cold Chain</h4>
        <p>Medicine is imported under strict EUA/EXP logistics.</p>
      </div>

      <div class="step-box">
        <div class="step-number"><strong>06</strong></div>
        <h4>Safe Delivery</h4>
        <p>Medicine delivered to the patient’s doorstep securely.</p>
      </div>

    </div>
  </section>

  <section class="contact-faq-section">
    <div class="container-2">

      <!-- LEFT SIDE FORM -->
      <div class="contact-form">
        <h2>Get in Touch With Us</h2>
        <p>Have questions about access or support?<br> Fill the form below</p>

        <form>
          <input type="text" placeholder="Full Name">
          <input type="text" placeholder="Phone Number">
          <input type="email" placeholder="Email">
          <textarea placeholder="Message"></textarea>
          <button type="submit">Submit Enquiry</button>
        </form>
      </div>

      <!-- RIGHT SIDE FAQ -->
      <div class="faq-section">
        <h2>Frequently Asked<br> Questions</h2>
        <p>We address common concerns on patient support, safe cold-chain handling, medicine access, and regulatory compliance in India.</p>

        <div class="faq">
          <input type="checkbox" id="faq1">
          <label for="faq1">How do we support patients?</label>
          <div class="answer">
            <p>We provide guidance, logistical support, documentation assistance and more.</p>
          </div>
        </div>

        <div class="faq">
          <input type="checkbox" id="faq2">
          <label for="faq2">How is cold-chain maintained?</label>
          <div class="answer">
            <p>Medicines are shipped under monitored temperature-controlled packaging.</p>
          </div>
        </div>

        <div class="faq">
          <input type="checkbox" id="faq3">
          <label for="faq3">What is medicine delivery time?</label>
          <div class="answer">
            <p>Delivery typically takes 7-15 days depending on documentation and logistics.</p>
          </div>
        </div>

        <div class="faq">
          <input type="checkbox" id="faq4">
          <label for="faq4">Is import process legal in India?</label>
          <div class="answer">
            <p>Yes, importing unapproved medicines is legal for personal use with doctor prescription under CDSCO rules.</p>
          </div>
        </div>

      </div>
    </div>
  </section>
  <!-- ========== News & Updates Section ========== -->
  <?php $this->load->view('home/newsupdates'); ?>
  <?php $this->load->view('home/Category_home'); ?>

  <section class="news-section">
    <div class="container">
      <h2>News, Articles and Resources</h2>
      <p>Read our blogs covering health, access, and updates</p>

      <div class="news-grid">
        <div class="news-left">
          <img src="<?= base_url(); ?>assets/img/top-img.jpeg" alt="">
          <h4>First Generic GLP-1 Injection to Treat Type</h4>
          <p>Roughly, more than 537 million adults (20 to 79 years) were living with diabetes in 2021</p>
          <a href="#">Read more ➜</a>
        </div>

        <div class="news-right">
          <div class="news-item">
            <h4>We're Heading to ESMO Congress 2025 in Berlin</h4>
            <p>We're pleased to confirm our participation at the ESMO Congress 2025 in Berlin, Germany</p>
            <a href="#">Read more ➜</a>
          </div>

          <div class="news-item">
            <h4>Takeda's Qdenga Vaccine: A Breakthrough in Dengue</h4>
            <p>AWhat is Qdenga, and how does it work? Takeda developed Qdenga as a tetravalent</p>
            <a href="#">Read more ➜</a>
          </div>
        </div>
      </div>

      <div class="center-btn">
        <a class="btn-outline" href="#">Learn more ➜</a>
      </div>
    </div>
  </section>

  <section class="expertise-section-3">
    <h2>"Transforming lives through medicine,<br>&nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;bringing hope and health to every patient."</h2>
  </section>


  <script src="<?= base_url(); ?>assets/js/jquery.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/jquery-ui.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/bootstrap.bundle.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/form-validator.min.js"></script>
  <script src="<?= base_url(); ?>assets/js/contact-form-script.js"></script>
  <script src="<?= base_url(); ?>assets/js/swiper-min.js"></script>
  <script src="<?= base_url(); ?>assets/js/jquery-magnific-popup.js"></script>
  <script src="<?= base_url(); ?>assets/js/countdown.js"></script>
  <script src="<?= base_url(); ?>assets/js/main.js"></script>
  <script src="<?= base_url(); ?>assets/js/script.js"></script>
  <!-- jQuery JS -->
  <script src="<?= base_url(); ?>assets/js/news1.js"></script>
  <script src="<?= base_url(); ?>assets/js/news2.js"></script>
  <script src="<?= base_url(); ?>assets/js/news_3.js"></script>
  <script src="<?= base_url(); ?>assets/js/wow.min.js"></script>
  <script>
    new WOW().init();
  </script>
  <!-- Main JS -->
  <!-- partial -->
  <script src="<?= base_url(); ?>assets/js/countryList.js"></script>
  <script src="<?= base_url(); ?>assets/js/customeSelect.js"></script>
  <script src='<?= base_url(); ?>assets/js/owl.carousel.min.js'></script>
  <!-- Cursor follow mover-->
  <script src="<?= base_url(); ?>assets/js/cursor-animation.js"></script>
  <!-- parallax -->
  <script src="<?= base_url(); ?>assets/js/TweenMax.min.js"></script>
  <script>
    $(document).ready(function() {
      var track = document.getElementById('track');
      var controlBtn = document.getElementById('play-pause');

      function playAudio() {
        track.play();
        controlBtn.className = "pause";
        controlBtn.innerHTML = '<i class="ri-volume-up-line"> </i>';
      }

      function pauseAudio() {
        track.pause();
        controlBtn.className = "play";
        controlBtn.innerHTML = '<i class="ri-volume-mute-line"> </i>';
      }

      function togglePlayPause() {
        if (track.paused) {
          playAudio();
        } else {
          pauseAudio();
        }
      }
      // Play audio when the website opens
      playAudio();
      // Listen for user clicks to control audio playback
      controlBtn.addEventListener("click", togglePlayPause);
    });
  </script>
  <script>
    window.onload = function() {
      var track = document.getElementById('track');
      if (track) {
        track.play();
      }
    };
  </script>
  <script src="<?= base_url(); ?>assets/npm/sweetalert2%4011"></script>
  <!---------------- Toaster ------------------->
  <script type="text/javascript" src="<?= base_url(); ?>assets/ajax/libs/toastr.js/latest/toastr.min.js"></script>
  <script></script>
  <script src="<?= base_url(); ?>assets/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script>
    function rotate() {
      const cards = $('.card2');
      const firstCard = cards.first();
      firstCard.fadeOut(300, 'linear', function() {
        $(this).appendTo('.timeline-slider-container').hide().fadeIn(300, 'linear');
      });
      // Add zoom-in effect
      firstCard.css('transform', 'scale(1.05)');
      setTimeout(function() {
        firstCard.css('transform', '');
      }, 300);
    }

    function rotate2() {
      const cards = $('.card2');
      const lastCard = cards.last();
      lastCard.fadeOut(300, 'linear', function() {
        $(this).prependTo('.timeline-slider-container').hide().fadeIn(300, 'linear');
      });
      // Add zoom-in effect
      lastCard.css('transform', 'scale(1.05)');
      setTimeout(function() {
        lastCard.css('transform', '');
      }, 300);
    }
    $('.next').click(function() {
      rotate();
    });
    $('.prev').click(function() {
      rotate2();
    });
  </script>
  <script>
    document.addEventListener("DOMContentLoaded", function() {

      let index = 0;
      const slides = document.querySelectorAll(".slider_1 .slide");

      function changeSlide() {
        slides.forEach(slide => slide.classList.remove("active"));
        slides[index].classList.add("active");
        index = (index + 1) % slides.length;
      }

      setInterval(changeSlide, 3500);

    });
  </script>