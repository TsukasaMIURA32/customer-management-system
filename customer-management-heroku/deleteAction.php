<?php
// var_dump($_SERVER['REQUEST_METHOD']);
// var_dump($_POST);
// exit;
    require_once dirname(__FILE__) . '/Model/CustomerModel.php';

    $customerModel = new CustomerModel();
    $deleteId = $_POST['delete_customer_id'] ?? '';

    session_start();
    if ($deleteId === '' || !ctype_digit($deleteId)) {
        $_SESSION['flash_message'] = [
            'type' => 'error',
            'text' => '削除に失敗しました。'
        ];
        header("Location: search.php?{$query}");
        exit;
    }

    $data = ['customer_id' => (int)$deleteId];

        $search =[
        'name_kanji'    => $_POST['search_name_kanji'] ?? '',
        'name_kana'     => $_POST['search_name_kana'] ?? '',
        'gender'        => $_POST['search_gender'] ?? '',
        'birthday_from' => $_POST['search_birthday_from'] ?? '',
        'birthday_to'   => $_POST['search_birthday_to'] ?? '',
        'company'       => $_POST['search_company'] ?? '',
        'sort'          => $_POST['search_sort'] ?? 'id',
        'order'         => $_POST['search_order'] ?? 'ASC',
        'page'          => $_POST['search_page'] ?? 1, 
        'limit'         => $_POST['search_limit'] ?? 10,
    ];

    session_start();
    // var_dump($data);
    // exit;
    $result = $customerModel->delete($data);

    if(!$result) {
        exit('削除に失敗しました。');
    }

    $_SESSION['flash_message'] = [
        'type' => 'deleted',
        'text' => '削除しました。'
    ];
    $query = http_build_query($search);

    // 削除が完了したらもう一度リダイレクトします。（削除ボタンによる二重処理防止の為）
    header("Location: search.php?id=&{$query}");
    exit;

?>