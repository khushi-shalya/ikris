<footer class="footer-wrap style1 bg-heath wow fadeIn">
  <div class="footer-top pt-100 pb-70">
    <div class="container">
      <div class="row" style="margin-bottom: -110px;">

        <!-- Column 1 -->
        <div class="col-lg-4 col-md-4 col-sm-4">
          <div class="footer-widget">
            <h4 class="footer-widget-title">Ikris Global Offices</h4>
            <div class="address">
              <p>
                <b style="font-weight:900; font-size:larger">Belgium Office</b><br>
                Ikris Pharma International Rue Zenobe Gramme 39, 4821 Andrimont Belgium<br>
                <b style="font-weight:900; font-size:medium"> Phone:</b> +32 4 286 12 16, +32 4 286 44 70<br>
                <a href="https://ikrispharmainternational.com">Ikris Belgium</a>
              </p>
            </div>
            <div class="address">
              <p>
                <b style="font-weight:900; font-size:larger">Bulgaria Office</b><br>
                IKRIS PHARMA NETWORK Ltd. 1202, Sofia, str. George Washington 24<br>
                <a href="https://ikrispharmanetwork.bg">Ikris Bulgaria</a>
              </p>
            </div>

            <hr>
            <h4 class="footer-widget-title">Ikris Pharma Network</h4>
            <div class="address">
              <p>
                <span><b style="font-weight:900; font-size:medium">Email:</b></span> <a href="mailto:info@ikrispharmanetwork.com" style="color:white;">
                  info@ikrispharmanetwork.com
                </a><br>
                <span><b style="font-weight:900; font-size:medium">Mobile:</b></span> +91-965 4860 915<br>
                <span><b style="font-weight:900; font-size:medium">Whatsapp:</b></span> +91-965 4860 915
              </p>
            </div>
            <!-- <div class="address">
              <p>
                <a href="<?= base_url('privacy-policy'); ?>">Privacy policy</a> &nbsp;
                <a href="<?= base_url('disclaimer'); ?>">Disclaimer</a>
              </p>
            </div>
            <div class="address">
              <p>
                <a href="https://twitter.com/IkrisPharma" target="_blank">TWITTER</a> &nbsp;
                <a href="https://in.linkedin.com/company/ikris-pharma-network" target="_blank">LINKEDIN</a> &nbsp;
                <a href="https://www.instagram.com/ikrispharmanetwork/" target="_blank">INSTAGRAM</a> &nbsp;
                <a href="https://www.youtube.com/channel/UCoWd5PMgJfEjC_vod4H_lKg">YOUTUBE</a> &nbsp;
                <a href="https://www.facebook.com/Ikrispharmanetwork" target="_blank">FACEBOOK</a>
              </p>
            </div> -->
          </div>
        </div>

        <!-- Column 2 -->
        <div class="col-lg-4 col-md-4 col-sm-4">
          <div class="footer-widget">
            <h4 class="footer-widget-title">Ikris Offices</h4>
            <div class="address">
              <p>
                <b style="font-weight:900; font-size:larger">India Office</b><br>
                905, I-Thum Business Park Block A-40, Sector - 62 Noida, Uttar Pradesh 201301<br>
                <b style="font-weight:900; font-size:medium">Phone:</b>+91-81302 90915, +91-93100 90915 <br>
                <a href="https://ikrispharmanetwork.com">Ikris India</a>
              </p>
            </div>
            <div class="address">
              <p>
                <b style="font-weight:900; font-size:larger">Hong Kong</b><br>
                UNIT 809, 8/F, BRILL PLAZA, 84 TO KWA WAN ROAD 3007218, HONG KONG
              </p>
            </div>
            <hr>
            <!-- <h4 class="footer-widget-title">Latest Releases</h4>
            <ul class="latest-releases" style="list-style:none; padding-left:0;">
              <li><a href="/ikrisdotcom/track-and-trace-technologies-can-improve-the-quality-of-medicines-in-india" style="color:white;">Track and Trace technologies can improve the quality of medicines in India</a></li>
              <li><a href="/release-2.html" style="color:white;">Partnership Announcement</a></li>
              <li><a href="/release-3.html" style="color:white;">CSR Initiative Report</a></li>
              <li><a href="/release-4.html" style="color:white;">Upcoming Events</a></li>
              <li><a href="/release-5.html" style="color:white;">Upcoming Events</a></li>
            </ul> -->


            <h4 class="footer-widget-title">Latest Releases</h4>
            <ul class="latest-releases" style="list-style:none; padding-left:0px; color:white;">

              <?php
              $CI = &get_instance();
              $CI->load->model('Latest_model');
              $latest_releases = $CI->Latest_model->get_latest(5); // make sure this method exists
              ?>


              <?php if (!empty($latest_releases)): ?>
                <?php foreach ($latest_releases as $release): ?>
                  <li style="display:flex; align-items:center; margin-bottom:6px; color:white;">
                    <span style="color:white; font-size:18px; margin-right:8px;">•</span>
                    <a href="<?= $release->url; ?>" target="_blank"
                      style="color:white; flex:1; overflow:hidden; white-space:nowrap; text-overflow:ellipsis;"
                      title="<?= htmlspecialchars($release->title, ENT_QUOTES, 'UTF-8'); ?>">
                      <?= htmlspecialchars($release->title, ENT_QUOTES, 'UTF-8'); ?>
                    </a>
                    <a href="<?= $release->url; ?>" style="color:white; flex-shrink:0; margin-left:8px;">➝</a>
                  </li>
                <?php endforeach; ?>
              <?php else: ?>
                <li><span style="color:white;">No releases available</span></li>
              <?php endif; ?>
            </ul>



          </div>
        </div>

        <!-- Column 3 -->
        <div class="col-lg-4 col-md-4 col-sm-4">
          <div class="footer-widget">
            <h4 class="footer-widget-title">Contact Us</h4>
            <!-- <form action="#" method="post" class="footer-contact-form">
              <div class="form-group">
                <input type="text" name="name" class="form-control" placeholder="Your Name" required>
              </div>
              <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Your Email" required>
              </div>
              <div class="form-group">
                <input type="text" name="phone" class="form-control" placeholder="Your Phone" required>
              </div>
              <div class="form-group">
                <textarea name="message" class="form-control" placeholder="Your Message" rows="3" required></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form> -->
            <!-- <form action="<?= base_url('contact/submit'); ?>" method="post" class="footer-contact-form">
              <div class="form-group">
                <input type="text" name="name" class="form-control" placeholder="Your Name*" style="border-radius:10px" required>
              </div>
              <div class="form-group">
                <input type="email" name="email" class="form-control" placeholder="Your Email*" style="border-radius:10px" required>
              </div>
              <div class="form-group">
                <input type="text" name="phone" class="form-control" placeholder="Your Phone*" style="border-radius:10px" required>
              </div>
              <div class="form-group">
                <textarea name="message" class="form-control" placeholder="Your Message*" rows="3" style="border-radius:10px"></textarea>
              </div>
              <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form> -->

            <form action="<?= base_url('contact/submit'); ?>" method="post"
              class="footer-contact-form" onsubmit="return validateForm();">

              <!-- NAME -->
              <div class="form-group">
                <input type="text" name="name" id="name" class="form-control"
                  placeholder="Your Name*" style="border-radius:10px" required maxlength="40"
                  pattern="^[A-Za-z\s]{2,40}$" title="Only alphabets and spaces allowed">
                <small class="text-muted"></small>
                <?= form_error('name', '<small class="text-danger">', '</small>'); ?>
              </div>

              <!-- EMAIL -->
              <div class="form-group">
                <input type="email" name="email" id="email" class="form-control"
                  placeholder="Your Email*" style="border-radius:10px" required maxlength="45"
                  pattern="^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-z]{2,}$">
                <small id="emailCount" class="text-muted"></small>
                <?= form_error('email', '<small class="text-danger">', '</small>'); ?>
              </div>

              <!-- PHONE -->
              <div class="form-group">
                <input type="tel" name="phone" id="phone" class="form-control"
                  placeholder="+91 987XXXXXXX" style="border-radius:10px" required
                  maxlength="20"
                  pattern="^\+[0-9]{1,4}[ ]?[0-9]{6,12}$"
                  title="Enter valid phone number with country code">
                <small class="text-muted"></small>
                <?= form_error('phone', '<small class="text-danger">', '</small>'); ?>
              </div>

              <!-- MESSAGE -->
              <div class="form-group mb-2">
                <textarea name="message" id="message" class="form-control"
                  placeholder="Your Message*" rows="3"
                  style="border-radius:10px; padding:12px;" required></textarea>
                <small id="wordCount" class="text-muted"></small>
                <?= form_error('message', '<small class="text-danger">', '</small>'); ?>
              </div>

              <button type="submit" class="btn btn-primary w-100">Submit</button>
            </form>

            <script>
              // ===== WORD LIMIT =====
              document.getElementById("message").addEventListener("input", function() {
                let words = this.value.trim().split(/\s+/);
                let maxWords = 50;

                if (words.length > maxWords) {
                  this.value = words.slice(0, maxWords).join(" ");
                }
              });

              // ===== EMAIL CHAR LIMIT =====
              document.getElementById("email").addEventListener("input", function() {
                if (this.value.length > 45) {
                  this.value = this.value.slice(0, 45);
                }
              });

              // ===== FINAL VALIDATION BEFORE SUBMIT =====
              function validateForm() {
                let name = document.getElementById("name").value;
                let message = document.getElementById("message").value;

                // Block HTML tags
                let htmlTagPattern = /<[^>]*>/g;
                if (htmlTagPattern.test(name) || htmlTagPattern.test(message)) {
                  alert("HTML tags are not allowed!");
                  return false;
                }

                // Validate Name: alphabets + spaces only
                let namePattern = /^[A-Za-z\s]{2,40}$/;
                if (!namePattern.test(name)) {
                  alert("Name must contain only alphabets and spaces.");
                  return false;
                }

                return true; // allow submit
              }
            </script>


            <!-- //form end here -->





          </div>
          <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success">
              <?= $this->session->flashdata('success'); ?>
            </div>
          <?php endif; ?>
        </div>


      </div> <br><br><br><br>



      <div class="row align-items-center footer_100" style="margin-top:40px;">
        <div class="col-lg-4 col-md-4 col-sm-12 text-start">
          <p>
            <a style="color: white;" href="<?= base_url('privacy-policy'); ?>">Privacy Policy</a> &nbsp;
            <a style="color: white;" href="<?= base_url('disclaimer'); ?>">Disclaimer</a>
          </p>
        </div>

        <div class="col-lg-4 col-md-4 col-sm-12 text-center">
          <!-- <p>Copyright © 2025 Ikris Pharma Network Pvt. Ltd. </p> -->
          <p>Copyright © <?= date("Y"); ?> Ikris Pharma Network Pvt. Ltd.</p>

        </div>

        <div class="col-lg-4 col-md-4 col-sm-12 text-end">
          <!-- <p>
            <a href="https://twitter.com/IkrisPharma" style="color:white" target="_blank">TWITTER</a> &nbsp;
            <a href="https://in.linkedin.com/company/ikris-pharma-network" style="color:white" target="_blank">LINKEDIN</a> &nbsp;
            <a href="https://www.instagram.com/ikrispharmanetwork/" style="color:white" target="_blank">INSTAGRAM</a> &nbsp;
            <a href="https://www.youtube.com/channel/UCoWd5PMgJfEjC_vod4H_lKg" style="color:white">YOUTUBE</a> &nbsp;
            <a href="https://www.facebook.com/Ikrispharmanetwork" style="color:white" target="_blank">FACEBOOK</a>
          </p> -->
          <p>
            <a href="https://twitter.com/IkrisPharma" style="color:white; font-size:40px; " target="_blank"><i class="lab la-twitter"></i></a> &nbsp;
            <a href="https://in.linkedin.com/company/ikris-pharma-network" style="color:white; font-size:40px;" target="_blank"><i class="lab la-linkedin"></i></a> &nbsp;
            <a href="https://www.instagram.com/ikrispharmanetwork/" style="color:white; font-size:40px;" target="_blank"><i class="lab la-instagram"></i></a> &nbsp;
            <a href="https://www.youtube.com/channel/UCoWd5PMgJfEjC_vod4H_lKg" style="color:white; font-size:40px;" target="_blank"><i class="lab la-youtube"></i></a> &nbsp;
            <a href="https://www.facebook.com/Ikrispharmanetwork" style="color:white; font-size:40px; " target="_blank"><i class="lab la-facebook"></i></a>
          </p>
        </div>
      </div>



      <div class="gotoTopBtn">
        <a href="#" class="back-to-top bounce"><i class="las la-arrow-up"></i></a>
      </div>
    </div>
  </div>
</footer>