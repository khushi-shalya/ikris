<?php
defined("BASEPATH") or exit("No direct script access allowed");

class Contact extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->model("news_model");
        $this->load->model("employee_model");
        $this->load->model("login_model");
        $this->load->model("settings_model");
        $this->load->helper(["url", "text"]);
        $this->load->library("session");
        $this->load->library("email"); // Load CI email library
        $this->load->model("Contact_model");
    }

    // public function submit()
    // {
    //     $data = [
    //         'name'    => $this->input->post('name'),
    //         'email'   => $this->input->post('email'),
    //         'mobile'  => $this->input->post('phone'),
    //         'message' => $this->input->post('message')
    //     ];

    //     // Save to DB
    //     $this->Contact_model->insert_query($data);

    //     // ---- Email Config (server mail / sendmail) ----
    //     $config = [
    //         'protocol' => 'mail',   // or 'sendmail' if your host supports it
    //         'mailtype' => 'html',
    //         'charset'  => 'utf-8',
    //         'wordwrap' => TRUE
    //     ];
    //     $this->email->initialize($config);

    //     // ---- Compose Email ----
    //     $this->email->from('noreply@yourdomain.com', 'Website Contact Form');
    //     $this->email->to('info@ikrispharmanetwork.com'); // Your Gmail inbox

    //     $this->email->subject('New Contact Query');
    //     $this->email->message("
    //         <h3>New Contact Form Submission</h3>
    //         <p><strong>Name:</strong> {$data['name']}</p>
    //         <p><strong>Email:</strong> {$data['email']}</p>
    //         <p><strong>Mobile:</strong> {$data['mobile']}</p>
    //         <p><strong>Message:</strong><br>{$data['message']}</p>
    //     ");

    //     // ---- Send ----
    //     if ($this->email->send()) {
    //         $this->session->set_flashdata("success", "Your message has been sent successfully!");
    //     } else {
    //         $this->session->set_flashdata("error", "Sorry, your message could not be sent.");
    //     }

    //     // Redirect to thank you page
    //     redirect(base_url('pages/thanku'));
    // }

    //old
    public function submit()
    {
        // Load form validation library
        $this->load->library('form_validation');

        // Validation rules
        $this->form_validation->set_rules(
            'name',
            'Name',
            'required|regex_match[/^[A-Za-z\s]{2,40}$/]|trim|xss_clean',
            ['regex_match' => 'Name must contain only alphabets and spaces.']
        );
        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email|trim|xss_clean'
        );
        $this->form_validation->set_rules(
            'phone',
            'Phone',
            'required|regex_match[/^\+[0-9]{1,4}[ ]?[0-9]{6,12}$/]|trim|xss_clean',
            ['regex_match' => 'Enter a valid phone number with country code.']
        );
        $this->form_validation->set_rules(
            'message',
            'Message',
            'required|max_length[250]|trim|xss_clean',
            ['max_length' => 'Message cannot exceed 250 characters.']
        );

        // Run validation
        if ($this->form_validation->run() == FALSE) {
            // Reload view with errors
            $this->load->view('contact_form');
            return;
        }

        // ✅ Safe sanitized input
        $data = [
            'name'       => strip_tags($this->input->post('name', true)),
            'email'      => strip_tags($this->input->post('email', true)),
            'mobile'     => strip_tags($this->input->post('phone', true)),
            'message'    => strip_tags($this->input->post('message', true)),
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Save to DB
        $this->Contact_model->insert_query($data);

        // ===== Send Thank You Email =====
        // $config = [
        //     'protocol'     => 'smtp',
        //     'smtp_host'    => 'smtp.hostinger.com',
        //     'smtp_port'    => 587,
        //     'smtp_user'    => 'smtp@ikrispharmanetwork.in',
        //     'smtp_pass'    => 'd5YF?@M?@Wc2025',
        //     'smtp_crypto'  => 'tls',
        //     'mailtype'     => 'html',
        //     'charset'      => 'utf-8',
        //     'newline'      => "\r\n",
        //     'crlf'         => "\r\n"
        // ];
        $config = [
            'protocol'     => 'smtp',
            'smtp_host'    => 'smtp.hostinger.com',
            'smtp_port'    => 587,
            'smtp_user'    => 'queryform@ikrispharmanetwork.in',
            'smtp_pass'    => 'zL6~r5E@2025',
            'smtp_crypto'  => 'tls',
            'mailtype'     => 'html',
            'charset'      => 'utf-8',
            'newline'      => "\r\n",
            'crlf'         => "\r\n"
        ];




        $this->email->initialize($config);

        // From must match SMTP user
        $this->email->from('queryform@ikrispharmanetwork.in', 'Ikris Pharma Network');
        $this->email->to($data['email']); // send to user

        $this->email->subject('Thank You for Contacting Us');
        $this->email->message("
            <p>Dear {$data['name']},</p>
            <p>Thank you for contacting <b>Ikris Pharma Network</b>. We have received your enquiry and will get back to you soon.</p>
            <p>Regards,<br>Ikris Pharma Network Team</p>
        ");

        if (!$this->email->send()) {
            echo $this->email->print_debugger(); // debugging
            exit;
        }

        $this->session->set_flashdata('success', 'Your enquiry has been submitted successfully.');
        redirect(base_url('thanku'));
    }

    // new
    // public function submit()
    // {
    //     $this->load->library('form_validation');

    //     // ===== Validation Rules =====
    //     $this->form_validation->set_rules(
    //         'name',
    //         'Name',
    //         'required|regex_match[/^[A-Za-z\s]+$/]|min_length[3]|max_length[20]',
    //         [
    //             'required'    => 'Please enter your %s',
    //             'regex_match' => 'Only letters and spaces are allowed in %s',
    //             'min_length'  => '%s must be at least 3 characters',
    //             'max_length'  => '%s cannot exceed 20 characters'
    //         ]
    //     );

    //     $this->form_validation->set_rules(
    //         'email',
    //         'Email',
    //         'required|valid_email|max_length[30]|callback_valid_email_domain',
    //         [
    //             'required'    => 'Please enter your %s',
    //             'valid_email' => 'Enter a valid %s address',
    //             'max_length'  => '%s cannot exceed 30 characters'
    //         ]
    //     );

    //     $this->form_validation->set_rules(
    //         'phone',
    //         'Phone',
    //         'required|regex_match[/^[0-9]{10,15}$/]',
    //         [
    //             'required'    => 'Please enter your %s number',
    //             'regex_match' => 'Enter a valid %s (10–15 digits only)'
    //         ]
    //     );

    //     $this->form_validation->set_rules(
    //         'message',
    //         'Message',
    //         'required|min_length[10]|max_length[300]|callback_max_words',
    //         [
    //             'required'   => 'Please enter your %s',
    //             'min_length' => '%s must be at least 10 characters',
    //             'max_length' => '%s cannot exceed 300 characters'
    //         ]
    //     );

    //     // ===== Run Validation =====
    //     if ($this->form_validation->run() == FALSE) {
    //         // Reload form with validation errors
    //         $this->load->view('thanku');
    //         return;
    //     }

    //     // ===== Collect Validated Data =====
    //     $data = [
    //         'name'       => $this->input->post('name', TRUE),
    //         'email'      => $this->input->post('email', TRUE),
    //         'mobile'     => $this->input->post('phone', TRUE),
    //         'message'    => $this->input->post('message', TRUE),
    //         'created_at' => date('Y-m-d H:i:s')
    //     ];

    //     // ===== Save to DB =====
    //     $this->Contact_model->insert_query($data);

    //     // ===== Send Thank You Email =====
    //     $config = [
    //         'protocol'    => 'smtp',
    //         'smtp_host'   => 'smtp.hostinger.com',
    //         'smtp_port'   => 587,
    //         'smtp_user'   => 'smtp@ikrispharmanetwork.in',
    //         'smtp_pass'   => 'd5YF?@M?@Wc2025',
    //         'smtp_crypto' => 'tls',
    //         'mailtype'    => 'html',
    //         'charset'     => 'utf-8',
    //         'newline'     => "\r\n",
    //         'crlf'        => "\r\n"
    //     ];

    //     $this->email->initialize($config);
    //     $this->email->from('smtp@ikrispharmanetwork.in', 'Ikris Pharma Network');
    //     $this->email->to($data['email']); // send to user

    //     $this->email->subject('Thank You for Contacting Us');
    //     $this->email->message("
    //     <p>Dear {$data['name']},</p>
    //     <p>Thank you for contacting <b>Ikris Pharma Network</b>. We have received your enquiry and will get back to you soon.</p>
    //     <p>Regards,<br>Ikris Pharma Network Team</p>
    // ");

    //     if (!$this->email->send()) {
    //         echo $this->email->print_debugger(); // debug email errors
    //         exit;
    //     }

    //     $this->session->set_flashdata('success', 'Your enquiry has been submitted successfully.');
    //     redirect(base_url('thanku'));
    // }



    // public function sendMail()
    // {
    //     if ($this->input->post()) {
    //         $data = [
    //             'name'       => $this->input->post('name'),
    //             'email'      => $this->input->post('email'),
    //             'mobile'     => $this->input->post('mobile'),
    //             'country'    => $this->input->post('country'),
    //             'department' => $this->input->post('featured'), // radio button
    //             'message'    => $this->input->post('message'),
    //             'from_page'  => $this->input->post('from_page'),

    //         ];

    //         // Save form data
    //         $this->Contact_model->insert_query($data);

    //         // Redirect to thank you page
    //         redirect(base_url('thanku'));
    //     } else {
    //         show_error("Invalid form submission.");
    //     }
    // }

    public function sendMail()
    {
        $this->load->library('form_validation');

        $this->form_validation->set_rules(
            'name',
            'Name',
            'required|regex_match[/^[A-Za-z\s]{2,90}$/]|trim|strip_tags',
            ['regex_match' => 'Name must contain only alphabets and spaces.']
        );
        $this->form_validation->set_rules(
            'email',
            'Email',
            'required|valid_email|trim|strip_tags'
        );
        $this->form_validation->set_rules(
            'mobile',
            'Mobile',
            'required|regex_match[/^[0-9]{10,20}$/]|trim|strip_tags',
            ['regex_match' => 'Enter a valid mobile number.']
        );
        $this->form_validation->set_rules(
            'country',
            'Country',
            'required|regex_match[/^[A-Za-z\s]{2,50}$/]|trim|strip_tags'
        );
        $this->form_validation->set_rules(
            'message',
            'Message',
            'required|min_length[10]|max_length[200]|trim|strip_tags'
        );

        if ($this->form_validation->run() == FALSE) {
            // Validation failed → reload form with errors
            $this->load->view('contact_form');
            return;
        }


        $data = [
            'name'       => strip_tags($this->input->post('name', true)),
            'email'      => strip_tags($this->input->post('email', true)),
            'mobile'     => strip_tags($this->input->post('mobile', true)),
            'country'    => strip_tags($this->input->post('country', true)),
            'department' => strip_tags($this->input->post('featured', true)),
            'message'    => strip_tags($this->input->post('message', true)),
            'from_page'  => strip_tags($this->input->post('from_page', true)),
            'created_at' => date('Y-m-d H:i:s')
        ];

        // Save form data to query table
        $this->Contact_model->insert_query($data);

        // ---- Email Config ----
        $config = [
            'protocol'     => 'smtp',
            'smtp_host'    => 'smtp.hostinger.com',
            'smtp_port'    => 587,
            'smtp_user'    => 'queryform@ikrispharmanetwork.in',  // your SMTP user
            'smtp_pass'    => 'zL6~r5E@2025',             // your SMTP password
            'smtp_crypto'  => 'tls',
            'mailtype'     => 'html',
            'charset'      => 'utf-8',
            'newline'      => "\r\n",
            'crlf'         => "\r\n"
        ];

        $this->email->initialize($config);

        // Compose email
        $this->email->from('queryform@ikrispharmanetwork.in', 'Ikris Pharma Network');
        $this->email->to($data['email']); // send to user

        $this->email->subject('Thank You for Contacting Us');
        $this->email->message("
            <p>Dear {$data['name']},</p>
            <p>Thank you for contacting <b>Ikris Pharma Network</b>. We have received your enquiry and will get back to you soon.</p>
            <p>Regards,<br>Ikris Pharma Network Team</p>
        ");

        if (!$this->email->send()) {
            // show error details during testing
            echo $this->email->print_debugger();
            exit;
        }
        redirect(base_url('thanku'));
        // Success message
        $this->session->set_flashdata('success', 'Your enquiry has been submitted successfully.');
        //redirect($_SERVER['HTTP_REFERER']); // back to same page
    }




    public function index()
    {
        $data["contacts"] = $this->Contact_model->getAllContacts();
        $this->load->view("backend/contact_list", $data);
    }

    public function delete($id)
    {
        $this->Contact_model->deleteContact($id);
        $this->session->set_flashdata("success", "Contact deleted successfully!");
        redirect("contact");
    }

    public function view($id)
    {
        $data['contact'] = $this->Contact_model->getContactById($id);
        if ($data['contact']) {
            $this->load->view('backend/contact_view', $data);
        } else {
            show_404(); // If contact not found
        }
    }
    public function bulk_delete()
    {
        $ids = $this->input->post('ids');
        if (!empty($ids)) {
            $this->Contact_model->bulkDelete($ids);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'No IDs selected']);
        }
    }
}
