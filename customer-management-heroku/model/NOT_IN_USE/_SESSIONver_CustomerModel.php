<?php

require_once dirname(__FILE__) . '/../lib/DBCon.php';
// require_once dirname(__FILE__) . "/Model.php";

class CustomerModel {
    protected $table = "customers";
    protected $primary = "id";
    protected $inputName = "customer_id";

        // コンストラクタ
        public function __construct() {
            $DBCon = new DBCon();
            $this->dbCon = $DBCon->getResource();
        }

    //emailアドレスの存在チェック
    public function existsByEmail(String $email): bool{
        $sql = "SELECT 1 FROM customers WHERE email = ? LIMIT 1;";
        $stmt = $this->dbCon->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        return $result->num_rows > 0;
    }

    public function insert($data) {
        $stmt = $this->dbCon->prepare(
            "INSERT INTO customers
            (name_kanji, name_kana, email, phone_number, gender, birthday, company_id)
            VALUES (?, ?, ?, ?, ?, ?, ?)"
        );
        $stmt->bind_param(
            "ssssssi",
            $data['name_kanji'],
            $data['name_kana'],
            $data['email'],
            $data['phone'],
            $data['gender'],
            $data['birthday'],
            $data['company']
        );

        return $stmt->execute();
    }

    public function getAllCustomers(){
        $sql = "SELECT customers.*, companies.name AS company_name
            FROM customers LEFT JOIN companies ON customers.company_id = companies.id
            ORDER BY customers.id ASC";
            return $this->dbCon->query($sql);
    }

    public function search($data, $limit, $offset){
        $sqlBase = "
            FROM customers c
            LEFT JOIN companies co ON c.company_id = co.id
            WHERE 1=1
        ";

        $params = [];
        $types  = '';

        if (!empty($data['name_kanji'])) {
            $sqlBase .= " AND c.name_kanji LIKE ? ";
            $params[] = '%' . $data['name_kanji'] . '%';
            $types .= 's';
        }

        if (!empty($data['name_kana'])) {
            $sqlBase .= " AND c.name_kana LIKE ? ";
            $params[] = '%' . $data['name_kana'] . '%';
            $types .= 's';
        }

        if (!empty($data['gender'])) {
            $sqlBase .= " AND c.gender = ? ";
            $params[] = $data['gender'];
            $types .= 'i';
        }

        if (!empty($data['birthday_from'])) {
            $sqlBase .= " AND c.birthday >= ? ";
            $params[] = $data['birthday_from'];
            $types .= 's';
        }

        if (!empty($data['birthday_to'])) {
            $sqlBase .= " AND c.birthday <= ? ";
            $params[] = $data['birthday_to'];
            $types .= 's';
        }

        if (!empty($data['company']) && $data['company'] !== 'disabled') {
            $sqlBase .= " AND c.company_id = ? ";
            $params[] = $data['company'];
            $types .= 'i';
        }

        /** ---------- 総件数 ---------- */
        $sqlCount = "SELECT COUNT(*) AS cnt " . $sqlBase;
        $stmt = $this->dbCon->prepare($sqlCount);
        if ($types !== '') {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $total = $stmt->get_result()->fetch_assoc()['cnt'];

        /** ---------- 一覧取得 ---------- */
        
        $allowedSort = [
            'id'         => 'c.id',
            'created_at' => 'c.created_at',
            'updated_at' => 'c.updated_at',
        ];
        $sortKey = $data['sort'] ?? 'id';
        $sort    = $allowedSort[$sortKey] ?? 'c.id';

        $order = ($data['order'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

        $sqlList = "
            SELECT c.*, co.name AS company_name
            $sqlBase
            ORDER BY {$sort} {$order}
            LIMIT ? OFFSET ?
        ";


        $paramsList = $params;
        $typesList  = $types . 'ii';
        $paramsList[] = $limit;
        $paramsList[] = $offset;

        $stmt = $this->dbCon->prepare($sqlList);
        $stmt->bind_param($typesList, ...$paramsList);
        $stmt->execute();

        return [
            'customers' => $stmt->get_result(),
            'total'     => $total
        ];

        if (!$stmt->execute()) {
            die('execute error: ' . $stmt->error);
        }
    }

    public function delete($data){
        $stmt = $this->dbCon->prepare("DELETE FROM {$this->table} WHERE {$this->primary} = ?");
        $stmt->bind_param("i", $data["customer_id"]);
        return $stmt->execute();
    }

    public function select($data){
        $stmt = $this->dbCon->prepare(
            "SELECT * FROM {$this->table} WHERE {$this->primary} = ?"
        );
        $stmt->bind_param("i", $data['id']);
        $stmt->execute();

        return $stmt->get_result();
    }

    public function update($data){
        $stmt = $this->dbCon->prepare(
            "UPDATE {$this->table} SET 
                name_kanji = ?,
                name_kana = ?,
                email = ?,
                phone_number = ?,
                gender = ?,
                birthday = ?,
                company_id = ?
            WHERE {$this->primary} = ?"
        );
        $stmt->bind_param(
            "ssssisii",
            $data['name_kanji'],
            $data['name_kana'],
            $data['email'],
            $data['phone_number'],
            $data['gender'],
            $data['birthday'],
            $data['company'],
            $data['id']
        );

        return $stmt->execute();
    }

    public function findDetailById($id){
        $sql = "
            SELECT 
                c.*,
                co.name AS company_name
            FROM customers c
            LEFT JOIN companies co ON c.company_id = co.id
            WHERE c.id = ?
            LIMIT 1
        ";

        $stmt = $this->dbCon->prepare($sql);
        $stmt->bind_param('i', $id);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

}
?>