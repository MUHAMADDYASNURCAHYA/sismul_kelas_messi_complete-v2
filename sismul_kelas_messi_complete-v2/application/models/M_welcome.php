<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_welcome extends CI_Model {

    public function create($filename, $audio, $thumbnail) {
        $data = [
            'name'        => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE),
            'filename'    => $filename,
            'audio'       => $audio,
            'thumbnail'   => $thumbnail
        ];
        return $this->db->insert('post', $data);
    }

    public function read($id = FALSE) {
        if ($id === FALSE) {
            return $this->db->order_by('id', 'DESC')->get('post')->result_array();
        }
        return $this->db->get_where('post', ['id' => $id])->row();
    }

    public function update($id, $filename, $audio, $thumbnail) {
        $data = [
            'name'        => $this->input->post('name', TRUE),
            'description' => $this->input->post('description', TRUE),
            'filename'    => $filename,
            'audio'       => $audio,
            'thumbnail'   => $thumbnail
        ];
        return $this->db->where('id', $id)->update('post', $data);
    }

    public function delete($id) {
        return $this->db->where('id', $id)->delete('post');
    }
}
