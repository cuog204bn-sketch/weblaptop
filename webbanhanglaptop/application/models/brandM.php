<?php
class brandM extends CI_Model
{
    public function insertbrand($data)
    {
        return $this->db->insert('brands', $data);
    }
    public function selectbrand()
    {
        $query = $this->db->get('brands');
        return $query->result();
    }
    public function selectbrandById($id)
    {
        $query = $this->db->get_where('brands', ['id' => $id]);
        return $query->row();
    }
    public function updatebrand($id, $data)
    {
        return $this->db->update('brands', $data, ['id' => $id]);
    }

    public function deletebrand($id)
    {
        return $this->db->delete('brands', ['id' => $id]);
    }
}
