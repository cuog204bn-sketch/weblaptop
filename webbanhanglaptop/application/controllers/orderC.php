<?php
defined('BASEPATH') or exit('No direct script access allowed');

class OrderC extends CI_Controller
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
        $this->load->model('orderM');
        $data['order'] = $this->orderM->selectorder();
        $this->load->view('order/list', $data);
        $this->load->view('admin_template/footer');
    }
    public function view($order_code)
    {
        $this->checkLogin();
        $this->load->view('admin_template/header');
        $this->load->view('admin_template/navbar');
        $this->load->model('orderM');
        $data['orders_details'] = $this->orderM->selectorderdetails($order_code);
        $this->load->view('order/view', $data);
        $this->load->view('admin_template/footer');
    }
    public function delete_order($order_code)
    {
        $this->checkLogin();
        $this->load->model('orderM');
        $del = $this->orderM->deleteorder($order_code);
        $del_order_details = $this->orderM->deleteorderdetails($order_code);
        if ($del) {
            $this->session->set_flashdata('success', 'Xóa đơn hàng thành công');
            redirect(base_url('order/list'));
        } else {
            $this->session->set_flashdata('error', 'Xóa đơn hàng thất bại');
            redirect(base_url('order/list'));
        }
    }
    public function process()
    {
        $value = $this->input->post('value');
        $order_code = $this->input->post('order_code');
        $this->load->model('orderM');

        $data = array(
            'status' => $value
        );
        $this->orderM->updateorder($data, $order_code);
    }
}
