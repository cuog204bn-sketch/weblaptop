<?php
defined('BASEPATH') or exit('No direct script access allowed');

class sanphamC extends CI_Controller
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
        $this->load->model('sanphamM');
        $data['sanphams'] = $this->sanphamM->selectallsanpham();
        $this->load->view('sanpham/list', $data);
        $this->load->view('admin_template/footer');
    }
    public function create()
    {
        $this->checkLogin();
        $this->load->view('admin_template/header');
        $this->load->view('admin_template/navbar');
        //goibrand
        $this->load->model('brandM');
        $data['brands'] = $this->brandM->selectbrand();
        //goidanhmuc
        $this->load->model('danhmucM');
        $data['danhmucs'] = $this->danhmucM->selectdanhmuc();

        $this->load->view('sanpham/create', $data);
        $this->load->view('admin_template/footer');
    }
    public function store()
    {
        $this->form_validation->set_rules('title', 'Danh Mục Thương Hiệu', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('price', 'Giá Sản Phẩm', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('slug', 'Slug', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('soluong', 'Số Lượng', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('mota', 'Mô Tả', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        if ($this->form_validation->run() == TRUE) {

            //upload anh
            $ori_filename = $_FILES['image']['name'];
            $new_name = time() . "" . str_replace('', '-', $ori_filename);
            $config = [
                'upload_path' => './uploads/sanpham',
                'allowed_types' => 'gif|jpg|png|jpeg',
                'file_name' => $new_name,

            ];
            $this->load->library('upload', $config);
            if (! $this->upload->do_upload('image')) {
                $error = array('error' => $this->upload->display_errors());
                $this->load->view('admin_template/header');
                $this->load->view('admin_template/navbar');
                $this->load->view('sanpham/create', $error);
                $this->load->view('admin_template/footer');
            } else {
                $sp_filename = $this->upload->data('file_name');
                $data = [
                    'title' => $this->input->post('title'),
                    'price' => $this->input->post('price'),
                    'mota' => $this->input->post('mota'),
                    'slug' => $this->input->post('slug'),
                    'soluong' => $this->input->post('soluong'),
                    'danhmuc_id' => $this->input->post('danhmuc_id'),
                    'brand_id' => $this->input->post('brand_id'),
                    'status' => $this->input->post('status'),
                    'image' => $sp_filename

                ];
                $this->load->model('sanphamM');
                $this->sanphamM->insertsanpham($data);
                $this->session->set_flashdata('success', 'Thêm Sản Phẩm Thành Công');
                redirect(base_url('sanpham/list'));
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
        $data['brands'] = $this->brandM->selectbrand();
        //goidanhmuc
        $this->load->model('danhmucM');
        $data['danhmucs'] = $this->danhmucM->selectdanhmuc();

        $this->load->model('sanphamM');
        $data['sanphams'] = $this->sanphamM->selectsanphamById($id);

        $this->load->view('sanpham/edit', $data);
        $this->load->view('admin_template/footer');
    }


    //upadte


    public function update($id)
    {
        $this->form_validation->set_rules('title', 'Danh Mục', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('slug', 'Slug', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('price', 'Giá Sản Phẩm', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        $this->form_validation->set_rules('soluong', 'Số Lượng', 'trim|required', ['required' => 'BạnPhải Điền %s ']);
        $this->form_validation->set_rules('mota', 'Mô Tả', 'trim|required', ['required' => 'Bạn Phải Điền %s ']);
        if ($this->form_validation->run() == TRUE) {

            if (!empty($_FILES['image']['name'])) {

                //upload anh
                $ori_filename = $_FILES['image']['name'];
                $new_name = time() . "" . str_replace('', '-', $ori_filename);
                $config = [
                    'upload_path' => './uploads/sanpham',
                    'allowed_types' => 'gif|jpg|png|jpeg',
                    'file_name' => $new_name,

                ];
                $this->load->library('upload', $config);
                if (! $this->upload->do_upload('image')) {
                    $error = array('error' => $this->upload->display_errors());
                    $this->load->view('admin_template/header');
                    $this->load->view('admin_template/navbar');
                    $this->load->view('sanpham/edit/', $id, $error);
                    $this->load->view('admin_template/footer');
                } else {
                    $sp_filename = $this->upload->data('file_name');
                    $data = [
                        'title' => $this->input->post('title'),
                        'price' => $this->input->post('price'),
                        'mota' => $this->input->post('mota'),
                        'slug' => $this->input->post('slug'),
                        'soluong' => $this->input->post('soluong'),
                        'danhmuc_id' => $this->input->post('danhmuc_id'),
                        'brand_id' => $this->input->post('brand_id'),
                        'status' => $this->input->post('status'),
                        'image' => $sp_filename

                    ];
                }
            } else {
                $data = [
                    'title' => $this->input->post('title'),
                    'price' => $this->input->post('price'),
                    'mota' => $this->input->post('mota'),
                    'soluong' => $this->input->post('soluong'),
                    'danhmuc_id' => $this->input->post('danhmuc_id'),
                    'brand_id' => $this->input->post('brand_id'),
                    'slug' => $this->input->post('slug'),
                    'status' => $this->input->post('status'),

                ];
            }
            $this->load->model('sanphamM');
            $this->sanphamM->updatesanpham($id, $data);
            $this->session->set_flashdata('success', 'Cập Nhật Sản Phẩm Thành Công');
            redirect(base_url('sanpham/list'));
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
        $this->load->model('sanphamM');
        $this->sanphamM->deletesanpham($id);
        $this->session->set_flashdata('success', 'Xóa Sản Phẩm Thành Công');
        redirect(base_url('sanpham/list'));
    }
}
