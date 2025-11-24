<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper("text");
        $this->load->database();
    }

    public function index()
    {

        // Fetch latest 3 news (any category)
        $this->db->order_by('createdAt', 'DESC');
        $this->db->limit(3);
        $data['latest_news'] = $this->db->get('news')->result_array();

        $data["page"] = "Ikris Home";
        $this->load->view("home/ikrishome", $data);
    }
}
