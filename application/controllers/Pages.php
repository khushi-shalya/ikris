<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Pages extends CI_Controller
{
    public function thanku()
    {
        $this->load->view('thanku');
    }

    public function about_us()
    {
        $data["page"] = "About Us";
        $this->load->view("pages/about-us", $data);
    }
    public function contact_us()
    {
        $data["page"] = "Contact Us";
        $this->load->view("pages/contact-us", $data);
    }

    public function privacy()
    {
        $data["page"] = "Privacy Policy";
        $this->load->view("pages/privacy", $data);
    }
    public function disclaimer()
    {
        $data["page"] = "Disclaimer";
        $this->load->view("pages/disclaimer", $data);
    }
    public function career()
    {
        $data["page"] = "Career";
        $this->load->view("pages/career", $data);
    }
    public function adverse_event_reporting()
    {
        $data["page"] = "Adverse Event Reporting";
        $this->load->view("pages/adverse-event-reporting", $data);
    }
    public function resources()
    {
        $data["page"] = "Resources";
        $this->load->view("pages/resources", $data);
    }
    public function partners()
    {
        $data["page"] = "Partners";
        $this->load->view("pages/partners", $data);
    }
    public function service_named_patient_management()
    {
        $data["page"] = "Service Named Patient Management";
        $this->load->view("pages/service-named-patient-management", $data);
    }
    public function service_clinical_trial_sourcing()
    {
        $data["page"] = "Service Clinical Trial Sourcing";
        $this->load->view("pages/service-clinical-trial-sourcing", $data);
    }
    public function service_named_patient_medicines()
    {
        $data["page"] = "Service Named Patient Medicines";
        $this->load->view("pages/service-named-patient-medicines", $data);
    }
    //newly added
    public function service_indian_generic_medicines()
    {
        $data["page"] = "Service Indian Generic Medicines";
        $this->load->view("pages/service-indian-generic-medicines", $data);
    }
    public function service_real_world_data()
    {
        $data["page"] = "Service Real World Data";
        $this->load->view("pages/service-real-world-data", $data);
    }
    public function our_product_triokris()
    {
        $data["page"] = "Our Product Triokris";
        $this->load->view("pages/our-product-triokris", $data);
    }

    public function newsletter()
    {
        $data["page"] = "Newsletter";
        $this->load->view("pages/newsletter", $data);
    }
    public function news_and_updates()
    {
        $data["page"] = "News and Updates";
        $this->load->view("pages/news-and-updates", $data);
    }
    public function newsdata()
    {
        $data["page"] = "News Data";
        $this->load->view("pages/news-data", $data);
    }
    public function ikris_health_plus()
    {
        $data["page"] = "Ikris Health Plus";
        $this->load->view("pages/ikris-health-plus", $data);
    }
    public function index()
    {
        $data["page"] = "Home";
        $this->load->view("home/ikrishome", $data);
    }
    public function news_details()
    {
        $data["page"] = "News Details";
        $this->load->view("pages/news-details", $data);
    }
    public function home()
    {
        $data["page"] = "home";
        $this->load->view("pages/home", $data);
    }
}
