<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="en" data-wf-page="5f775d9aa6e41d02fdcb27b1">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <!--<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About iKris Pharma Network</title>
    <meta name="keywords" content="pharmaceutical solutions">
    <meta
        content="Learn about iKris Pharma Network and our mission to provide innovative pharmaceutical solutions. Explore our services, team, and commitment to excellence in healthcare."
        name="description">
    <!--<link rel="canonical" href="https://www.ikrispharmanetwork.com/about-us" />-->
    <link rel="canonical" href="<?= base_url(); ?>about-us">
    <!--new-->
    <meta name="robots" content="follow, index, all">
    <meta name="doc-type" content="Public">
    <meta name="robots" content="Noodp">
    <meta name="classification" content="Pharmaceutical">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
    <meta name="format-detection" content="telephone=Yes">
    <meta name="distribution" content="Worldwide">
    <meta http-equiv="content-language" content="en-us">
    <!--newend-->
    <!-- <link rel="preconnect" href="https://fonts.gstatic.com/">
         <link href="https://fonts.googleapis.com/css2?family=PT+Serif:wght@400;700&amp;family=Poppins:wght@200;300;400;500;600;700;800&amp;display=swap" rel="stylesheet"> -->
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
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/AeonikFont.css">
    <link href="<?= base_url(); ?>assets/scss/background_animation.css" rel="stylesheet">
    <meta charset="utf-8">
    <title>News and Updates</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <!-- You can add your CSS/Bootstrap links here -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <!----- css for toaster ---->
    <link rel='stylesheet' href='<?= base_url(); ?>assets/scss/owl.carousel.min.css'>
    <link rel="stylesheet" href="<?= base_url(); ?>assets/css/cursor-mover.css">
    <meta property="og:title" content="About iKris Pharma Network">
    <meta property="og:site_name" content="pharmaceutical solutions">
    <meta property="og:url" content="https://www.ikrispharmanetwork.com/about-us">
    <meta property="og:description"
        content="Learn about iKris Pharma Network and our mission to provide innovative pharmaceutical solutions. Explore our services, team, and commitment to excellence in healthcare.">
    <meta property="og:type" content="website">
    <meta property="og:image" content="">
    <!--new-->
    <meta property="page:section" content="Pharmaceutical Exporter">
    <!--endnew-->
    <meta name="google-site-verification" content="HjQSOJVa8vy7RqNtZZ4ahu1kcCccDNY2bycOFTKaFJ4">
    <script src="recaptcha/api.js" async="" defer=""></script>
    <!-- Google Tag Manager -->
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

        <section class="news_update news_update_inner">
            <div class="container">
                <div class="row">

                    <div class="section-title news_update_title wow fadeIn">
                        <h2>News & Updates</h2>
                        <p>
                            Stay informed with our latest updates! Access press releases, event details, and company
                            news all in one
                            place. We're committed to keeping our customers and potential clients in the loop.
                        </p>


                        <!-- Category Filter -->
                        <ul class="nav nav-pills mb-4">
                            <li class="nav-item">
                                <a class="nav-link <?= ($selected_category == 'all') ? 'active' : '' ?>"
                                    href="<?= base_url('news') ?>">All</a>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= ($selected_category == $cat->name) ? 'active' : '' ?>"
                                        href="<?= base_url('news/category/' . $cat->name) ?>">
                                        <?= ucfirst($cat->name) ?>
                                    </a>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                </div>
            </div>

        </section>

        <!--category section -->
        <section>
            <div class="container">
                <div class="row">
                    <?php
                    // Show latest news for each category (limit 1 per category)
                    if (!empty($categories)) {
                        foreach ($categories as $cat) {
                            // Find the latest news for this category
                            $latest = null;
                            foreach ($news as $article) {
                                if ($article->category_name == $cat->name) {
                                    $latest = $article;
                                    break;
                                }
                            }
                            if ($latest): ?>
                                <div class="col-md-4 mb-4">
                                    <div class="announcement_box">
                                        <!-- <a href="<?= base_url('news/details/' . $latest->slug) ?>" class="stretched-link"
                                            style="text-decoration:none; color:inherit;"> -->
                                        <!-- <a href="<?= base_url($latest->slug) ?>" class="stretched-link"
                                            style="text-decoration:none; color:inherit;"> -->
                                        <!-- Latest news card -->
                                        <a href="<?= base_url(strtolower(str_replace(' ', '-', $latest->category_name)) . '/' . $latest->slug); ?>"
                                            class="stretched-link"
                                            style="text-decoration:none; color:inherit;">

                                            <div class="news_update_card card2">
                                                <span class="badge badge-info mb"
                                                    style="font-size: 0.95em; background: #007bff;"><?= strtoupper($latest->category_name) ?></span>
                                                <div class="announcement_box2">
                                                    <?= isset($latest->created_at) ? date('Y-m-d', strtotime($latest->created_at)) : '' ?>

                                                    <h5 class="card-title" style="font-size:1.3em; font-weight:600;">
                                                        <?= $latest->name ?>
                                                    </h5>
                                                    <p class="card-text mb-3" style="font-size:1.1em;">
                                                        <?= word_limiter(strip_tags($latest->description), 20) ?>
                                                    </p>
                                                </div>
                                                <img class="card-img-top d-announcement-img"
                                                    src="<?= base_url('assets/images/news/' . $latest->image) ?>"
                                                    alt=" <?= $latest->name ?>"
                                                    onerror="this.onerror=null;this.src='<?= base_url('assets/images/news/default.jpg') ?>';">
                                            </div>
                                        </a>
                                    </div>
                                </div>
                    <?php endif;
                        }
                    }
                    ?>
                </div>
            </div>
        </section>
        <!-- news section -->
        <section class="news_update news_update_inner">
            <div class="container">
                <div class="row">
                    <?php if (!empty($news)): ?>
                        <?php foreach ($news as $article): ?>
                            <div class="col-md-4 mb-4">
                                <div class="announcement_box">
                                    <!-- <a href="<?= base_url($article->slug) ?>" class="stretched-link"
                                        style="text-decoration:none; color:inherit;"> -->
                                    <!-- All news list -->
                                    <a href="<?= base_url(strtolower(str_replace(' ', '-', $article->category_name)) . '/' . $article->slug); ?>"
                                        class="stretched-link"
                                        style="text-decoration:none; color:inherit;">

                                        <div class="news_update_card card2">
                                            <span class="badge badge-info mb"
                                                style="font-size: 0.95em; background: #007bff;"><?= strtoupper($article->category_name) ?></span>
                                            <div class="announcement_box2">
                                                <?= isset($article->created_at) ? date('Y-m-d', strtotime($article->created_at)) : '' ?>

                                                <h5 class="card-title" style="font-size:1.3em; font-weight:600;">
                                                    <?= $article->name ?>
                                                </h5>
                                                <p class="card-text mb-3" style="font-size:1.1em;">
                                                    <?= word_limiter(strip_tags($article->description), 20) ?>
                                                </p>
                                            </div>
                                            <img class="card-img-top d-announcement-img"
                                                src="<?= base_url('assets/images/news/' . $article->image) ?>"
                                                alt=" <?= $article->name ?>"
                                                onerror="this.onerror=null;this.src='<?= base_url('assets/images/news/default.jpg') ?>';">
                                        </div>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="col-12">
                            <p class="text-muted">No news found in this category.</p>
                        </div>
                    <?php endif; ?>
                </div>
                <!-- Pagination -->
                <div class="d-flex justify-content-center mt-4">
                    <?= $this->pagination->create_links(); ?>
                </div>
            </div>
        </section>

        <style>
            .news_update_card:hover {
                box-shadow: 0 8px 32px rgba(0, 0, 0, 0.12) !important;
                transform: translateY(-6px) scale(1.03);
            }
        </style>
    </div>
    </section>


    <?php $this->load->view('layouts/includes/footer'); ?>
    </div>
    <script src="<?= base_url(); ?>assets/js/jquery.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/jquery-ui.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/bootstrap.bundle.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/form-validator.min.js"></script>
    <script src="<?= base_url(); ?>assets/js/contact-form-script.js"></script>
    <script src="<?= base_url(); ?>assets/js/swiper-min.js"></script>
    <script src="<?= base_url(); ?>assets/js/jquery-magnific-popup.js"></script>
    <script src="<?= base_url(); ?>assets/js/main.js"></script>
    <script src="<?= base_url(); ?>assets/js/script.js"></script>
    <!-- Main JS -->
    <!-- partial -->
    <script src="<?= base_url(); ?>assets/js/countryList.js"></script>
    <script src="<?= base_url(); ?>assets/js/customeSelect.js"></script>
    <script src='<?= base_url(); ?>assets/js/owl.carousel.min.js'></script>
    <!-- Cursor follow mover -->
    <script src="<?= base_url(); ?>assets/js/cursor-animation.js"></script>
    <!-- parallax -->
    <script src="<?= base_url(); ?>assets/js/TweenMax.min.js"></script>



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
</body>

</html>