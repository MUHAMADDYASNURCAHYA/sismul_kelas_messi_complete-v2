<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('M_welcome');
        $this->load->library(['session', 'form_validation', 'upload']);
        $this->load->helper(['url', 'form', 'file']);
    }

    public function index() {
        $data['home_post'] = $this->M_welcome->read();
        $this->load->view('header');
        $this->load->view('home', $data);
        $this->load->view('footer');
    }

    public function post($id) {
        $data['post'] = $this->M_welcome->read($id);
        if (!$data['post']) {
            show_404();
        }
        $this->load->view('header');
        $this->load->view('post', $data);
        $this->load->view('footer');
    }

    public function login() {
        if ($this->session->userdata('logged_in')) {
            redirect(base_url());
        }
        $this->load->view('header');
        $this->load->view('login');
        $this->load->view('footer');
    }

    public function proses_login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        if ($username === 'admin' && $password === 'admin123') {
            $this->session->set_userdata('logged_in', TRUE);
            $this->session->set_userdata('admin', $username);
            $this->session->set_flashdata('success', 'Selamat datang kembali, Admin!');
            redirect(base_url());
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah!');
            redirect('welcome/login');
        }
    }

    public function logout() {
        $this->session->unset_userdata(['logged_in', 'admin']);
        $this->session->sess_destroy();
        redirect(base_url());
    }

    public function create() {
        if (!$this->session->userdata('logged_in')) {
            redirect('welcome/login');
        }

        $this->form_validation->set_rules('name', 'Judul Karya', 'required');
        $this->form_validation->set_rules('description', 'Deskripsi Karya', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('header');
            $this->load->view('create');
            $this->load->view('footer');
        } else {
            // Upload Thumbnail
            $config_thumb['upload_path'] = './upload/thumbnail/';
            $config_thumb['allowed_types'] = 'jpg|jpeg|png|gif';
            $config_thumb['max_size'] = 5120;
            $this->upload->initialize($config_thumb);
            if (!$this->upload->do_upload('thumbnail')) {
                $this->session->set_flashdata('error', 'Gagal upload thumbnail: ' . $this->upload->display_errors());
                redirect('welcome/create');
            }
            $thumb_data = $this->upload->data();

            // Upload Video
            $config_vid['upload_path'] = './upload/video/';
            $config_vid['allowed_types'] = 'mp4|mkv|avi|mov';
            $config_vid['max_size'] = 102400;
            $this->upload->initialize($config_vid);
            if (!$this->upload->do_upload('filename')) {
                @unlink('./upload/thumbnail/' . $thumb_data['file_name']);
                $this->session->set_flashdata('error', 'Gagal upload video: ' . $this->upload->display_errors());
                redirect('welcome/create');
            }
            $vid_data = $this->upload->data();

            // Upload Audio
            $config_aud['upload_path'] = './upload/audio/';
            $config_aud['allowed_types'] = 'mp3|wav|ogg|m4a';
            $config_aud['max_size'] = 20480;
            $this->upload->initialize($config_aud);
            if (!$this->upload->do_upload('audio')) {
                @unlink('./upload/thumbnail/' . $thumb_data['file_name']);
                @unlink('./upload/video/' . $vid_data['file_name']);
                $this->session->set_flashdata('error', 'Gagal upload audio: ' . $this->upload->display_errors());
                redirect('welcome/create');
            }
            $aud_data = $this->upload->data();

            $this->M_welcome->create($vid_data['file_name'], $aud_data['file_name'], $thumb_data['file_name']);
            $this->session->set_flashdata('success', 'Karya multimedia berhasil dipublikasikan!');
            redirect(base_url());
        }
    }

    private function _handle_optional_upload($field, $subdir, $allowed_types, $max_size, $old_filename, $redirect_url, $label) {
        if (empty($_FILES[$field]['name'])) {
            return $old_filename;
        }
        $this->upload->initialize([
            'upload_path'   => './upload/' . $subdir . '/',
            'allowed_types' => $allowed_types,
            'max_size'      => $max_size,
        ]);
        if (!$this->upload->do_upload($field)) {
            $this->session->set_flashdata('error', 'Gagal upload ' . $label . ': ' . $this->upload->display_errors());
            redirect($redirect_url);
        }
        if (!empty($old_filename)) {
            @unlink('./upload/' . $subdir . '/' . $old_filename);
        }
        return $this->upload->data('file_name');
    }

    public function update($id) {
        if (!$this->session->userdata('logged_in')) {
            redirect('welcome/login');
        }

        $post = $this->M_welcome->read($id);
        if (!$post) {
            show_404();
        }
        $this->form_validation->set_rules('name', 'Judul Karya', 'required');
        $this->form_validation->set_rules('description', 'Deskripsi Karya', 'required');

        if ($this->form_validation->run() == FALSE) {
            $data['post'] = $post;
            $this->load->view('header');
            $this->load->view('update', $data);
            $this->load->view('footer');
        } else {
            $redirect_url = 'welcome/update/' . $id;
            $thumb_name = $this->_handle_optional_upload('thumbnail', 'thumbnail', 'jpg|jpeg|png|gif', 5120, $post->thumbnail, $redirect_url, 'thumbnail');
            $vid_name   = $this->_handle_optional_upload('filename', 'video', 'mp4|mkv|avi|mov', 102400, $post->filename, $redirect_url, 'video');
            $aud_name   = $this->_handle_optional_upload('audio', 'audio', 'mp3|wav|ogg|m4a', 20480, $post->audio, $redirect_url, 'audio');

            $this->M_welcome->update($id, $vid_name, $aud_name, $thumb_name);
            $this->session->set_flashdata('success', 'Karya multimedia berhasil diperbarui!');
            redirect('welcome/post/' . $id);
        }
    }

    public function delete($id) {
        if (!$this->session->userdata('logged_in')) {
            redirect('welcome/login');
        }
        $post = $this->M_welcome->read($id);
        if ($post) {
            @unlink('./upload/thumbnail/' . $post->thumbnail);
            @unlink('./upload/video/' . $post->filename);
            @unlink('./upload/audio/' . $post->audio);
            $this->M_welcome->delete($id);
        }
        $this->session->set_flashdata('success', 'Karya multimedia berhasil dihapus.');
        redirect(base_url());
    }
}
