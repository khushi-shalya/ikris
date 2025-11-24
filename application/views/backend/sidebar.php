<aside class="left-sidebar">
    <!-- Sidebar scroll-->
    <div class="scroll-sidebar">
        <!-- User profile -->
        <?php
        $id = $this->session->userdata("user_login_id");
        $basicinfo = $this->employee_model->GetBasic($id);

        // ✅ Add this block to avoid null errors
        if (!is_object($basicinfo)) {
            $basicinfo = (object) [
                'first_name' => '',
                'last_name' => '',
                'em_image' => '',
                'em_email' => '',
                'em_id' => ''
            ];
        }
        ?>

        <div class="user-profile">
            <!-- User profile image -->
            <div class="profile-img">
                <!--<img src="<?php echo base_url(); ?>assets/images/iris_logo.png" height="50" alt="Ikris Pharma Network" />-->
                <!-- this is blinking heartbit-->
                <div class="notify setpos"> <span class="heartbit"></span> <span class="point"></span> </div>
            </div>

            <!-- User profile text-->
            <div class="profile-text">
                <h5>
                    <?php
                    $name = trim($basicinfo->first_name . ' ' . $basicinfo->last_name);
                    echo !empty($name) ? $name : 'Guest';
                    ?>
                </h5>
                <!-- <a href="<?= base_url('login/logout'); ?>" data-toggle="tooltip" title="Logout">
                    <i class="mdi mdi-power"></i>
                </a> -->
                <!-- <a href="<?php echo site_url('/logout'); ?>" class="btn btn-danger">Logout</a> -->

                <a href="<?php echo site_url('logout'); ?>" title="Logout">
                    <i class="fas fa-sign-out-alt"></i>
                </a>









                <!-- <a href="<?php echo base_url(); ?>login/logout" class="" data-toggle="tooltip" title="Logout"><i
                        class="mdi mdi-power"></i></a> -->
            </div>
        </div>
        <!-- End User profile text-->
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav">
            <ul id="sidebarnav">
                <li class="nav-devider"></li>
                <li> <a href="<?php if (
                                    $this->session->userdata("user_type")
                                ) {
                                    echo base_url() . "dashboard";
                                } else {
                                    echo base_url();
                                } ?>"><i class="fa fa-braille" style="color:#1976d2"></i><span class="hide-menu">Dashboard
                        </span></a></li>
                <!--<li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"><i class="mdi mdi-account-multiple"></i><span class="hide-menu">Employees </span></a>
                            <ul aria-expanded="false" class="collapse">
                                <li><a href="<?php echo base_url(); ?>employee/Employees">Employees </a></li>
                            </ul>
                        </li>-->
                <li>
                    <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"
                        href="javascript:void(0);">
                        <i class="mdi mdi-view-list"></i>
                        <span class="hide-menu">Category</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="<?= base_url() ?>admin_panel/category">Category</a></li>
                    </ul>
                </li>

                <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"
                        href="<?php echo base_url(); ?>"><i class="mdi mdi-newspaper"></i><span
                            class="hide-menu">News/Blog </span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="<?php echo base_url(); ?>admin_panel/News">News/Blog</a></li>
                        <li><a href="<?php echo base_url(); ?>admin_panel/latest_news">Latest News</a></li>
                    </ul>

                </li>
                <li> <a class="has-arrow waves-effect waves-dark" href="#" aria-expanded="false"
                        href="<?php echo base_url(); ?>"><i class="mdi mdi-comment-question-outline"></i><span
                            class="hide-menu">Enquiry </span></a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="<?php echo base_url(); ?>Contact">Enquiry</a></li>
                    </ul>

                </li>

                <!-- new latest release section -->

                </li>
                <li>
                    <a class="has-arrow waves-effect waves-dark" href="javascript:void(0);" aria-expanded="false">
                        <i class="mdi mdi-view-list"></i>
                        <span class="hide-menu">Footer</span>
                    </a>
                    <ul aria-expanded="false" class="collapse">
                        <li><a href="<?= base_url() ?>admin_panel/latest">Footer Latest</a></li>
                    </ul>
                </li>

            </ul>
        </nav>
        <!-- End Sidebar navigation -->
    </div>
    <!-- End Sidebar scroll-->
</aside>