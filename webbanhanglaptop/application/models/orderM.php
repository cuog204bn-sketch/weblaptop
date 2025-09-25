<?php
class orderM extends CI_Model
{

    public function selectorder()
    {
        $query = $this->db->select('orders.*,shipping.*')->from('orders')->join('shipping', 'orders.ship_id = shipping.id')->get();
        return $query->result();
    }
    public function selectorderdetails($order_code)
    {
        $query = $this->db->select('orders_details.soluong as qty,orders_details.order_code,orders_details.sanpham_id,sanphams.*')->from('orders_details')->join('sanphams', 'orders_details.sanpham_id = sanphams.id')
            ->where('orders_details.order_code', $order_code)->get();
        return $query->result();
    }
    public function deleteorder($order_code)
    {
        $this->db->where('order_code', $order_code);

        return $this->db->delete('orders', ['order_code' => $order_code]);
    }
    public function deleteorderdetails($order_code)
    {
        $this->db->where_in('order_code', $order_code);

        return $this->db->delete('orders_details');
    }
    public function updateorder($data, $order_code)
    {
        return $this->db->update('orders', $data, ['order_code' => $order_code]);
    }
}
