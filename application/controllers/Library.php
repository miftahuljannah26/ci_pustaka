<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Library extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Ebook_model');
    }

    public function index() {
        $this->load->library('pagination');

        $config['base_url'] = site_url('library/index');
        $config['total_rows'] = $this->Ebook_model->count_all(); // Total semua ebook
        $config['per_page'] = 4;
        $config['uri_segment'] = 3;

        // Styling pagination (Bootstrap)
        $config['full_tag_open'] = '<ul class="pagination justify-content-center">';
        $config['full_tag_close'] = '</ul>';
        $config['attributes'] = ['class' => 'page-link'];
        $config['cur_tag_open'] = '<li class="page-item active"><span class="page-link">';
        $config['cur_tag_close'] = '</span></li>';
        $config['num_tag_open'] = '<li class="page-item">';
        $config['num_tag_close'] = '</li>';
        $config['prev_tag_open'] = '<li class="page-item">';
        $config['prev_tag_close'] = '</li>';
        $config['next_tag_open'] = '<li class="page-item">';
        $config['next_tag_close'] = '</li>';

        $this->pagination->initialize($config);

        $page = ($this->uri->segment(3)) ? $this->uri->segment(3) : 0;

        $data['ebooks'] = $this->Ebook_model->get_all($config['per_page'], $page);
        $data['pagination'] = $this->pagination->create_links();

        // Hitung info tampil
        $start = $page + 1;
        $end = ($page + $config['per_page'] > $config['total_rows']) 
                ? $config['total_rows'] 
                : $page + count($data['ebooks']);

        $data['showing_info'] = "Menampilkan {$start} - {$end} dari {$config['total_rows']} data";

        $this->load->view('library/index', $data);
    }

    public function detail($id)
    {
        $ebook = $this->Ebook_model->get_by_id($id);

        if (!$ebook) {
            show_404();
        }

        $data['ebook'] = $ebook;
        $this->load->view('library/detail', $data);
    }
}