<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Ebook_model');
        $this->load->helper(['form', 'url']);
        $this->load->library(['session']);

        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index($page = 0) {
        $this->load->library('pagination');

        $config['base_url'] = site_url('admin/index');
        $config['total_rows'] = $this->Ebook_model->count_rows_all();
        $config['per_page'] = 10;
        $config['uri_segment'] = 3;

        $config['full_tag_open'] = '<ul class="pagination pagination-sm mb-0">';
        $config['full_tag_close'] = '</ul>';
        $config['attributes'] = ['class' => 'page-link'];

        $this->pagination->initialize($config);

        $data['ebooks'] = $this->Ebook_model->get_all($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();

        $total = $config['total_rows'];
        $start = $page + 1;
        $end = min($page + count($data['ebooks']), $total);

        $data['data_info'] = "Menampilkan {$start} - {$end} dari {$total} data";

        $this->load->view('admin/index', $data);
    }

    public function add() {
        $this->load->view('admin/form');
    }

    public function save() {
        $data = [
            'judul'     => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'penerbit'  => $this->input->post('penerbit'),
            'penulis'   => $this->input->post('penulis'),
            'jenis'     => $this->input->post('jenis'),
        ];

        $this->load->library('upload');

        // Upload cover
        $config = [
            'upload_path'   => './assets/uploads/covers/',
            'allowed_types' => 'jpg|jpeg|png',
            'max_size'      => 2048 // 2MB
        ];
        $this->upload->initialize($config);

        if (!empty($_FILES['cover']['name'])) {
            if ($_FILES['cover']['size'] > 2 * 1024 * 1024) {
                $this->session->set_flashdata('error', 'Ukuran file cover maksimal 2MB!');
                redirect('admin/add');
                return;
            }
            if ($this->upload->do_upload('cover')) {
                $data['cover'] = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', 'Gagal upload cover: ' . $this->upload->display_errors('', ''));
                redirect('admin/add');
                return;
            }
        }

        // Upload file PDF
        $config = [
            'upload_path'   => './assets/uploads/books/',
            'allowed_types' => 'pdf',
            'max_size'      => 2048 
        ];
        $this->upload->initialize($config);

        if (!empty($_FILES['file']['name'])) {
            if ($_FILES['file']['size'] > 2 * 1024 * 1024) {
                $this->session->set_flashdata('error', 'Ukuran file PDF maksimal 2MB!');
                redirect('admin/add');
                return;
            }
            if ($this->upload->do_upload('file')) {
                $data['file'] = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', 'Gagal upload file: ' . $this->upload->display_errors('', ''));
                redirect('admin/add');
                return;
            }
        }

        $this->Ebook_model->insert($data);
        $this->session->set_flashdata('success', 'Buku berhasil ditambahkan!');
        redirect('admin');
    }

    public function edit($id) {
        $data['ebook'] = $this->Ebook_model->get($id);

        if (!$data['ebook']) {
            redirect('admin');
        }

        $this->load->view('admin/form', $data);
    }

    public function update($id) {
        $ebook = $this->Ebook_model->get($id);

        if (!$ebook) {
            redirect('admin');
        }

        $data = [
            'judul'     => $this->input->post('judul'),
            'deskripsi' => $this->input->post('deskripsi'),
            'penerbit'  => $this->input->post('penerbit'),
            'penulis'   => $this->input->post('penulis'),
            'jenis'     => $this->input->post('jenis'),
        ];

        $this->load->library('upload');

        // Upload cover
        if (!empty($_FILES['cover']['name'])) {
            if ($_FILES['cover']['size'] > 2 * 1024 * 1024) {
                $this->session->set_flashdata('error', 'Ukuran file cover maksimal 2MB!');
                redirect('admin/edit/' . $id);
                return;
            }
            $config = [
                'upload_path'   => './assets/uploads/covers/',
                'allowed_types' => 'jpg|jpeg|png',
                'max_size'      => 2048
            ];
            $this->upload->initialize($config);

            if ($this->upload->do_upload('cover')) {
                if ($ebook->cover) unlink('./assets/uploads/covers/' . $ebook->cover);
                $data['cover'] = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', 'Gagal upload cover: ' . $this->upload->display_errors('', ''));
                redirect('admin/edit/' . $id);
                return;
            }
        }

        // Upload file PDF
        if (!empty($_FILES['file']['name'])) {
            if ($_FILES['file']['size'] > 2 * 1024 * 1024) {
                $this->session->set_flashdata('error', 'Ukuran file PDF maksimal 2MB!');
                redirect('admin/edit/' . $id);
                return;
            }
            $config = [
                'upload_path'   => './assets/uploads/books/',
                'allowed_types' => 'pdf',
                'max_size'      => 2048
            ];
            $this->upload->initialize($config);

            if ($this->upload->do_upload('file')) {
                if ($ebook->file) unlink('./assets/uploads/books/' . $ebook->file);
                $data['file'] = $this->upload->data('file_name');
            } else {
                $this->session->set_flashdata('error', 'Gagal upload file: ' . $this->upload->display_errors('', ''));
                redirect('admin/edit/' . $id);
                return;
            }
        }

        $this->Ebook_model->update($id, $data);
        $this->session->set_flashdata('success', 'Buku berhasil diperbarui!');
        redirect('admin');
    }

    public function delete($id) {
        $ebook = $this->Ebook_model->get_by_id($id);

        if ($ebook) {
            if ($ebook->file) unlink('./assets/uploads/books/' . $ebook->file);
            if ($ebook->cover) unlink('./assets/uploads/covers/' . $ebook->cover);
            $this->Ebook_model->delete($id);
        }

        $this->session->set_flashdata('success', 'Buku berhasil dihapus!');
        redirect('admin');
    }
}