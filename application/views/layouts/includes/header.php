<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<div class="top-bar">
    <div class="left-info">
        <a href="#">+91 99555545455</a>
        <a href="#">info@xyz@gmail.com</a>
    </div>

    <div class="right-info">
        <span>Already a member? ><a href="<?= base_url('login'); ?>">Login here</a></span>
    </div>
</div>


<!-- Main Header -->
<header class="main-header">
    <!-- Logo -->
    <div class="logo">
        <a href="<?= base_url(); ?>">
              <img class="logo-light" src="<?= base_url('assets/img/logo.png'); ?>" alt="Ikris Pharma Network">
            </a>
    </div>

    <!-- Right Icons -->
    <div id="mobileMenuBtn" class="mobile-menu-btn">
    <i class="fas fa-bars"></i>
</div>


<nav class="navbar">

    <ul>
      <li><a href="#">Who We Are <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li class="dropdown-submenu"><a href="<?= base_url('about-us'); ?>">About Us</a></li>
          <li class="dropdown-submenu"><a href="#">Mission & Vision</a></li>
          <li class="dropdown-submenu"><a href="#">Why Choose Us</a></li>
          <li class="dropdown-submenu"><a href="#">NPS ( Named Patient Service )</a></li>
          <li class="dropdown-submenu"><a href="#">Why Prescription Required</a></li>
          <li class="dropdown-submenu"><a href="#">Legal & Complience</a></li>
        </ul>
      </li>

      <li><a href="#">What We Do <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li class="dropdown-submenu"><a href="#">Named Patient Program</a></li>
          <li class="dropdown-submenu"><a href="#">Exports</a></li>
          <li class="dropdown-submenu"><a href="#">Clinical Trial Sourcing</a></li>
          <li class="dropdown-submenu"><a href="#">Rare Disease</a></li>
        </ul>
      </li>
      
      <li><a href="#">What We Offer<span class="caret"></span></a>
        <ul class="dropdown-menu">
                <li class="dropdown-submenu"><a href="#">Therapeutic Area</a>
                  <ul class="services-sub-menu">
                    <li class="dropdown-submenu-2"><a href="#">Oncology</a>
                      <ul class="inner-sub-menu">
                        <li><a href="<?= base_url('service-a'); ?>">Summary</a></li>
                      </ul>
                    </li>
                    <li class="dropdown-submenu-2"><a href="#">Area Covered</a>
                      <ul class="inner-sub-menu">
                        <li class="dropdown-submenu-3"><a href="#">Lung Cancer</a>
                          <ul class="inner-sub-menu-2">
                            <li class="dropdown-submenu-4"><a href="<?= base_url('service-a'); ?>">Summary</a></li>
                            <li class="dropdown-submenu-4"><a href="#">Medicine</a>
                              <ul class="inner-sub-menu-3">
                                <li><a href="<?= base_url('service-a'); ?>">Med 1</a></li>
                                <li><a href="<?= base_url('service-a'); ?>">Med 2</a></li>
                              </ul>
                            </li>
                          </ul>
                        </li>
                        <li class="dropdown-submenu-3"><a href="#">Brest Cancer</a>
                          <ul class="inner-sub-menu-2">
                            <li class="dropdown-submenu-4"><a href="<?= base_url('service-a'); ?>">Summary</a></li>
                            <li class="dropdown-submenu-4"><a href="#">Medicine</a>
                              <ul class="inner-sub-menu-3">
                                <li><a href="<?= base_url('service-a'); ?>">Med 1</a></li>
                                <li><a href="<?= base_url('service-a'); ?>">Med 2</a></li>
                              </ul>
                            </li>
                          </ul>
                        </li>
                      </ul>
                    </li>
                  </ul>
                </li>
                <li class="dropdown-submenu"><a href="#">Hematology</a></li>
                <li class="dropdown-submenu"><a href="#">Neurology</a></li>
                <li class="dropdown-submenu"><a href="#">Immunology</a></li>
                <li class="dropdown-submenu"><a href="#">Nephrology</a></li>
                <li class="dropdown-submenu"><a href="#">Gastroenterology</a></li>
                <li class="dropdown-submenu"><a href="#">Cardiology</a></li>
                <li class="dropdown-submenu"><a href="#">Rare disease</a></li>
                <li class="dropdown-submenu"><a href="#">Misc.</a></li>
                <li class="dropdown-submenu"><a href="#">Product List</a></li>
        </ul>
      </li>
      
      <li><a href="#">Patient Safety <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li class="dropdown-submenu"><a href="#">Medicine Safety</a></li>
          <li class="dropdown-submenu"><a href="#">Tips for Patient</a></li>
          <li class="dropdown-submenu"><a href="#">Reporting Adverse Event</a></li>
          <li class="dropdown-submenu"><a href="#">Product Safety</a></li>
          <li class="dropdown-submenu"><a href="#">Temperature & Logistics</a></li>
          <li class="dropdown-submenu"><a href="#">Require of Legal Documentation ( effective medicine )</a></li>
        </ul>
      </li>

      <li><a href="#">Support <span class="caret"></span></a>
        <ul class="dropdown-menu">
          <li class="dropdown-submenu"><a href="#">Mobile App</a></li>
          <li class="dropdown-submenu"><a href="#">Track your Medicine</a></li>
          <li class="dropdown-submenu"><a href="#">Request Quote</a></li>
        </ul>
      </li>
      
      <li><a href="<?= base_url('resources'); ?>">Resources</a></li>
      <li><a href="<?= base_url('contact-us'); ?>">Contact Us</a></li>

    </ul>

    <div class="header-icons">
        <span class="icon"><i class="fas fa-search"></i></span>
        <span class="icon"><i class="fa-solid fa-globe"></i></i></span>
    </div>
</nav>

</header>
<script>
// Toggle mobile menu
document.getElementById("mobileMenuBtn").onclick = function () {
    document.querySelector(".navbar").classList.toggle("active");
};

// Dropdown open/close in mobile
document.querySelectorAll(".dropdown-submenu, .dropdown-submenu-2, .dropdown-submenu-3, .dropdown-submenu-4")
    .forEach((item) => {
        let link = item.querySelector("a");

        link.onclick = function (e) {
            if (window.innerWidth <= 992) {
                e.preventDefault();
                item.classList.toggle("open");
            }
        };
    });
</script>






<!-- <header class="header-wrap style1">
  <div class="header-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-3 col-md-3 col-12">
          <div class="logo">
            <a href="<?= base_url(); ?>">
              <img class="logo-light" src="<?= base_url('assets/img/logo.png'); ?>" alt="Ikris Pharma Network">
            </a>
          </div>
        </div>
        <div class="col-lg-9 col-md-9 col-12">
          <div class="header-menu-wrap top-head-alignment wow fadeIn">
            <div class="header-link" style="margin-right:20px;">
              <a href="https://www.townscript.com/e/ikris-run-2025-ticket-by-ikris-pharma-network-sunday-16th-nov-2025"
                target="_blank" style="color:#000; font-weight:600; font-size:14px; text-decoration:none; "
                onmouseover="this.style.color='red'" onmouseout="this.style.color='black'">
                Register Now: IKRIS RUN 2025 – Breast Cancer Awareness Run
              </a>
            </div>
            <div class="sidebar-menu mobile-top">
              <i>
                <img src="<?= base_url('assets/img/menu-outline.png'); ?>" alt="Menu">
              </i>
              <span>Menu</span>
            </div>
            <div class="shopcart whatsapp ">
              <a href="https://api.whatsapp.com/send?phone=919810469557&text=Hi, Thanks for checking our website, Please press ENTER to continue ahead with the Chat Assistance"
                rel="nofollow" target="_blank">
                <button type="button">
                  <!-<i class="ri-whatsapp-line"></i> -->
                  <!-- <i>
                    <img src="<?= base_url('assets/img/logo-whatsapp.png'); ?>" alt="Connect On WhatsApp">
                  </i>
                </button>
              </a>
            </div>
            <div class="shopcart">
              <a href="tel:+919310090915">
                <button type="button">
                  <!- <i class="ri-phone-line"></i> -->
                  <!-- <i>
                    <img src="<?= base_url('assets/img/call-outline.png'); ?>" alt="Call Us:+919310090915">
                  </i>+919310090915
                </button>
              </a>
            </div>
            <div class="shopcart language-picker-alignment">
              <div class="js">
                <div class="language-picker js-language-picker" data-trigger-class="btn2 btn--subtle">
                  <form action="" class="language-picker__form">
                    <label for="language-picker-select">Select your language</label>
                    <select name="language-picker-select" id="language-picker-select">
                      <option lang="en" value="english" selected="">Eng</option>
                      <!-<option lang="de" value="deutsch">Deu</option>-->
                    <!-- </select>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
<header class="header-wrap style1 sticky-header">
  <div class="header-bottom">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-3 col-md-3 col-12">
          <div class="logo">
            <a href="<?= base_url(); ?>"></a>
            <img class="logo-light" src="<?= base_url('assets/img/logo.png'); ?>" alt="Ikris Pharma Network">
            </a>
          </div>
        </div>
        <div class="col-lg-9 col-md-9 col-12">
          <div class="header-menu-wrap top-head-alignment ">
            <div class="sidebar-menu">
              <i>
                <img src="<?= base_url('assets/img/menu-outline.png'); ?>" alt="Menu">
              </i>
              <span>Menu</span>
            </div>
            <div class="shopcart whatsapp ">
              <span>
                <a href="https://api.whatsapp.com/send?phone=919310090915" rel="nofollow" target="_blank">
                  <button type="button">
                    <!- <i class="ri-whatsapp-line"></i> -->
                    <!-- <i>
                      <img src="<?= base_url('assets/img/logo-whatsapp.png'); ?>" alt="Connect On Whatsapp">
                    </i>
                  </button>
                </a>
              </span>
            </div>
            <div class="shopcart m-mob-number">
              <span>
                <a href="tel:+919310090915">
                  <button type="button">
                    <!-<i class="ri-phone-line"></i> -->
                    <!-- <i>
                      <img src="<?= base_url('assets/img/call-outline.png'); ?>" alt="Call Us: +919310090915">
                    </i>+919310090915
                  </button>
                </a>
              </span>
            </div>
            <div class="shopcart language-picker-alignment">
              <div class="js">
                <div class="language-picker js-language-picker" data-trigger-class="btn2 btn--subtle">
                  <form action="" class="language-picker__form">
                    <label for="language-picker-select">Select your language</label>
                    <select name="language-picker-select" id="language-picker-select">
                      <option lang="en" value="english" selected="">Eng</option> -->
                      <!--<option lang="de" value="deutsch">Deu</option>-->
                    <!-- </select>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>
<div class="contact-popup menu-poppup">
  <div class="menu-wrapper">
    <div class="menu-wrapper-bg"></div>
    <div class="row">
      <div class="col-md-3 menu-log-posi">
        <div class="menu-wrapper-bg menu-wrapper-sibe-bg"></div>
        <div class="menu-logo-section">
          <div class="menu-logo">
            <a href="<?= base_url('index'); ?>"></a>
            <img src="<?= base_url('assets/img/logo-light.png'); ?>" alt="Menu Items">
            </a>
          </div>
        </div>
        <div class="menu-log-tablet">
          <div class="menu-logo-img">
            <img src="<?= base_url('assets/img/Group-87.png'); ?>" alt="Menu Items">
          </div>
        </div>
      </div>
      <div class="col-md-9">
        <div class="container">
          <div class="mob-menu-wrapper ">
            <div class="menu-close-btn">
              <button type="button" class="close-popup">
                <i class="ri-close-fill"></i>
                <span>Menu</span>
              </button>
            </div>
            <div class="navgation-section-wrapper">
              <div class="row">
                <div class="col-md-7">
                  <div class="menu-navigations">
                    <ul>
                      <li>
                        <a href="<?= base_url(); ?>">Home</a>
                      </li>
                      <li>
                        <a href="<?= base_url('about-us'); ?>">Company</a>
                      </li>
                      <li>
                        <a href="<?= base_url('partners'); ?>">Partners</a>
                      </li>
                      <li class="menu-has-child">
                        <a href="#" class="menu-opener">Services</a>
                        <ul class="submenu-list">
                          <li>
                            <a href="<?= base_url('service-named-patient-management'); ?>">Named Patient
                              Management</a>
                          </li>
                          <li>
                            <a href="<?= base_url('service-clinical-trial-sourcing'); ?>">Clinical Trial
                              Sourcing</a>
                          </li>
                          <li>
                            <a href="<?= base_url('service-indian-generic-medicines'); ?>">Indian Generic
                              Medicines</a>
                          </li>
                          <li>
                            <a href="<?= base_url('service-real-world-data'); ?>">Real World Data</a>
                          </li>
                        </ul>
                        <i class="fas fa-chevron-down menu-opener"></i>
                      </li>
                      
                          <li class="menu-has-child">
                        <a href="#" class="menu-opener">Our Products</a>
                        <ul class="submenu-list">
                          <li>
                            <a href="<?= base_url('/our-products/triokris/'); ?>">Triokris</a>
                          </li>
                         
                          
                        </ul>
                        <i class="fas fa-chevron-down menu-opener"></i>
                      </li>
                      
                      
                      
                      
                      
                      <li>
                        <a href="<?= base_url('news-and-updates'); ?>">News</a>
                      </li>
                      <li>
                        <a href="<?= base_url('contact-us'); ?>">Contact</a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-5 menu-right-col">
                  <div class="menu-download-app">
                    <div class="menu-download-content">
                      <p>
                        <a href="<?= base_url('ikris-health-plus'); ?>" target="_blank" class="mappDropDBtnLink">Ikris
                          Health+ App</a>
                        <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewbox="0 0 320 512" class="mappDropDBtn">
                          <path class="path"
                            d="M41 288h238c21.4 0 32.1 25.9 17 41L177 448c-9.4 9.4-24.6 9.4-33.9 0L24 329c-15.1-15.1-4.4-41 17-41z">
                          </path>
                        </svg>
                      </p>
                    </div>
                    <ul class="menu-download-contnt-list" style="display: none;">
                      <li>
                        <a href="javascript:void(0)">Newsletter ( Coming Soon )</a>
                      </li>
                    </ul>
                  </div>
                  <div class="menu-other-links">
                    <ul>
                      <li>
                        <a href="<?= base_url('career'); ?>">Careers</a>
                      </li>
                      <li>
                        <a href="<?= base_url('resources'); ?>">Resources</a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6">
                  <div class="menu-footer">
                    <ul class="menu-footer-link">
                      <li>
                        <a href="<?= base_url('privacy-policy'); ?>">Privacy Policy</a>
                      </li>
                      <li>
                        <a href="<?= base_url('disclaimer'); ?>">Disclaimer</a>
                      </li>
                      <li>
                        <a href="<?= base_url('adverse-event-reporting'); ?>">Adverse Event Reporting</a>
                      </li>
                    </ul>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="menu-footer">
                    <ul class="menu-footer-link social-links">
                      <li>
                        <a href="https://in.linkedin.com/company/ikris-pharma-network" target="_blank">
                          <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewbox="0 0 448 512">
                            <path
                              d="M416 32H31.9C14.3 32 0 46.5 0 64.3v383.4C0 465.5 14.3 480 31.9 480H416c17.6 0 32-14.5 32-32.3V64.3c0-17.8-14.4-32.3-32-32.3zM135.4 416H69V202.2h66.5V416zm-33.2-243c-21.3 0-38.5-17.3-38.5-38.5S80.9 96 102.2 96c21.2 0 38.5 17.3 38.5 38.5 0 21.3-17.2 38.5-38.5 38.5zm282.1 243h-66.4V312c0-24.8-.5-56.7-34.5-56.7-34.6 0-39.9 27-39.9 54.9V416h-66.4V202.2h63.7v29.2h.9c8.9-16.8 30.6-34.5 62.9-34.5 67.2 0 79.7 44.3 79.7 101.9V416z">
                            </path>
                          </svg>
                        </a>
                      </li>
                      <li>
                        <a href="https://www.instagram.com/ikrispharmanetwork" target="_blank">
                          <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewbox="0 0 448 512">
                            <path
                              d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z">
                            </path>
                          </svg>
                        </a>
                      </li>
                      <li>
                        <a href="https://twitter.com/IkrisPharma" target="_blank">
                          <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewbox="0 0 576 512">
                            <path
                              d="M389.2 48h70.6L305.6 224.2 487 464H345L233.7 318.6 106.5 464H35.8L200.7 275.5 26.8 48H172.4L272.9 180.9 389.2 48zM364.4 421.8h39.1L151.1 88h-42L364.4 421.8z">
                            </path>
                          </svg>
                        </a>
                      </li> -->
                      <!--<li>-->
                      <!--  <a href="#" target="_blank">-->
                      <!--    <svgxmlns="http://www.w3.org/2000/svg" height="1em" viewBox="0 0 576 512">-->
                      <!--      <path-->
                      <!--        d="M549.655 124.083c-6.281-23.65-24.787-42.276-48.284-48.597C458.781 64 288 64 288 64S117.22 64 74.629 75.486c-23.497 6.322-42.003 24.947-48.284 48.597-11.412 42.867-11.412 132.305-11.412 132.305s0 89.438 11.412 132.305c6.281 23.65 24.787 41.5 48.284 47.821C117.22 448 288 448 288 448s170.78 0 213.371-11.486c23.497-6.321 42.003-24.171 48.284-47.821 11.412-42.867 11.412-132.305 11.412-132.305s0-89.438-11.412-132.305zm-317.51 213.508V175.185l142.739 81.205-142.739 81.201z" />-->
                      <!--    </svg>-->
                      <!--  </a>-->
                      <!--</li>-->
                      <!-- <li>
                        <a href="https://www.facebook.com/Ikrispharmanetwork" target="_blank">
                          <svg xmlns="http://www.w3.org/2000/svg" height="1em" viewbox="0 0 512 512">
                            <path
                              d="M504 256C504 119 393 8 256 8S8 119 8 256c0 123.78 90.69 226.38 209.25 245V327.69h-63V256h63v-54.64c0-62.15 37-96.48 93.67-96.48 27.14 0 55.52 4.84 55.52 4.84v61h-31.28c-30.8 0-40.41 19.12-40.41 38.73V256h68.78l-11 71.69h-57.78V501C413.31 482.38 504 379.78 504 256z">
                            </path>
                          </svg>
                        </a>
                      </li>
                    </ul>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div> -->
