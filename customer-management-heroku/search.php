<?php
require_once 'model/CustomerModel.php';
$customerModel = new CustomerModel();

$page  = isset($_GET['page'])  ? (int)$_GET['page']  : 1;
$limit = isset($_GET['limit']) ? (int)$_GET['limit'] : 10;

if ($page < 1)  $page = 1;
if ($limit < 1) $limit = 10;

$sort  = $_GET['sort']  ?? 'id';
$order = $_GET['order'] ?? 'asc';

// 念のため安全対策
$order = ($order === 'desc') ? 'desc' : 'asc';

$searchParams = [
    'name_kanji'    => $_GET['name_kanji'] ?? '',
    'name_kana'     => $_GET['name_kana'] ?? '',
    'gender'        => $_GET['gender'] ?? '',
    'birthday_from' => $_GET['birthday_from'] ?? '',
    'birthday_to'   => $_GET['birthday_to'] ?? '',
    'company'       => $_GET['company'] ?? '',
    'sort'          => $sort,
    'order'         => $order,
];
// var_dump(isset($_GET));
// var_dump($searchParams);
function isValidYmd($s) {
  if ($s === '') return true; // 空はOK（未指定）
  if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $s)) return false;
  [$y,$m,$d] = array_map('intval', explode('-', $s));
  return checkdate($m,$d,$y);
}

$errors = [];

$from = $searchParams['birthday_from'];
$to   = $searchParams['birthday_to'];

if (!isValidYmd($from)) {
  $errors['birthday'] = '※開始日は存在する日付で入力してください。';
}
if (!isValidYmd($to)) {
  $errors['birthday'] = '※終了日は存在する日付で入力してください。';
}
if (empty($errors) && $from !== '' && $to !== '' && $from > $to) {
  $errors['birthday'] = '※開始日は終了日以前にしてください。';
}

if (!empty($errors)) {
  // 検索しない（全件/片側条件で出すのを禁止）
  $customers = null;         // もしくは空結果を作る
  $totalCount = 0;
  $totalPages = 0;
  require 'list.php';
  exit;
}

// OKなら検索

$offset = ($page - 1) * $limit;

// 検索は Model に丸投げ
$result = $customerModel->search($searchParams, $limit, $offset);

$customers   = $result['customers'];
// var_dump($customers->fetch_assoc());
$totalCount  = $result['total'];

$totalPages  = ceil($totalCount / $limit);

// var_dump($customers);
// 結果を一覧で表示
require 'list.php';



?>