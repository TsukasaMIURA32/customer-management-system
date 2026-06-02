<?php
    require_once dirname(__FILE__) . '/model/CustomerModel.php';

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        header("Location: index.php");
        exit;
    }
    // ->① URLを直接叩いたとき
    // ② 画面更新（F5）やブックマーク
    // ③ 不正アクセス　　　　　　　　　をはじく

    if(!($_POST['gender'] >= 1 && $_POST['gender'] <= 3)){
        $error['gender'] = '※性別は「男」「女」「未回答」から選択してください。';

        require_once './register.php';
        exit;
    };

    $data = [
        'name_kanji' => trim($_POST['name_kanji'] ?? ''),
        'name_kana'  => trim($_POST['name_kana'] ?? ''),
        'email'      => trim($_POST['email'] ?? ''),
        'phone'      => $_POST['phone'] ?? '',
        'gender'     => $_POST['gender'] ?? '',
        'birthday'   => $_POST['birthday'] ?? null,
        'company'    => $_POST['company'] ?? null,
    ];

    // var_dump($_POST);
    $customerModel = new CustomerModel();

    // ★ 先に email の存在チェック
    if ($customerModel->existsByEmail($data['email'])) {
        $error['email'] = '※このメールアドレスは既に登録されています。';

        require_once './register.php';
        exit;
    }

    session_start();

    $customerModel->insert($data);

    $_SESSION['flash_message'] = [
    'type' => 'success',
    'text' => '登録が完了しました。'
];
    header("Location: ./search.php");
    exit;


?>