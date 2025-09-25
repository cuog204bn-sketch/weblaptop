<?php
class loginM extends CI_Model
{
    public function checklogin($email, $password)
    {
        $query = $this->db->where('email', $email)->where('password', $password)->get('user');
        return $query->result();
    }
    public function checklogincustomer($email, $password)
    {
        $query = $this->db->where('email', $email)->where('password', $password)->get('taikhoans');
        return $query->result();
    }
    public function newcustomer($data)
    {
        return $this->db->insert('taikhoans', $data);
    }
    public function newshipping($data)
    {
        $this->db->insert('shipping', $data);
        return $ship_id = $this->db->insert_id();
    }
    public function insert_order($data_order)
    {
        return $this->db->insert('orders', $data_order);
    }
    public function insert_orders_details($data_orders_details)
    {
        return $this->db->insert('orders_details', $data_orders_details);
    }
}
