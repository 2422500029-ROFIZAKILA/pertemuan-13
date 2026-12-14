<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_model extends CI_Model {

    private $_table = "pesanan";

    //menampilkan semua pesanan
    public function get_all() {
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    public function get_all_psnpel() {
        $this->db->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.email');
        $this->db->from($this->_table);
        $this->db->join('pelanggan', 'pelanggan.id_pelanggan=pesanan.pelanggan_id');
        $this->db->order_by('pesanan.tanggal_pesanan', 'ASC');
        return $this->db->get()->result_array();
    }

    //mengambil detail pesanan berdasarkan id_pesanan
    public function get_by_id($id_pesanan) {
        $this->db->where('id_pesanan', $id_pesanan);
        $query = $this->db->get($this->_table);
        return $query->row_array();
    }

    //mengambil semua pesanan berdasarkan pelanggan_id
    public function get_by_pelanggan($pelanggan_id) {
        $this->db->where('pelanggan_id', $pelanggan_id);
        $query = $this->db->get($this->_table);
        return $query->result_array();
    }

    //tambah pesanan
    public function tambah($data) {
        $this->db->insert($this->_table, $data);
        if ($this->db->affected_rows() == 1) {
            return $this->db->insert_id();
        }
        return false;
    }
}