<?php
defined('BASEPATH') or exit('No direct script access allowed');

class BrandC extends CI_Controller
{

    public function checkLogin()
    {
        if (!$this->session->userdata('LoggedIn')) {
            redirect(base_url('/login'));
        }
    }
    public function index()
    {
        $this->checkLogin();
        $this->load->view('admin_template/header');
        $this->load->view('admin_template/navbar');
        $this->load->model('brandM');
        $data['brands'] = $this->brandM->selectbrand();
        $this->load->view('brand/list', $data);
        $this->load->view('admin_template/footer');
    }
    public function create()
    {
        $this->checkLogin();
        $this->load->view('admin_template/header');
        $this->load->view('admin_template/navbar');
        $this->load->view('brand/create');
        $this->load->view('admin_template/footer');
    }
    public function store()
    {
        $this->form_validation->set_rules('title', 'Danh Mục Thương Hiệu', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('slug', 'Slug', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('mota', 'Mô Tả', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        if ($this->form_validation->run() == TRUE) {

            //upload anh
            $ori_filename = $_FILES['image']['name'];
            $new_name = time() . "" . str_replace('', '-', $ori_filename);
            $config = [
                'upload_path' => './uploads/brand',
                'allowed_types' => 'gif|jpg|png|jpeg',
                'file_name' => $new_name,

            ];
            $this->load->library('upload', $config);
            if (! $this->upload->do_upload('image')) {
                $error = array('error' => $this->upload->display_errors());
                $this->load->view('admin_template/header');
                $this->load->view('admin_template/navbar');
                $this->load->view('brand/create', $error);
                $this->load->view('admin_template/footer');
            } else {
                $brand_filename = $this->upload->data('file_name');
                $data = [
                    'title' => $this->input->post('title'),
                    'mota' => $this->input->post('mota'),
                    'slug' => $this->input->post('slug'),
                    'status' => $this->input->post('status'),
                    'image' => $brand_filename

                ];
                $this->load->model('brandM');
                $this->brandM->insertbrand($data);
                $this->session->set_flashdata('success', 'Thêm Danh Mục Thương Hiệu Thành Công');
                redirect(base_url('brand/list'));
            }
        } else {
            $this->create();
        }
    }
    public function edit($id)
    {
        $this->checkLogin();
        $this->load->view('admin_template/header');
        $this->load->view('admin_template/navbar');

        $this->load->model('brandM');
        $data['brand'] = $this->brandM->selectbrandById($id);

        $this->load->view('brand/edit', $data);
        $this->load->view('admin_template/footer');
    }


    //upadte


    public function update($id)
    {
        $this->form_validation->set_rules('title', 'Danh Mục Thương Hiệu', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('slug', 'Slug', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('mota', 'Mô Tả', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        if ($this->form_validation->run() == TRUE) {

            if (!empty($_FILES['image']['name'])) {

                //upload anh
                $ori_filename = $_FILES['image']['name'];
                $new_name = time() . "" . str_replace('', '-', $ori_filename);
                $config = [
                    'upload_path' => './uploads/brand',
                    'allowed_types' => 'gif|jpg|png|jpeg',
                    'file_name' => $new_name,

                ];
                $this->load->library('upload', $config);
                if (! $this->upload->do_upload('image')) {
                    $error = array('error' => $this->upload->display_errors());
                    $this->load->view('admin_template/header');
                    $this->load->view('admin_template/navbar');
                    $this->load->view('brand/create', $error);
                    $this->load->view('admin_template/footer');
                } else {
                    $brand_filename = $this->upload->data('file_name');
                    $data = [
                        'title' => $this->input->post('title'),
                        'mota' => $this->input->post('mota'),
                        'slug' => $this->input->post('slug'),
                        'status' => $this->input->post('status'),
                        'image' => $brand_filename

                    ];
                }
            } else {
                $data = [
                    'title' => $this->input->post('title'),
                    'mota' => $this->input->post('mota'),
                    'slug' => $this->input->post('slug'),
                    'status' => $this->input->post('status'),

                ];
            }
            $this->load->model('brandM');
            $this->brandM->updatebrand($id, $data);
            $this->session->set_flashdata('success', 'Cập Nhật Danh Mục Thương Hiệu Thành Công');
            redirect(base_url('brand/list'));
        } else {
            $this->edit($id);
        }
    }
    /*************  ✨ Codeium Command ⭐  *************/
    /**
     * Xóa thương hiệu
     *
     * @param int $id ID của thương hiệu
     * @return void
     */
    /******  adf87f2f-5b9a-4861-aebd-2d64cbe69140  *******/
    public function delete($id)
    {
        $this->load->model('brandM');
        $this->brandM->deletebrand($id);
        $this->session->set_flashdata('success', 'Xóa Thương Hiệu Thành Công');
        redirect(base_url('brand/list'));
    }
}
