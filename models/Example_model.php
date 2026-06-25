<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Example_model — lives in models/ at the project root.
 * Load in any controller with: $this->load->model('Example_model');
 *
 * Delete or rename this file once you create your own models.
 */
class Example_model extends CI_Model {

    protected $table = 'examples';

    public function get_all() {
        return $this->db->get($this->table)->result();
    }

    public function get($id) {
        return $this->db->get_where($this->table, ['id' => $id])->row();
    }

    public function insert(array $data) {
        $this->db->insert($this->table, $data);
        return $this->db->insert_id();
    }

    public function update($id, array $data) {
        return $this->db->where('id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->delete($this->table, ['id' => $id]);
    }
}
