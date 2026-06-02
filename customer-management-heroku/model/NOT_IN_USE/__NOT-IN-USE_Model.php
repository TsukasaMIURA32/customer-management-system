<?php
    abstract class ModelAB{
        protected $dbCon;
        protected $table;
        protected $primary;
        protected $inputName;

        // コンストラクタ
        public function __construct() {
            $DBCon = new DBCon();
            $this->dbCon = $DBCon->getResource();
        }

        abstract public function insert($data);
        abstract public function search();
        abstract public function delete($data);
        abstract public function select($id);
        abstract public function update($data);
    
    }

?>