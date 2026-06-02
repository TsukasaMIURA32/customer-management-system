<?php
// session_start();

$_GET['search'] = [
    'name_kanji'    =>  '',
    'name_kana'     => '',
    'gender'        => '',
    'birthday_from' =>  '',
    'birthday_to'   =>  '',
    'company'       =>  '',
    'sort'          => 'id',
    'order'         =>  'ASC',
    'page'          => 1,                 // ← 検索したら1ページ目に戻す
    'limit'         =>  10,
];

// 一覧に戻すだけ
header('Location: search.php');
exit;