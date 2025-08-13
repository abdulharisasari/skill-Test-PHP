<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Brand_model', 'brand');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->load->view('brand/index');
    }

    public function read_json()
    {
        $brands = $this->brand->get_all();
        header('Content-Type: application/json');
        echo json_encode($brands);
    }

    public function create()
    {
        $this->form_validation->set_rules('brand_name', 'Brand Name', 'required');
        $this->form_validation->set_rules('sap_name', 'SAP Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $data = [
            'brand_name' => $this->input->post('brand_name'),
            'sap_name' => $this->input->post('sap_name'),
            'principal_id' => $this->input->post('principal_id'),
            'origin' => $this->input->post('origin'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $insert = $this->brand->insert($data);
        echo json_encode(['status' => $insert, 'message' => $insert ? 'Brand created' : 'Create failed']);
    }

    public function update($id)
    {
        $this->form_validation->set_rules('brand_name', 'Brand Name', 'required');
        $this->form_validation->set_rules('sap_name', 'SAP Name', 'required');

        if ($this->form_validation->run() == FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return;
        }

        $data = [
            'brand_name' => $this->input->post('brand_name'),
            'sap_name' => $this->input->post('sap_name'),
            'principal_id' => $this->input->post('principal_id'),
            'origin' => $this->input->post('origin'),
        ];

        $update = $this->brand->update($id, $data);
        echo json_encode(['status' => $update, 'message' => $update ? 'Brand updated' : 'Update failed']);
    }

    public function delete($id)
    {
        $delete = $this->brand->delete($id);
        echo json_encode(['status' => $delete, 'message' => $delete ? 'Brand deleted' : 'Delete failed']);
    }
}
