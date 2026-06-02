<?php
session_start();
require_once 'model/CustomerModel.php';

$search = [
    'name_kanji'    => $_POST['name_kanji'] ?? ($_SESSION['search']['name_kanji'] ?? ''),
    'name_kana'     => $_POST['name_kana'] ?? ($_SESSION['search']['name_kana'] ?? ''),
    'gender'        => $_POST['gender'] ?? ($_SESSION['search']['gender'] ?? ''),
    'birthday_from' => $_POST['birthday_from'] ?? ($_SESSION['search']['birthday_from'] ?? ''),
    'birthday_to'   => $_POST['birthday_to'] ?? ($_SESSION['search']['birthday_to'] ?? ''),
    'company'       => $_POST['company'] ?? ($_SESSION['search']['company'] ?? ''),
    'page'          => isset($_POST['page']) ? (int)$_POST['page'] : 1,
    'limit'         => isset($_POST['limit']) ? (int)$_POST['limit'] : 10,
];

if (isset($_POST['sort'])) {

    $newSort = $_POST['sort'];
    $prevSort  = $_SESSION['search']['sort']  ?? 'id';
    $prevOrder = $_SESSION['search']['order'] ?? 'asc';

    if ($newSort === $prevSort) {
        // 同じカラムなら反転
        $search['order'] = ($prevOrder === 'asc') ? 'desc' : 'asc';
    } else {
        // 別カラムならascから
        $search['order'] = 'asc';
    }

    $search['sort'] = $newSort;
}

$cm = new CustomerModel();

$page  = isset($_POST['page']) ? (int)$_POST['page'] : 1;
$limit = isset($_POST['limit']) ? (int)$_POST['limit'] : 10;

if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// 検索は Model に丸投げ
$result = $cm->search($search, $limit, $offset);

$customers   = $result['customers'];
// var_dump($customers->fetch_assoc());
$totalCount  = $result['total'];
// var_dump($totalCount);
$totalPages  = ceil($totalCount / $limit);
$_SESSION['search'] = $search;


// 結果を一覧で表示
require 'list.php';

?>