<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>顧客登録 - 顧客管理システム</title>
    <link rel="stylesheet" href="/customer-management/css/style.css">
        <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">

</head>
<body>
    <?php
        require_once dirname(__FILE__) . '/model/CompanyModel.php';
        $companyModel = new CompanyModel();
        $companies = $companyModel->getAll();
    ?>
    <header>
        <h1><a href="index.php">顧客管理システム</a></h1>
        <nav>
            <a href="index.php"><i class="fas fa-home"></i><span class="sm-none">トップ</span></a>
            <a href="search.php"><i class="fas fa-list"></i><span class="sm-none">顧客検索・一覧</span></a>
        </nav>
    </header>

    <main class="main-wrapper">
        <h2>顧客登録</h2>

        <form action="./registerAction.php" method="POST" class="card">
            <div class="card-wrapper">
                <!-- 氏名（漢字） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名 <span class="d-sm">（漢字）</span></label>
                    </div>
                    <div class="input">
                        <input type="text" id="name-kanji" name="name_kanji" placeholder="（例：山田　太郎）" value="<?=isset($_POST['name_kanji'])? htmlspecialchars($_POST['name_kanji']):''?>" required>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-kanji" class="error-flex-right"></div>
                </div>

                <!-- 氏名（カナ） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名<span class="d-sm">（カナ）</span></label>
                    </div>
                    <div class="input">
                        <input type="text" id="name-kana" name="name_kana" placeholder="（例：ヤマダ　タロウ）" value="<?=isset($_POST['name_kana'])? htmlspecialchars($_POST['name_kana']):''?>" required>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-kana" class="error-flex-right"></div>
                </div>
                

                <!-- メールアドレス -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">メール<span class="sm-none">アドレス</span></label>
                    </div>
                    <div class="input">
                        <input type="email" id="email" name="email" placeholder=" example@mail.com" value="<?=isset($_POST['email'])? htmlspecialchars($_POST['email']):''?>" required>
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
                        <input type="text" id="phone_number" name="phone" placeholder=" 09012345678" class="phone" value="<?=isset($_POST['phone'])? htmlspecialchars($_POST['phone']):''?>" required>
                    </div>
                </div>
                <div class="form-row hyphen">
                    <div class="label"></div>
                    <div class="input">
                        <p>※ハイフンなしで入力してください</p>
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
                            <label><input type="radio" id="gender-male" name="gender" value="1" class="gender-label"  <?= (isset($_POST['gender']) && $_POST['gender'] == '1') ? 'checked' : '' ?> required> 男</label>
                            <label><input type="radio" id="gender-female" name="gender" value="2" class="gender-label"  <?= (isset($_POST['gender']) && $_POST['gender'] == '2') ? 'checked' : '' ?> required> 女</label>
                            <label><input type="radio" id="gender-none" name="gender" value="3" class="gender-label"  <?= (isset($_POST['gender']) && $_POST['gender'] == '3') ? 'checked' : '' ?> required> 未回答</label>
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
                        <!-- var_dump($_POST['birthday']); -->
                        <input type="text" id="birthday" name="birthday" placeholder="YYYY-MM-DD" value="<?=isset($_POST['birthday'])? htmlspecialchars($_POST['birthday']):''?>" required>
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
                    <div class="input">
                        <select id="company" name="company" required>
                            <option value="disabled" disabled <?= (!isset($_POST['company']) )? 'selected' : '' ?>>会社を選択してください</option>
                            <?php
                            while ($company = $companies->fetch_assoc()): 
                            ?>
                            <option value="<?= htmlspecialchars($company['id']) ?>" <?= (isset($_POST['company']) && $_POST['company'] == $company['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($company['name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-company" class="error-flex-right"></div>
                </div>

                <!-- ボタン -->
                <div class="btn-row">
                    <a href="index.php" class="btn btn-outline-green d-sm">トップへ戻る</a>
                    <button type="submit" class="btn btn-green" id="submit-btn">登録</button>
                </div>
            </div>
        </form>
    </main>

    <footer>© 2026 顧客管理システム</footer>

    <!-- <script type="module" src="./js/company-option.js"></script> -->
    <script src="./js/register-edit-validation.js"></script>
</body>
</html>
