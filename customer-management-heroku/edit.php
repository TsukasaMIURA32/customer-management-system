<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>顧客編集 - 顧客管理システム</title>
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
</head>
<body>
        <?php
            // 会社一覧取得
            require_once dirname(__FILE__) . '/model/CompanyModel.php';

            $companyModel = new CompanyModel();
            $companies = $companyModel->getAll();
        // 表示する顧客データ取得
            require_once dirname(__FILE__) . '/model/CustomerModel.php';
            
            if(isset($_GET['id']) ){
                $id = (int)$_GET['id'];
            }else if(isset($_POST['id'])){
                $id = (int)$_POST['id'];
            }else{
                $id = '';
            }
            // var_dump($id);
            if ($id === '') {
                exit('顧客情報が見つかりません');
            }

            $data = ['id' => (int)$id];
            $customerModel = new CustomerModel();
            $result = $customerModel->select($data);
            if (!$result || !is_array($result)) {
                exit('顧客情報が見つかりません');
            }
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            $_SESSION['edit_target_id'] = (int)$id;
        ?>

    <main class="main-wrapper">
        <?php if (isset($_SESSION['flash_message'])): ?>
            <div id="flash-overlay">
                <div id="flash-modal" class="flash-modal <?=$_SESSION['flash_message']['type']?>">
                    <p><?= htmlspecialchars($_SESSION['flash_message']['text']); ?></p>
                </div>
            </div>
            <?php unset($_SESSION['flash_message']); ?>
        <?php endif; ?>
        <header>
            <h1><a href="index.php">顧客管理システム</a></h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i><span class="sm-none">トップ</span></a>
                <a href="register.php"><i class="fas fa-plus-circle"></i><span class="sm-none">顧客登録</span></a>
                <a href="search.php"><i class="fas fa-list"></i><span class="sm-none">顧客検索・一覧</span></a>
            </nav>
        </header>
        <h2>顧客情報編集</h2>

        <form action="./updateAction.php" method="POST" class="card">
            <div class="card-wrapper">

                <!-- 氏名（漢字） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名（漢字）</label>
                    </div>
                    <div class="input">
                        <input type="text" id="name-kanji" name="name_kanji" value="<?= htmlspecialchars($result['name_kanji'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-kanji" class="error-flex-right"></div>
                </div>

                <!-- 氏名（カナ） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名（カナ）</label>
                    </div>
                    <div class="input">
                        <input type="text" id="name-kana" name="name_kana" value="<?= htmlspecialchars($result['name_kana'] ?? '') ?>">
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-kana" class="error-flex-right"></div>
                </div>

                <!-- メール -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">メールアドレス</label>
                    </div>
                    <div class="input">
                        <input type="text" id="email" name="email" value="<?= htmlspecialchars($result['email'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-mail" class="error-flex-right">
                        <?php
                            if (!empty($error['email'])) { 
                                echo $error['email'];
                            }
                        ?>
                    </div>
                </div>

                <!-- 電話番号 -->
                <div class="form-row phone">
                    <div class="label">
                        <label class="form-label phone">電話番号</label>
                    </div>
                    <div class="input">
                        <input type="text" id="phone_number" name="phone_number" value="<?= htmlspecialchars($result['phone_number'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-phone" class="error-flex-right"></div>
                </div>

                <!-- 性別 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">性別</label>
                    </div>
                    <div class="input">
                        <div class="gender-row">
                            <label><input type="radio" id="gender-male" name="gender" value="1" class="gender-label"  <?= htmlspecialchars($result['gender'] ?? '')  == '1' ? 'checked' : '' ?> required> 男</label>
                            <label><input type="radio" id="gender-female" name="gender" value="2" class="gender-label"  <?= ($result['gender'] == '2') ? 'checked' : '' ?> required> 女</label>
                            <label><input type="radio" id="gender-none" name="gender" value="3" class="gender-label"  <?= ($result['gender'] == '3') ? 'checked' : '' ?> required> 未回答</label>
                        </div>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-gender" class="error-flex-right">
                        <?php
                            if (!empty($error['gender'])) { 
                                echo $error['gender'];
                            }
                        ?>
                    </div>
                </div>

                <!-- 生年月日 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">生年月日</label>
                    </div>
                    <div class="input">
                        <input type="text" id="birthday" name="birthday" value="<?= htmlspecialchars($result['birthday'] ?? '') ?>" required>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-birthday" class="error-flex-right"></div>
                </div>

                <!-- 所属会社 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">所属会社</label>
                    </div>
                    <?php
                        $currentCompany = $result['company_id'] ?? $result['company'] ?? '';
                    ?>

                    <div class="input">
                        <select id="company" name="company">
                            <option value="disabled" disabled <?= (!isset($_POST['company']) )? 'selected' : '' ?> required>会社を選択してください</option>
                            <?php
                            while ($company = $companies->fetch_assoc()): 
                            ?>
                            <option value="<?= htmlspecialchars($company['id']) ?>" <?= $currentCompany == $company['id'] ? 'selected' : '' ?>>
                                <?= htmlspecialchars($company['name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-company" class="error-flex-right">
                        <?php
                            if (!empty($error['company'])) { 
                                echo $error['company'];
                            }
                        ?>
                    </div>
                </div>
                <input type="hidden" id="id" name="id" value="<?=$result['id']?>">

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

                <!-- ボタン -->
                <div class="btn-row">
                    <?php
                        $params = $_GET;
                        unset($params['id']);
                    ?>
                    <a href="search.php?<?= http_build_query($params) ?>" class="btn btn-outline-green d-sm">顧客一覧へ戻る</a>
                    <button type="submit" id="submit-btn" class="btn btn-green">更新</button>
                </div>

            </div>
        </form>
    </main>

    <footer>© 2026 顧客管理システム</footer>

    <!-- <script type="module" src="./js/edit.js"></script> -->
    <!-- <script type="module" src="./js/company-option.js"></script> -->
    <script src="./js/register-edit-validation.js"></script>
</body>
</html>
