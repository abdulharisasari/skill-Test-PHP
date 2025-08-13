<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand_model extends CI_Model {
    public $primaryKey = 'id';

    public function __construct() {
        parent::__construct();
    }

    public function read($param) {
        // contoh dummy data
        return [
            'data' => [
                ['id' => 1, 'brand_name' => 'Brand A'],
                ['id' => 2, 'brand_name' => 'Brand B'],
            ]
        ];
    }
}
