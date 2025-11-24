<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Patent_Medicines extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model("Patent_Medicines_model");
        $this->load->model("employee_model");
        $this->load->model("login_model");
        $this->load->model("settings_model");

        $this->load->helper(["url", "text"]);
        $this->load->library(["session", "form_validation", "upload", "pagination"]);
    }

    // MAIN ADMIN PAGE
    public function index()
    {
        return $this->adminIndex();
    }

    public function adminIndex($offset = 0)
    {
        if ($this->session->userdata("user_login_access") != 1) {
            redirect(base_url("login"), "refresh");
        }

        $id = $this->session->userdata("user_login_id");
        $data['basicinfo']     = $this->employee_model->GetBasic($id);
        $data['settingsvalue'] = $this->settings_model->GetSettingsValue();

        // Pagination
        $config['base_url'] = base_url('med_category');
        $config['total_rows'] = $this->Med_Category_model->countAll();
        $config['per_page'] = 15;
        $config['uri_segment'] = 3;
        $this->pagination->initialize($config);

        $data['categories'] = $this->Med_Category_model->getPaginated($config['per_page'], $offset);

        $this->load->view("backend/header", $data);
        $this->load->view("backend/category_list", $data);
        $this->load->view("backend/footer");
    }

    // INSERT CATEGORY
    public function insert()
    {
        $data = $this->input->post();
        $data["createdAt"] = date("Y-m-d H:i:s");

        // VALIDATION
        $this->form_validation->set_rules("name", "Category Name", "required|trim|min_length[2]");
        $this->form_validation->set_rules("category", "Category Type", "required");

        if (!$this->form_validation->run()) {
            $this->session->set_flashdata("error", validation_errors());
            redirect("med_category");
        }

        if (empty($data["status"])) {
            $data["status"] = "active";
        }

        // IMAGE UPLOAD
        $upload_path = FCPATH . "assets/images/category/";

        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }

        $config = [
            "upload_path" => $upload_path,
            "allowed_types" => "jpg|jpeg|png|gif|webp|avif",
            "file_name" => time() . "_" . uniqid(),
            "max_size" => 20480,
        ];

        $this->upload->initialize($config);

        if ($this->upload->do_upload("image")) {
            $uploadData = $this->upload->data();
            $data["image"] = $uploadData["file_name"];
        } else {
            $data["image"] = "";
        }

        // SAVE TO DB
        $this->Med_Category_model->insertCategory($data);

        $this->session->set_flashdata("success", "Category added successfully!");
        redirect("med_category");
    }

    // DELETE CATEGORY
    public function delete($id)
    {
        $this->Med_Category_model->deleteCategory($id);
        $this->session->set_flashdata("success", "Category deleted successfully!");
        redirect("med_category");
    }
}
