<?php
class sanphamM extends CI_Model
{
    public function insertsanpham($data)
    {
        return $this->db->insert('sanphams', $data);
    }
    public function selectallsanpham()
    {
        $query = $this->db->select('danhmucs.title as tendanhmuc,sanphams.*,brands.title as tenthuonghieu')->from('danhmucs')->join('sanphams', 'sanphams.danhmuc_id = danhmucs.id')->join('brands', 'brands.id = sanphams.brand_id')->get();
        return $query->result();
    }
    public function selectsanphamById($id)
    {
        $query = $this->db->get_where('sanphams', ['id' => $id]);
        return $query->row();
    }
    public function updatesanpham($id, $data)
    {
        return $this->db->update('sanphams', $data, ['id' => $id]);
    }

    public function deletesanpham($id)
    {
        return $this->db->delete('sanphams', ['id' => $id]);
    }
}
