<?php

require_once dirname(__FILE__) . '/../lib/DBCon.php';
require_once dirname(__FILE__) . '/BaseModel.php';

class CustomerModel extends BaseModel{
    protected $table = "customers";
    // protected $primary = "id";
    protected $inputName = "customer_id";

    // // コンストラクタ
    // public function __construct() {
    //     parent::__construct();
    // }

/**
 * 指定されたメールアドレスが既に登録されているか確認する。
 *
 * @param メールアドレス string $email
 * @return 存在する場合はtrue、存在しない場合はfalse bool
 */
    public function existsByEmail(String $email): bool{
        $sql = "SELECT * FROM customers WHERE email = ? LIMIT 1;";
        $stmt = $this->db->prepare($sql);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        // var_dump($result);
        return $result->num_rows > 0;
    }

    public function existsByEmailExceptId($email, $id){
    $sql = "
        SELECT COUNT(*) AS cnt
        FROM customers
        WHERE email = ?
        AND id != ?
    ";

    $stmt = $this->db->prepare($sql);
    $stmt->bind_param('si', $email, $id);
    $stmt->execute();

    $result = $stmt->get_result()->fetch_assoc();

    return $result['cnt'] > 0;
}

/**
 * 顧客情報を新規登録する。
 *
 * @param 登録する顧客データ array{
 *     name_kanji:string,
 *     name_kana:string,
 *     email:string,
 *     phone:string,
 *     gender:int,
 *     birthday:string,
 *     company:int
 * } $data
 *
 * @return 登録に成功した場合はtrue、失敗した場合はfalse bool
 */
    public function insert($data) {
        $stmt = $this->db->prepare(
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
    
/**
 * 入力された検索条件に一致する顧客一覧を取得する。
 *
 * @param 検索条件 array{
 *     name_kanji?:string,
 *     name_kana?:string,
 *     gender?:int,
 *     birthday_from?:string,
 *     birthday_to?:string,
 *     company?:int|string,
 *     sort?:string,
 *     order?:string
 * } $searchParams
 *
 * @param 1ページあたりの表示件数 int $limit
 * @param 取得開始位置（スキップ件数） int $offset
 *
 * @return 顧客一覧データと総件数 array{
 *     customers:\mysqli_result,
 *     total:int
 * }
 */
    public function search($searchParams, $limit, $offset){
    //    var_dump('search実行！');
        $sqlBase = "
            FROM customers c
            LEFT JOIN companies co ON c.company_id = co.id
            WHERE 1=1
        ";
        $params = [];
        $types  = '';
        if (!empty($searchParams['name_kanji'])) {
            $sqlBase .= " AND c.name_kanji LIKE ? ";
            $params[] = '%' . $searchParams['name_kanji'] . '%';
            $types .= 's';
        }

        if (!empty($searchParams['name_kana'])) {
            $sqlBase .= " AND c.name_kana LIKE ? ";
            $params[] = '%' . $searchParams['name_kana'] . '%';
            $types .= 's';
        }

        if (!empty($searchParams['gender'])) {
            $sqlBase .= " AND c.gender = ? ";
            $params[] = $searchParams['gender'];
            $types .= 'i';
        }

        if (!empty($searchParams['birthday_from'])) {
            $sqlBase .= " AND c.birthday >= ? ";
            $params[] = $searchParams['birthday_from'];
            $types .= 's';
        }

        if (!empty($searchParams['birthday_to'])) {
            $sqlBase .= " AND c.birthday <= ? ";
            $params[] = $searchParams['birthday_to'];
            $types .= 's';
        }

        if (!empty($searchParams['company']) && $searchParams['company'] !== 'disabled') {
            $sqlBase .= " AND c.company_id = ? ";
            $params[] = $searchParams['company'];
            $types .= 'i';
        }

        /** ---------- 総件数 ---------- */
        $sqlCount = "SELECT COUNT(*) AS cnt " . $sqlBase;
        $countStmt = $this->db->prepare($sqlCount);
        if ($types !== '') {
            $countStmt->bind_param($types, ...$params);
        }
        $countStmt->execute();
        $total = $countStmt->get_result()->fetch_assoc()['cnt'];

        /** ---------- 一覧取得 ---------- */
        
        $allowedSort = [
            'id'         => 'c.id',
            'updated_at' => 'c.updated_at',
        ];
        $sortKey = $searchParams['sort'] ?? 'id';
        $sort    = $allowedSort[$sortKey] ?? 'c.id';

        $order = ($searchParams['order'] ?? 'asc') === 'desc' ? 'DESC' : 'ASC';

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

        $listStmt = $this->db->prepare($sqlList);
        $listStmt->bind_param($typesList, ...$paramsList);
        $listStmt->execute();

        return [
            'customers' => $listStmt->get_result(),
            'total'     => $total
        ];

        // if (!$listStmt->execute()) {
        //     die('execute error: ' . $listStmt->error);
        // }
    }
    
/**
 * 入力された検索条件に一致する顧客一覧を取得する。
 *
 * @param 検索条件 array{
 *     name_kanji?:string,
 *     name_kana?:string,
 *     gender?:int,
 *     birthday_from?:string,
 *     birthday_to?:string,
 *     company?:int|string,
 *     sort?:string,
 *     order?:string
 * } $searchParams
 *
 * @param 1ページあたりの表示件数 int $limit
 * @param 取得開始位置（スキップ件数） int $offset
 *
 * @return 顧客一覧データと総件数 array{
 *     customers:\mysqli_result,
 *     total:int
 * }
 */
    public function update($data){
        $stmt = $this->db->prepare(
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

//Override    
/**
 * 指定された顧客情報を更新する。
 *
 * @param 更新する顧客データ array{
 *     id:int,
 *     name_kanji:string,
 *     name_kana:string,
 *     email:string,
 *     phone_number:string,
 *     gender:int,
 *     birthday:string,
 *     company:int
 * } $data
 *
 * @return 更新に成功した場合はtrue、失敗した場合はfalse bool
 */
    public function select($data){
        $sql = "
            SELECT 
                c.*,
                co.name AS company_name
            FROM customers c
            LEFT JOIN companies co ON c.company_id = co.id
            WHERE c.id = ?
            LIMIT 1
        ";

        $stmt = $this->db->prepare($sql);
        $stmt->bind_param('i', $data['id']);
        $stmt->execute();

        return $stmt->get_result()->fetch_assoc();
    }

}

    // public function getAll(){
    //     $sql = "SELECT customers.*, companies.name AS company_name
    //         FROM customers LEFT JOIN companies ON customers.company_id = companies.id
    //         ORDER BY customers.id ASC";
    //         return $this->db->query($sql);
    // }

        // public function select($data){
    //     $stmt = $this->db->prepare(
    //         "SELECT * FROM {$this->table} WHERE {$this->primary} = ?"
    //     );
    //     $stmt->bind_param("i", $data['id']);
    //     $stmt->execute();

    //     return $stmt->get_result();
    // }

?>

