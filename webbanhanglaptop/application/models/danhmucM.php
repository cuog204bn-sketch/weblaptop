<?php
class danhmucM extends CI_Model
{
    public function insertdanhmuc($data)
    {
        return $this->db->insert('danhmucs', $data);
    }
    public function selectdanhmuc()
    {
        $query = $this->db->get('danhmucs');
        return $query->result();
    }
    public function selectdanhmucById($id)
    {
        $query = $this->db->get_where('danhmucs', ['id' => $id]);
        return $query->row();
    }
    /*************  ✨ Codeium Command ⭐  *************/
    /**
     * Cập nhật Danh Mục
     *
     * @param int $id ID của Danh Mục
     * @param array $data Mảng chứa dữ liệu được cập nhật
     * @return bool
     */
    /******  d4ef7618-e261-4977-8e5b-96664839e6be  *******/
    public function updatedanhmuc($id, $data)
    {
        return $this->db->update('danhmucs', $data, ['id' => $id]);
    }

    public function deletedanhmuc($id)
    {
        return $this->db->delete('danhmucs', ['id' => $id]);
    }
}
