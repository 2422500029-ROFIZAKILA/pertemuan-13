<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Pesanan_controller extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('keranjang_model');
        $this->load->model('keranjang_produk_model');
        $this->load->model('produk_model');
        $this->load->model('produk_gambar_model');
        $this->load->model('pesanan_model');
        $this->load->model('pesanan_produk_model');
        $this->load->model('pembayaran_model');
        if (!$this->session->has_userdata('pelanggan_login')) {
            redirect('login');
            die;
        }
    }

    /*
    public function index() {
        // ambil id pelanggan dari session
        $pelanggan_id = $this->session->userdata('id');
        // cek apakah ada pesanan yang sudah dibuat oleh pelanggan tersebut
        $pesanan = $this->pesanan_model->get_by_pelanggan($pelanggan_id);
        if (!$pesanan) {
            $this->session->set_flashdata('message', '<div class="alert alert-info">Anda belum memiliki pesanan.</div>');
            redirect('keranjang');
            return;
        }

        $data['pesanan'] = [];
        foreach ($pesanan as $item) {
            $id_pesanan = $item['id_pesanan'];
            $pesanan_produk = $this->pesanan_produk_model->get_by_id_pesanan($id_pesanan);
            $produk_data = [];
            foreach ($pesanan_produk as $produk_item) {
                $produk = $this->produk_model->get_by_id($produk_item['produk_id']);
                if ($produk) {
                    // ambil gambar produk
                    $gambar_produk = $this->produk_gambar_model->get_by_produk_id($produk_item['produk_id']);
                    $produk_item['harga'] = $produk['harga'];
                    $produk_item['nama_produk'] = $produk['nama'];
                    $produk_item['gambar'] = !empty($gambar_produk) ? base_url('uploads/produk/' . $gambar_produk[0]['nama_gambar']) : null;
                    $produk_data[] = $produk_item;
                }
            }
            $item['produk'] = $produk_data;
            $data['pesanan'][] = $item;
        }
        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }
    */

    public function index() {
        // ambil id pelanggan dari session
        $pelanggan_id = $this->session->userdata('id');

        // cek apakah ada pesanan yang sudah dibuat oleh pelanggan tersebut
        $pesanan = $this->pesanan_model->get_by_pelanggan($pelanggan_id);

        if (!$pesanan) {
            $this->session->set_flashdata('message', '<div class="alert alert-info">Anda Belum Memiliki Pesanan</div>');
            redirect('keranjang');
            return;
        }

        $data['pesanan'] = [];
        foreach ($pesanan as $item) {
            $id_pesanan = $item['id_pesanan'];
            $pesanan_produk = $this->pesanan_produk_model->get_by_id_pesanan($id_pesanan);

            $produk_data = [];
            $total_per_pesanan = 0;

            foreach ($pesanan_produk as $produk_item) {
                $produk = $this->produk_model->get_by_id($produk_item['produk_id']);
                if ($produk) {
                    $gambar_produk = $this->produk_gambar_model->get_by_produk_id($produk_item['produk_id']);
                    $harga = isset($produk['harga']) ? (float) $produk['harga'] : 0;
                    $jumlah = isset($produk_item['jumlah']) ? (int) $produk_item['jumlah'] : 0;
                    $subtotal = $harga * $jumlah;

                    $produk_item['harga'] = $harga;
                    $produk_item['nama_produk'] = $produk['nama'];
                    $produk_item['subtotal'] = $subtotal;
                    $produk_item['gambar'] = !empty($gambar_produk) ? base_url('uploads/produk/' . $gambar_produk[0]['nama_gambar']) : null;

                    $total_per_pesanan += $subtotal;
                    $produk_data[] = $produk_item;
                }
            }

            $pembayaran = $this->pembayaran_model->get_by_pesanan($id_pesanan);
            $item['produk'] = $produk_data;
            $item['jumlah_jenis_produk'] = count($produk_data);
            $item['total_tampil'] = !empty($item['total_pesanan']) ? $item['total_pesanan'] : $total_per_pesanan;
            $item['status_pembayaran'] = $pembayaran ? $pembayaran['status'] : 'Menunggu Pembayaran';
            $data['pesanan'][] = $item;
        }

        $this->load->view('ecom/template/header');
        $this->load->view('ecom/pesanan', $data);
        $this->load->view('ecom/template/footer');
    }

    public function tambah_pesanan() {
        $pelanggan_id = $this->session->userdata('id');
        $id_keranjang = $this->input->post('keranjang_id');
        // cek apakah ada id keranjang di table keranjang dan apakah id keranjang tersebut milik pelanggan yang login
        $keranjang = $this->keranjang_model->getKeranjangByIdAndPelanggan($id_keranjang, $pelanggan_id);
        if (!$keranjang) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Keranjang Tidak Ditemukan.</div>');
            redirect('keranjang');
            return;
        }
        // jika ada, ambil semau data keranjang produk berdasarkan id keranjang
        $keranjang_produk = $this->keranjang_produk_model->get_by_keranjang($id_keranjang);
        // input data pesanan
        $data_pesanan = [
            'pelanggan_id' => $pelanggan_id,
            'tanggal_pesanan' => date('Y-m-d H:i:s'),
            'total_pesanan' => $keranjang['total'],
        ];

        $id_pesanan = $this->pesanan_model->tambah($data_pesanan);
        if (!$id_pesanan) {
            $this->session->set_flashdata('message', '<div class="alert alert-danger">Gagal Menambahkan Pesanan.</div>');
            redirect('keranjang');
            return;
        }

        // data produk disini isinya pesanan_id, produk_id dan jumlah.
        // $data_produk = [];
        foreach ($keranjang_produk as $item) {
            $data_produk = [
                'pesanan_id' => $id_pesanan,
                'produk_id' => $item['produk_id'],
                'jumlah' => $item['jumlah'],
            ];
            // update stok produk
            $produk = $this->produk_model->get_by_id($item['produk_id']);
            if ($produk) {
                $stok_baru = $produk['stok'] - $item['jumlah'];
                if ($stok_baru < 0) {
                    $this->session->set_flashdata('message', '<div class="alert alert-danger">Stok Produk Tidak Cukup.</div>');
                    redirect('keranjang');
                    return;
                }
                $this->produk_model->ubah(['stok' => $stok_baru], $item['produk_id']);
            }
            // input data pesanan produk
            $this->pesanan_produk_model->tambah($data_produk);
        }

        // hapus juga keranjang produk
        $this->keranjang_produk_model->hapus($id_keranjang);
        // hapus keranjang
        $this->keranjang_model->hapus($id_keranjang);
        $this->session->set_flashdata('message', '<div class="alert alert-success">Pesanan Berhasil Dibuat.</div>');
        redirect('pesanan');
    }
}