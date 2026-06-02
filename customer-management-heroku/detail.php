<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>顧客編集 - 顧客管理システム</title>
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://use.fontawesome.com/releases/v7.1.0/css/all.css" rel="stylesheet">
</head>
<body>
    <?php
        require_once dirname(__FILE__) . '/Model/CustomerModel.php';

        if (!isset($_GET['id'])) {
            exit('IDが指定されていません');
        }

        $data = [
            'id' => (int)$_GET['id'],
        ];

        $customerModel = new CustomerModel();
        $customer = $customerModel->select($data);

        if (!$customer) {
            exit('顧客が見つかりません');
        }

        session_start();
    ?>
    <header>
        <h1><a href="index.php">顧客管理システム</a></h1>
        <nav>
            <a href="index.php"><i class="fas fa-home"></i><span class="sm-none">トップ</span></a>
            <a href="register.php"><i class="fas fa-plus-circle"></i><span class="sm-none">顧客登録</span></a>
            <a href="list.php"><i class="fas fa-list"></i><span class="sm-none">顧客検索・一覧</span></a>
        </nav>
    </header>

    <main class="main-wrapper">
        <?php if (!empty($_SESSION['flash_message'])): ?>
            <div id="flash-overlay">
                <div id="flash-modal" class="flash-modal <?=$_SESSION['flash_message']['type']?>">
                    <p><?= htmlspecialchars($_SESSION['flash_message']['text']); ?></p>
                </div>
            </div>
            <?php unset($_SESSION['flash_message']); ?>
        <?php endif; ?>
        <h2>顧客情報詳細</h2>

        <div class="card">
            <div class="card-wrapper">
                    <div class="btn-info">
                        <a href="edit.php?<?= http_build_query(array_merge($_GET, ['id' => $customer['id']])) ?>" name="" class="btn-sm btn-edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <button type="button"
                            class="btn-sm btn-delete-trigger"
                            data-id="<?= $customer['id'] ?>">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>
                <div class="form-row">
                    <div class="label"><label class="form-label">姓名（漢字）</label></div>
                    <div class="input"><p><?= htmlspecialchars($customer['name_kanji']) ?></p></div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">姓名（カナ）</label></div>
                    <div class="input"><p><?= htmlspecialchars($customer['name_kana']) ?></p></div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">メールアドレス</label></div>
                    <div class="input"><p><?= htmlspecialchars($customer['email']) ?></p></div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">電話番号</label></div>
                    <div class="input"><p><?= htmlspecialchars($customer['phone_number']) ?></p></div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">性別</label></div>
                    <div class="input">
                        <p>
                            <?php
                            echo match ($customer['gender']) {
                                1 => '男',
                                2 => '女',
                                default => '未回答',
                            };
                            ?>
                        </p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">生年月日</label></div>
                    <div class="input"><p><?= htmlspecialchars($customer['birthday']) ?></p></div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">所属会社</label></div>
                    <div class="input">
                        <p><?= htmlspecialchars($customer['company_name'] ?? '未所属') ?></p>
                    </div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">登録日</label></div>
                    <div class="input"><p><?= htmlspecialchars($customer['created_at']) ?></p></div>
                </div>

                <div class="form-row">
                    <div class="label"><label class="form-label">最終更新日</label></div>
                    <div class="input"><p><?= htmlspecialchars($customer['updated_at']) ?></p></div>
                </div>

                <div class="btn-row">
                    <?php
                        $params = $_GET;
                        unset($params['id']);
                    ?>
                    <a href="search.php?<?= http_build_query($params) ?>" class="btn btn-outline-green">一覧へ戻る</a>
                </div>
            </div>
        </div>
    </main>
    <div id="delete-overlay">
        <div id="delete-modal">
            <p>本当に削除しますか？</p>
            <form id="delete-form" action="./deleteAction.php" method="POST">
                <input type="hidden"
                    name="delete_customer_id"
                    id="delete-customer-id">
                <input type="hidden" name="search_name_kanji" value="<?=$_GET['name_kanji'] ?? ''?>">
                <input type="hidden" name="search_name_kana" value="<?=$_GET['name_kana'] ?? ''?>">
                <input type="hidden" name="search_gender" value="<?=$_GET['gender'] ?? ''?>">
                <input type="hidden" name="search_birthday_from" value="<?=$_GET['birthday_from'] ?? ''?>">
                <input type="hidden" name="search_birthday_to" value="<?=$_GET['birthday_to'] ?? ''?>">
                <input type="hidden" name="search_company" value="<?=$_GET['company'] ?? ''?>">
                <input type="hidden" name="search_sort" value="<?=$_GET['sort'] ?? ''?>">
                <input type="hidden" name="search_order" value="<?=$_GET['order'] ?? ''?>">
                <input type="hidden" name="search_page" value="<?=$_GET['page'] ?? ''?>">
                <input type="hidden" name="search_limit" value="<?=$_GET['limit'] ?? ''?>">
                <div class="modal-buttons">
                    <button type="button"
                        id="cancel-delete"
                        class="btn btn-outline-delete">
                        キャンセル
                    </button>

                    <button type="submit"
                        id="confirm-delete"
                        class="btn btn-delete">
                        削除する
                    </button>
                </div>
            </form>
        </div>
    </div>


    <footer>© 2026 顧客管理システム</footer>

    <script src="./js/delete-modal.js"></script>
</body>
</html>
