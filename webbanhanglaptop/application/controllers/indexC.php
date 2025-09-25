<?php
defined('BASEPATH') or exit('No direct script access allowed');

class indexC extends CI_Controller
{
	public $data;
	/**
	 * Constructor for the indexC class.
	 *
	 * Loads the indexM model and initializes the 'danhmuc' and 'brand' data
	 * for use in views.
	 */

	public function __construct()
	{
		parent::__construct();
		$this->load->model('indexM');
		$this->load->library('cart');
		$this->data['danhmucs'] = $this->indexM->gettrangdanhmuc();
		$this->data['brand'] = $this->indexM->gettrangbrand();
		$this->load->library('pagination');
	}
	public function index()
	{
		// liên kết cấu hình tùy chỉnh
		$config = array();
		$config["base_url"] = base_url() . '/pagination/index';
		$config['total_rows'] = ceil($this->IndexModel->countAllProduct()); //đếm tất cả sản phẩm //8 //hàm trần làm tròn phân trang 
		$config["per_page"] = 3; // dừng trang 3 sản phẩm
		$config["uri_segment"] = 2; //lấy hiện tại số trang
		$config['use_page_numbers'] = TRUE; //trang có số
		$config['full_tag_open'] = '<ul class="pagination">';
		$config['full_tag_close'] = '</ul>';
		$config['first_link'] = 'Đầu tiên';
		$config['first_tag_open'] = '<li>';
		$config['first_tag_close'] = '</li>';
		$config['last_link'] = 'Cuối cùng';
		$config['last_tag_open'] = '<li>';
		$config['last_tag_close'] = '</li>';
		$config['cur_tag_open'] = '<li class="active"><a>';
		$config['cur_tag_close'] = '</a></li>';
		$config['num_tag_open'] = '<li>';
		$config['num_tag_close'] = '</li>';
		$config['next_tag_open'] = '<li>';
		$config['next_tag_close'] = '</li>';
		$config['prev_tag_open'] = '<li>';
		$config['prev_tag_close'] = '</li>';
		// kết thúc liên kết cấu hình tùy chỉnh
		$this->pagination->initialize($config); //tự động tạo trang
		$this->page = ($this->uri->segment(2)) ? $this->uri->segment(2) : 0; //trang hiện tại đang hoạt động 
		$this->data["links"] = $this->pagination->create_links(); //tự động tạo liên kết phân trang dựa trên trang hiện tại
		$this->data['allproduct_pagination'] = $this->IndexModel->getIndexPagination($config["per_page"], $this->page);
		// phân trang
		// $this->data['allsanphams'] = $this->indexM->getallsanpham();

		$this->load->view('pages/teamplate/header', $this->data);
		$this->load->view('pages/teamplate/slider');

		$this->load->view('pages/home', $this->data);
		$this->load->view('pages/teamplate/footer');
	}
	public function danhmuc($id)
	{
		$this->data['danhmuc_sanpham'] = $this->indexM->getdanhmucsanpham($id);
		$this->data['title'] = $this->indexM->gettitledanhmuc($id);
		$pageTitle = $this->data['title'];

		$this->load->view('pages/teamplate/header', $this->data);
		// $this->load->view('pages/teamplate/slider');

		$this->load->view('pages/danhmuc', $this->data);
		$this->load->view('pages/teamplate/footer');
	}
	public function brand($id)
	{
		$this->data['brand_sanpham'] = $this->indexM->getbrandsanpham($id);
		$this->data['title'] = $this->indexM->getbrandtitle($id);

		$this->load->view('pages/teamplate/header', $this->data);
		// $this->load->view('pages/teamplate/slider');

		$this->load->view('pages/brand', $this->data);
		$this->load->view('pages/teamplate/footer');
	}
	public function sanpham($id)
	{
		$this->data['chitiet_sanpham'] = $this->indexM->getchitietsanpham($id);

		$this->load->view('pages/teamplate/header', $this->data);
		// $this->load->view('pages/teamplate/slider');

		$this->load->view('pages/chitietsanpham', $this->data);
		$this->load->view('pages/teamplate/footer');
	}
	public function thanks()
	{

		$this->load->view('pages/teamplate/header', $this->data);
		// $this->load->view('pages/teamplate/slider');

		$this->load->view('pages/thanks');
		$this->load->view('pages/teamplate/footer');
	}
	public function giohang()
	{

		$this->load->view('pages/teamplate/header', $this->data);
		// $this->load->view('pages/teamplate/slider');

		$this->load->view('pages/giohang');
		$this->load->view('pages/teamplate/footer');
	}
	public function checkout()
	{
		if ($this->session->userdata('LoggedInCustomer') && $this->cart->contents()) {
			$this->load->view('pages/teamplate/header', $this->data);
			// $this->load->view('pages/teamplate/slider');

			$this->load->view('pages/checkout');
			$this->load->view('pages/teamplate/footer');
		} else {
			redirect(base_url() . 'gio-hang');
		}
	}
	public function addcart()
	{
		$sp_id = $this->input->post('sp_id');
		$slg = $this->input->post('slg');
		$this->data['chitiet_sanpham'] = $this->indexM->getchitietsanpham($sp_id);

		//dat hang
		foreach ($this->data['chitiet_sanpham'] as $key => $sp) {

			$cart = array(
				'id'      => $sp->id,
				'qty'     => $slg,
				'price'   => $sp->price,
				'name'    => $sp->title,
				'options' => array('image' => $sp->image)
			);
		}
		$this->cart->insert($cart);
		redirect(base_url() . 'gio-hang', 'refresh');
	}
	public function updatecartitem()
	{
		$rowid = $this->input->post('rowid');
		$quantity = $this->input->post('quantity');
		foreach ($this->cart->contents() as $items) {
			if ($items['rowid'] == $rowid) {
				$cart = array(
					'rowid'   => $rowid,
					'qty'     => $quantity,
				);
			}
		}

		$this->cart->update($cart);
		// redirect(base_url() . 'gio-hang', 'refresh');
		redirect($_SERVER['HTTP_REFERER']);
	}
	public function deletecart()
	{
		$this->cart->destroy();
		redirect(base_url() . 'gio-hang', 'refresh');
	}
	public function deleteitem($rowid)
	{
		$this->cart->remove($rowid);
		redirect(base_url() . 'gio-hang', 'refresh');
	}
	public function login()
	{

		$this->load->view('pages/teamplate/header');
		// $this->load->view('pages/teamplate/slider');

		$this->load->view('pages/login');
		$this->load->view('pages/teamplate/footer');
	}
	public function login_customer()
	{
		$this->form_validation->set_rules('email', 'Email', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('password', 'Password', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		if ($this->form_validation->run() == TRUE) {
			$email = $this->input->POST('email');
			$password = md5($this->input->POST('password'));
			$this->load->model('loginM');

			$result = $this->loginM->checklogincustomer($email, $password);
			if (($result) > 0) {
				$session_array = [
					'id' => $result[0]->id,
					'name' => $result[0]->name,
					'email' => $result[0]->email,

				];
				$this->session->set_userdata('LoggedInCustomer', $session_array);
				$this->session->set_flashdata('success', 'Đăng Nhập Thành Công');
				redirect(base_url('/checkout'));
			} else {
				$this->session->set_flashdata('error', 'Đăng Nhập Không Thành Công Kiểm Tra Email hoặc PassWord');
				redirect(base_url('/dang-nhap'));
			}
		} else {
			$this->login();
		}
	}
	public function dang_ky()
	{
		$this->form_validation->set_rules('email', 'Email', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('password', 'Password', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('phone', 'Số Điện Thoại', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('name', 'Họ Và Tên', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('address', 'Địa Chỉ', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);

		if ($this->form_validation->run() == TRUE) {
			$email = $this->input->POST('email');
			$password = md5($this->input->POST('password'));
			$phone = $this->input->POST('phone');
			$adress = $this->input->POST('address');
			$name = $this->input->POST('name');
			$data = array(
				'name' => $name,
				'email' => $email,
				'password' => $password,
				'address' => $adress,

				'phone' => $phone

			);
			$this->load->model('loginM');

			$result = $this->loginM->newcustomer($data);
			if ($result) {
				$session_array = [

					'name' => $name,
					'email' => $email

				];
				$this->session->set_userdata('LoggedInCustomer', $session_array);
				$this->session->set_flashdata('success', 'Đăng Nhập Thành Công');
				redirect(base_url('/checkout'));
			} else {
				$this->session->set_flashdata('error', 'Đăng Nhập Không Thành Công Kiểm Tra Email hoặc PassWord');
				redirect(base_url('/dang-nhap'));
			}
		} else {
			$this->login();
		}
	}
	public function confirm_checkout()
	{
		$this->form_validation->set_rules('email', 'Email', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('phone', 'Số Điện Thoại', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('name', 'Họ Và Tên', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);
		$this->form_validation->set_rules('address', 'Địa Chỉ', 'trim|required', ['required' => 'Bạn Phải Cung Cấp %s ']);

		if ($this->form_validation->run() == TRUE) {
			$email = $this->input->POST('email');
			$hinhthucthanhtoan = $this->input->POST('hinhthucthanhtoan');
			$phone = $this->input->POST('phone');
			$adress = $this->input->POST('address');
			$name = $this->input->POST('name');
			$data = array(
				'name' => $name,
				'email' => $email,
				'method' => $hinhthucthanhtoan,
				'address' => $adress,
				'phone' => $phone

			);
			$this->load->model('loginM');


			$result = $this->loginM->newshipping($data);
			if ($result) {
				//order
				$order_code = rand(00, 9999);
				$data_order = array(
					'order_code' => $order_code,
					'ship_id' => $result,
					'status' => 1

				);
				$insert_order = $this->loginM->insert_order($data_order);
				//order detail
				foreach ($this->cart->contents() as $item) {
					$data_orders_details = array(
						'order_code' => $order_code,
						'sanpham_id' => $item['id'],
						'soluong' => $item['qty']

					);
					$insert_orders_details = $this->loginM->insert_orders_details($data_orders_details);
				}

				$this->session->set_flashdata('success', 'Xác Nhận Thanh Toán Đặt Hàng Thành Công');
				$this->cart->destroy();

				redirect(base_url('/thanks'));
			} else {
				$this->session->set_flashdata('error', 'Xác Nhận Thanh Toán Đơn Hàng Không Thành Công');
				redirect(base_url('/checkout'));
			}
		} else {
			$this->checkout();
		}
	}
	public function dang_xuat()
	{
		$this->session->set_flashdata('success', 'Đăng Xuất Thành Công');
		$this->session->unset_userdata('LoggedInCustomer');

		redirect(base_url('/dang-nhap'));
	}
	public function tim_kiem()
	{
		if (isset($_GET['keyword']) && ($_GET['keyword'] != '')) {
			$keyword = $_GET['keyword'];
		}
		$this->data['sanphams'] = $this->indexM->getsanphambykeyword($keyword);
		$this->data['title'] = $keyword;
		$this->config->config["pageTitle"] = 'Tìm Kiếm' . $keyword;

		$this->load->view('pages/teamplate/header', $this->data);
		// $this->load->view('pages/teamplate/slider');

		$this->load->view('pages/timkiem', $this->data);
		$this->load->view('pages/teamplate/footer');
	}
}
