<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $article['title'] ?> - News Details</title>
    <meta name="description" content="<?= strip_tags(word_limiter($article['description'], 30)) ?>">
    <meta name="metaSchema" content='<?= $article['metaSchema'] ?? ''; ?>'>
    <meta name="edit_metaCanonical" content="<?= !empty($article['meta_canonical']) ? $article['meta_canonical'] : current_url(); ?>">


    <!-- <meta name=" keywords" content="<?= $article['category'] ?>, news, ikris pharma"> -->
    <link rel="shortcut icon" type="image/x-icon" href="<?= base_url(); ?>assets/img/favicon.ico">
    <link href="<?= base_url(); ?>assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/jquery-ui-min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/line-awesome.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/remixicon.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/animate.min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/swiper-min.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/css/magnific-popup.css" rel="stylesheet">
    <link href="<?= base_url(); ?>assets/scss/style.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/AeonikFont.css">
    <link href="<?= base_url(); ?>assets/scss/background_animation.css" rel="stylesheet">
    <link rel='stylesheet' href='<?= base_url(); ?>assets/scss/owl.carousel.min.css'>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/cursor-mover.css">
    <!-- Open Graph tags for SEO/social sharing -->
    <meta property="og:title" content="<?= $article['title'] ?>">
    <meta property="og:site_name" content="iKris Pharma Network">
    <meta property="og:url" content="<?= current_url() ?>">
    <meta property="og:description" content="<?= strip_tags(word_limiter($article['description'], 30)) ?>">


    <meta property="og:image"
        content="<?= !empty($article['image']) ? base_url('assets/images/news/' . $article['image']) : '' ?>">


    <script>
        (function(w, d, s, l, i) {
            w[l] = w[l] || [];
            w[l].push({
                'gtm.start': new Date().getTime(),
                event: 'gtm.js'
            });
            var f = d.getElementsByTagName(s)[0],
                j = d.createElement(s),
                dl = l != 'dataLayer' ? '&l=' + l : '';
            j.async = true;
            j.src =
                'https://www.googletagmanager.com/gtm.js?id=' + i + dl;
            f.parentNode.insertBefore(j, f);
        })(window, document, 'script', 'dataLayer', 'GTM-M485LTB');
    </script>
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
    <!-- Google Tag Manager (noscript) -->
    <noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-M485LTB" height="0" width="0"
            style="display:none;visibility:hidden"></iframe></noscript>
    <!-- End Google Tag Manager (noscript) -->
    <div class="page-wrapper">
        <?php $this->load->view('layouts/includes/header'); ?>
        <!--MAIN PAGE -->


        <!-- Related News Styled Using Reference Classes -->
        <section class="news_update news_update_inner">
            <div class="container">
                <div class="row">
                    <!-- LEFT SIDE CONTENT -->
                    <div class="col-lg-9 col-md-12 news_update_inner-col1 wow fadeIn">
                        <div class="d-announcement-title" style="margin-bottom: 0px;">
                            <div class="announcement_box2">
                                <a href="<?= base_url(); ?>" style="font-size:20px;">Home >> </a>
                                <a href="<?= base_url('news/category/' . $article['category']) ?>" style="font-size:20px;">
                                    <?= ucfirst($article['category']) ?> >>
                                </a>
                                <span style="font-size:20px;"><?= htmlspecialchars($article['title']) ?></span>
                                <h3 id="menuNameHeader"><?= htmlspecialchars($article['title']) ?></h3>
                            </div>
                        </div>

                        <div class="d-announcement-content-wrapper">
                            <div class="d-announcement-img wow fadeInUp">
                                <?php if (!empty($article['image'])): ?>
                                    <img id="menuImage"
                                        src="<?= base_url('assets/images/news/' . $article['image']) ?>"
                                        alt="<?= $article['title'] ?>"
                                        class="img-fluid float-start me-3"
                                        style="max-width:900px; height:auto; border-radius:6px;">
                                <?php endif; ?>
                            </div>
                            <div class="d-announcement-contents-text2 wow fadeInUp ckeditorContent" id="menuDescription" style="width:100%">
                                <?= $article['description'] ?>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT SIDE SIDEBAR -->
                    <div class="col-lg-3 col-md-12 wow fadeInUp">
                        <div class="announcement-in-sidebar" style="text-align:left">
                            <div class="an-in-sidebar-content" style="text-align:left">
                                <h3 class="sidebar-title">Contact Us</h3>
                                <!-- <form action="<?= base_url('contact/submit'); ?>" method="post" class="contact-form" onsubmit="return validateCaptcha()">
                                    <div class="form-group mb-2">
                                        <input type="text" name="name" id="name" class="form-control" placeholder=" Your Name*" style="border-radius:10px" required>
                                    </div>
                                    <div class="form-group mb-2">
                                        <input type="email" name="email" id="email" class="form-control" placeholder=" Your Email*" style="border-radius:10px" required>
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="phone" class="form-control" placeholder="Your Phone*" style="border-radius:10px" required>
                                    </div>
                                    <div class="form-group mb-2">
                                        <textarea name="message" id="message" rows="3" class="form-control" placeholder="Your Message*" style="border-radius:10px; padding:12px;" required></textarea>
                                    </div>
                                    
                                    <div class="g-recaptcha my-2" data-sitekey="YOUR_SITE_KEY"></div>
                                    <button type="submit" class="btn btn-primary btn-block">Submit</button>
                                </form>
                                <?php if ($this->session->flashdata('success')): ?>
                                    <div class="alert alert-success">
                                        <?= $this->session->flashdata('success'); ?>
                                    </div>
                                <?php endif; ?> -->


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

                                <br>

                                <h3 class="sidebar-title">Published</h3>
                                <p id="menuDate"></p>

                                <h3 class="sidebar-title">Written By</h3>
                                <p> <?= $article['author_name'] ?? 'Admin'; ?></p>


                                <h3 class="sidebar-title">Share</h3>
                                <p>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?= urlencode(current_url()); ?>"
                                        target="_blank">Linkedin</a>
                                </p>
                                <hr><br>



                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </section>
    </div>
    </section>


    <?php $this->load->view('layouts/includes/footer'); ?>
    </div>
    <!-- JS includes -->
    <script src="<?= base_url(); ?>assets/js/jquery.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/jquery-ui.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/form-validator.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/contact-form-script.js"></script>
    <script src="<?= base_url(); ?>assets/js/swiper-min.js"></script>
    <script src="<?= base_url(); ?>assets/js/jquery-magnific-popup.js"></script>
    <script src="<?= base_url(); ?>assets/js/main.js"></script>
    <script src="<?= base_url(); ?>assets/js/script.js"></script>
    <script src="<?= base_url(); ?>assets/js/countryList.js"></script>
    <script src="<?= base_url(); ?>assets/js/customeSelect.js"></script>
    <script src="<?= base_url(); ?>assets/js/owl.carousel.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/cursor-animation.js"></script>
    <script src="<?= base_url(); ?>assets/js/TweenMax.min.js"></script>
    <script>
        function rotate() {
            const cards = $('.card2');
            const firstCard = cards.first();
            firstCard.fadeOut(300, 'linear', function() {
                $(this).appendTo('.timeline-slider-container').hide().fadeIn(300, 'linear');
            });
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
    <style>
        .transition-hover:hover {
            box-shadow: 0 0.5rem 1.5rem rgba(0, 0, 0, 0.15) !important;
            transform: translateY(-4px) scale(1.02);
        }
    </style>
</body>

</html>