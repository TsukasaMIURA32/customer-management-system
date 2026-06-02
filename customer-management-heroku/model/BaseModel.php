<?php
require_once dirname(__FILE__) . '/../lib/DBCon.php';

class BaseModel {

    protected $db;
    protected $table;
    protected $primary = 'id';

    public function __construct() {
        $dbCon = new DBCon();
        $this->db = $dbCon->getResource();
    }

    // 一覧取得
    public function getAll(){
        $sql = "SELECT id, name FROM {$this->table} ORDER BY id";
        return $this->db->query($sql);
    }

    public function select($data){
        $stmt = $this->db->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primary} = ?"
        );
        $stmt->bind_param("i", $data['id']);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

    public function delete($data){
        $stmt = $this->db->prepare("DELETE FROM {$this->table} WHERE {$this->primary} = ?");
        $stmt->bind_param("i", $data["customer_id"]);
        $stmt->execute();
        return $stmt->affected_rows === 1;
    }
}
?>