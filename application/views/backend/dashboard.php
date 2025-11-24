<?php $this->load->view("backend/header"); ?>
<?php $this->load->view("backend/sidebar"); ?>
<div class="page-wrapper">
    <div class="message"></div>
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor"><i class="fa fa-braille" style="color:#1976d2"></i>&nbsp Dashboard</h3>
        </div>
        <div class="col-md-7 align-self-center">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?php if (
                                                            $this->session->userdata("user_type")
                                                        ) {
                                                            echo base_url() . "dashboard";
                                                        } else {
                                                            echo base_url();
                                                        } ?>">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li> &nbsp;&nbsp;|| &nbsp;&nbsp;<b
                    style="color:#FF0000"><?php echo $curr_date_time; ?></b>&nbsp;&nbsp;&nbsp;||&nbsp;&nbsp; <strong><a
                        href="<?php echo base_url(); ?>" target="_blank">Visit Site</a></strong>
            </ol>
        </div>
    </div>
    <!-- Container fluid  -->
    <!-- ============================================================== -->

    <div class="container-fluid">
        <div>&nbsp;</div>
        <!-- ============================================================== -->
        <!-- Row -->
        <div class="row">
            <!-- Column -->
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round align-self-center round-success"><i class="ti-wallet"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0">
                                    <?php echo $category_count; ?> Category
                                </h3>

                                <a href="<?php echo base_url(
                                                "admin_panel/category"
                                            ); ?>" class="text-muted m-b-0">View Category</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Column -->
            <!-- Column -->
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round align-self-center round-info"><i class="ti-user"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0">
                                    <?php echo $news_count; ?> News/Blog
                                </h3>

                                <a href="<?php echo base_url(); ?>admin_panel/News" class="text-muted m-b-0">View
                                    News/Blog</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Column -->
             <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round align-self-center round-info"><i class="ti-user"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0">
                                    <?php echo $news_count; ?> Med Category
                                </h3>

                                <a href="<?php echo base_url(); ?>med_category" class="text-muted m-b-0">View
                                    Category</a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Column -->
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round align-self-center round-danger"><i class="ti-calendar"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0">
                                    <?php echo $enquiry_count; ?> Enquiry
                                </h3>

                                <a href="<?php echo base_url(); ?>Contact" class="text-muted m-b-0">View Enquiry</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Column -->
            <!-- new column added for latest release  -->
            <div class="col-lg-4 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex flex-row">
                            <div class="round align-self-center round-success"><i class="ti-wallet"></i></div>
                            <div class="m-l-10 align-self-center">
                                <h3 class="m-b-0">
                                    <?php echo $latest_count; ?> Latest
                                </h3>

                                <a href="<?php echo base_url("admin_panel/latest"); ?>" class="text-muted m-b-0">Latest Release</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Row -->

        <!-- ============================================================== -->
    </div>

    <?php $this->load->view("backend/footer"); ?>