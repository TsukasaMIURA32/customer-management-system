<?php
    require_once dirname(__FILE__) . '/Model/CustomerModel.php';
    $customerModel = new CustomerModel();

    require_once dirname(__FILE__) . '/Model/CompanyModel.php';
    $companyModel = new CompanyModel();

    session_start();

    $id = (int)$_POST['id'] ?? '';
    // var_dump($_SESSION['edit_target_id'], $id);
    if (!isset($_SESSION['edit_target_id']) || (int)$_SESSION['edit_target_id'] !== $id) {
        $_SESSION['flash_message'] = [
        'type' => 'error',
        'text' => '登録に失敗しました。'
        ];
        $backId = $_SESSION['edit_target_id'];
        header("Location: ./edit.php?id={$backId}");
        exit;
    }
    unset($_SESSION['edit_target_id']);
    
    $email = trim($_POST['email'] ?? '');
    if ($email === '') {
        $error['email'] = '※メールアドレスを入力してください。';
        require './edit.php';
        exit;
    }

    if (!preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/u', $email)) {
        $error['email'] = '※メールアドレスの形式が正しくありません。';
        require './edit.php';
        exit;
    }

    if(!($_POST['gender'] >= 1 && $_POST['gender'] <= 3)){
        $error['gender'] = '※性別は「男」「女」「未回答」から選択してください。';

        require_once './edit.php';
        exit;
    };

    $companyId = (int)($_POST['company'] ?? 0);

    if ($companyId <= 0 || !$companyModel->existsById($companyId)) {
        $error['company'] = '※所属会社は選択肢のなかから選択してください';
        require './edit.php';
        exit;
    }

    $data = [
        'id' => $_POST['id'],
        'name_kanji' => $_POST['name_kanji'],
        'name_kana' => $_POST['name_kana'],
        'email' => $email,
        'phone_number' => $_POST['phone_number'],
        'gender' => $_POST['gender'],
        'birthday' => $_POST['birthday'],
        'company' => $_POST['company'] ,
    ];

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
    // var_dump(gettype($search));
    // var_dump(array_keys($search));


        // ★ 先に email の存在チェック
    if ($customerModel->existsByEmailExceptId($data['email'], $data['id'])) {
    $error['email'] = '※このメールアドレスは既に登録されています。';
    require './edit.php';
    exit;
}

    $result = $customerModel->update($data);
    // session_start();

    $_SESSION['flash_message'] = [
    'type' => 'success',
    'text' => '更新しました。'
];

    $id = (int)$data['id'];
    $query = http_build_query($search);
    unset($search['id']);

    header("Location: detail.php?id={$id}&{$query}");
    exit;
    // $id = (int)$data['id'];
    // header("Location: detail.php?id={$id}");
    // exit;
?>