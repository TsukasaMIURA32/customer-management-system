<?php
require_once dirname(__FILE__) . '/../lib/DBCon.php';
require_once dirname(__FILE__) . '/BaseModel.php';

class CompanyModel extends BaseModel{
    protected $dbCon;
    protected $table = 'companies';

    // // コンストラクタ
    // public function __construct() {
    //     parent::__construct();
    // }

    // 会社一覧取得
    // public function getAll(){
    //     $sql = "SELECT id, name FROM {$this->table} ORDER BY id";
    //     return $this->db->query($sql);
    // }
    
    // public function select($data){
    //     $stmt = $this->db->prepare(
    //         "SELECT * FROM {$this->table} WHERE {$this->primary} = ?"
    //     );
    //     $stmt->bind_param("i", $data['id']);
    //     $stmt->execute();

    //     return $stmt->get_result();
    // }

    // 会社取得
    public function existsById(int $id): bool{
        $sql = "SELECT 1 FROM {$this->table} WHERE id = ? LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("i", $id);
        $stmt->execute();
        return $stmt->get_result()->num_rows > 0;
    }
}
