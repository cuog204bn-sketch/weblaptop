<?php
class IndexM extends CI_Model
{

    public function gettrangdanhmuc()
    {
        $query = $this->db->get_where('danhmucs', ['status' => 1]);
        return $query->result();
    }
    public function gettrangbrand()
    {
        $query = $this->db->get_where('brands', ['status' => 1]);
        return $query->result();
    }
    public function getallsanpham()
    {
        $query = $this->db->get_where('sanphams', ['status' => 1]);
        return $query->result();
    }
    public function getdanhmucsanpham($id)
    {
        $query = $this->db->select('danhmucs.title as tendanhmuc,sanphams.*,brands.title as tenthuonghieu')->from('danhmucs')->join('sanphams', 'sanphams.danhmuc_id = danhmucs.id')->join('brands', 'brands.id = sanphams.brand_id')
            ->where('sanphams.danhmuc_id', $id)->get();
        return $query->result();
    }
    public function getbrandsanpham($id)
    {
        $query = $this->db->select('danhmucs.title as tendanhmuc,sanphams.*,brands.title as tenthuonghieu')->from('danhmucs')->join('sanphams', 'sanphams.danhmuc_id = danhmucs.id')->join('brands', 'brands.id = sanphams.brand_id')
            ->where('sanphams.brand_id', $id)->get();
        return $query->result();
    }
    public function getchitietsanpham($id)
    {
        $query = $this->db->select('danhmucs.title as tendanhmuc,sanphams.*,brands.title as tenthuonghieu')->from('danhmucs')->join('sanphams', 'sanphams.danhmuc_id = danhmucs.id')->join('brands', 'brands.id = sanphams.brand_id')
            ->where('sanphams.id', $id)->get();
        return $query->result();
    }
    public function getbrandtitle($id)
    {
        $query =  $this->db->select('brands.*');
        $this->db->from('brands');
        $this->db->limit('1');
        $this->db->where('brands.id', $id);
        $query = $this->db->get();
        $result = $query->row();
        return $title = $result->title;
    }
    public function gettitledanhmuc($id)
    {
        $query =  $this->db->select('danhmucs.*');
        $this->db->from('danhmucs');
        $this->db->limit('1');
        $this->db->where('danhmucs.id', $id);
        $query = $this->db->get();
        $result = $query->row();
        return $title = $result->title;
    }
    public function getsanphambykeyword($keyword)
    {
        $query = $this->db->select('danhmucs.title as tendanhmuc,sanphams.*,brands.title as tenthuonghieu')->from('danhmucs')->join('sanphams', 'sanphams.danhmuc_id = danhmucs.id')->join('brands', 'brands.id = sanphams.brand_id')
            ->like('sanphams.title', $keyword)->get();
        return $query->result();
    }
}
