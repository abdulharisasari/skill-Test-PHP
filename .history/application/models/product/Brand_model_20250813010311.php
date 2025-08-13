<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brand_model extends MY_Model {
    protected $tableName = 'brands';
    public $primaryKey = 'id';
    protected $selectFields = '*';
}
