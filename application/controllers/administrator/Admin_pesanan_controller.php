<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_pesanan_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        is_admin_logged_in();
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');
    }

    public function index() {
        $list_pesanan = $this->pesanan_model->get_all_psnpel();

        //lampirkan item + status pembayaran untuk tiap pesanan
        foreach ($list_pesanan as &$pesanan) {
            $id_pesanan = $pesanan['id_pesanan'];
            $pesanan['items'] =
                $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
            $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $pesanan['status_pembayaran'] = $pembayaran ? $pembayaran['status'] : 'Menunggu Pembayaran';
        }
        unset($pesanan);

        $data['list_pesanan'] = $list_pesanan;
        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/index', $data);
        $this->load->view('administrator/templates/footer');
    }

    public function cetak_struk($id_pesanan = null) {
        if (empty($id_pesanan) || !ctype_digit((string) $id_pesanan)) {
            show_404();
            return;
        }

        $pesanan = $this->pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            show_404();
            return;
        }

        //ambil data pelanggan via join agar ada nama
        $detail_pesanan = $this->db
            ->select('pesanan.*, pelanggan.nama_pelanggan, pelanggan.alamat, pelanggan.kota')
            ->from('pesanan')
            ->join('pelanggan', 'pelanggan.id_pelanggan=pesanan.pelanggan_id')
            ->where('pesanan.id_pesanan', $id_pesanan)
            ->get()->row_array();

        $data['pesanan'] = $detail_pesanan;
        $data['items'] = $this->pesanan_produk_model->get_detailpesanan($id_pesanan);
        $data['pembayaran'] = $this->pembayaran_model->get_by_pesanan($id_pesanan);

        $this->load->view('administrator/templates/header');
        $this->load->view('administrator/templates/sidebar');
        $this->load->view('administrator/pesanan/cetak_struk', $data);
        $this->load->view('administrator/templates/footer');
    }
}