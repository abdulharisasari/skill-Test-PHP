<?php class Brand_model extends MY_Model {
	protected $tableName = 'brands';
	protected $resultMode = 'object';
	public $primaryKey = 'id';	
	protected $selectFields = "a.*";
	protected $joinFields = array(
	);
	
}?>