<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>顧客検索・一覧 - 顧客管理システム</title>
    <!-- <link href="css/reset.css" rel="stylesheet" type="text/css" /> -->
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://use.fontawesome.com/releases/v7.1.0/css/all.css" rel="stylesheet">
</head>
<body>
    <?php
        require_once dirname(__FILE__) . '/model/CompanyModel.php';
        $companyModel = new CompanyModel();
        $companies = $companyModel->getAll();

        // if(!isset($customers)){
        //     require_once dirname(__FILE__) . '/model/CustomerModel.php';
        //     $searchParam[] = "";
        //     $limit = 10;
        //     $offset = 0;
        //     $customerModel = new CustomerModel();
        //     $customers = $customerModel->search($searchParam, $limit, $offset);
        // }
        session_start();
    ?>
    <header>
        <h1><a href="index.php">顧客管理システム</a></h1>
        <nav>
            <a href="index.php"><i class="fas fa-home"></i><span class="sm-none">トップ</span></a>
            <a href="register.php"><i class="fas fa-plus-circle"></i><span class="sm-none">顧客登録</span></a>
        </nav>
    </header>

    <main>

        <?php if (isset($_SESSION['flash_message'])): ?>
            <div id="flash-overlay">
                <div id="flash-modal" class="flash-modal <?=$_SESSION['flash_message']['type']?>">
                    <p><?= htmlspecialchars($_SESSION['flash_message']['text']); ?></p>
                </div>
            </div>
            <?php unset($_SESSION['flash_message']); ?>
        <?php endif; ?>
        <h2>顧客検索</h2>

        <!-- 検索フォーム -->
        <form action="search.php#table-container" method="GET" class="search-form">
            <div class="card">
                <!-- 氏名（漢字） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名 <span class="d-sm">（漢字）</span></label>
                    </div>
                    <div class="input">
                        <input type="text" id="search-name-kanji" name="name_kanji" placeholder="（例：山田　太郎）"  value="<?= htmlspecialchars($searchParams['name_kanji'] ?? '') ?>">
                    </div>
                </div>

                <!-- 氏名（カナ） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名<span class="d-sm">（カナ）</span></label>
                    </div>
                    <div class="input">
                        <input type="text" id="search-name-kana" name="name_kana" placeholder="（例：ヤマダ　タロウ）" value="<?= htmlspecialchars($searchParams['name_kana'] ?? '') ?>">
                    </div>
                </div>

                <!-- 性別 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">性別</label>
                    </div>
                    <div class="input">
                        <div class="gender-row">
                            <label><input type="radio" name="gender" id="search-gender-male" value="1" <?= (($searchParams['gender'] ?? '') == '1') ? 'checked' : '' ?>> 男</label>
                            <label><input type="radio" name="gender" id="search-gender-female" value="2" <?= (($searchParams['gender'] ?? '') == '2') ? 'checked' : '' ?>> 女</label>
                            <label><input type="radio" name="gender" id="search-gender-none" value="3" <?= (($searchParams['gender'] ?? '') == '3') ? 'checked' : '' ?>> 未回答</label>
                        </div>
                    </div>
                </div>

                <!-- 生年月日 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">生年月日</label>
                    </div>
                    <div class="input">
                        <div class="date-row">
                            <input type="text" id="search-birthday-from" name="birthday_from" placeholder="YYYY-MM-DD" value="<?= htmlspecialchars($searchParams['birthday_from'] ?? '') ?>">
                            <div class="rotate">
                                <i class="fas fa-caret-right"></i>
                            </div>
                            <input type="text" id="search-birthday-to" name="birthday_to" placeholder="YYYY-MM-DD" value="<?= htmlspecialchars($searchParams['birthday_to'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-search-birthday" class="error-flex-right">
                        <?php
                            if (!empty($errors['birthday'])) { 
                                echo $errors['birthday'];
                            }
                        ?>
                    </div>
                </div>

                <!-- 所属会社 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">所属会社</label>
                    </div>
                    <div class="input">
                        <select id="company" name="company">
                            <option value="disabled" <?= (!isset($searchParams['company']) )? 'selected' : '' ?>>会社を選択してください</option>
                            <?php while ($company = $companies->fetch_assoc()): ?>
                            <option value="<?= $company['id'] ?>"
                            <?= (($searchParams['company'] ?? '') == $company['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($company['name']) ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>

                <!-- 表示件数 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">表示件数</label>
                    </div>
                    <div class="input">
                        <select name="limit">
                            <option value="10" <?= (($limit ?? 10) == 10) ? 'selected' : '' ?>>10件</option>
                            <option value="20" <?= (($limit ?? 10) == 20) ? 'selected' : '' ?>>20件</option>
                        </select>
                    </div>
                </div>

                <!-- ボタン -->
                <div class="btn-row">
                    <button type="button" class="btn btn-outline-green" id="reset-btn" onclick="location.href='searchReset.php'">
                        <span class="hide">検索条件を</span>リセット
                    </button>
                    <button type="submit" class="btn btn-green" id="search-btn" name="search-btn">検索</button>
                </div>
            </div>
        </form>

        <!-- 顧客一覧 -->
        <h2>顧客一覧</h2>
        <div class="table-container" id="table-container">
            <table>
                <thead>
                    <tr>
                        <?php require_once 'createSortLink.php'?>                        <th><?php createSortLink('id', 'ID'); ?></th>
                        <th>氏名</th>
                        <th>性別</th>
                        <th>生年月日</th>
                        <th>所属会社</th>
                        <th>メールアドレス</th>
                        <th>電話番号</th>
                        <th>
                            新規登録日
                        </th>
                        <th><?php createSortLink('updated_at', '最終更新日'); ?></th>
                        <th></th>
                    </tr>
                </thead>
                <tbody id="customer">
                    <?php if (isset($customers)): ?>
                    <?php while ($customer = $customers->fetch_assoc()): ?>
                    <tr>
                        <td><?= $customer['id'] ?></td>
                        <td>
                            <p class="fs-small"><?= htmlspecialchars($customer['name_kana']) ?></p>
                            <?= htmlspecialchars($customer['name_kanji'])?>
                        </td>
                        <td class="hide">
                            <?php
                                if($customer['gender'] == 1){
                            ?>
                            男
                            <?php
                                }else if($customer['gender'] == 2){
                            ?>
                            女
                            <?php
                                }else{
                            ?>
                            ‐
                            <?php
                                }
                            ?>
                        </td>
                        <td><?=$customer['birthday']?></td>
                        <td><?= htmlspecialchars($customer['company_name']) ?></td>
                        <td><?=htmlspecialchars($customer['email'])?></td>
                        <td><?=htmlspecialchars($customer['phone_number'])?></td>
                        <?php
                        $created_at = new DateTime($customer['created_at']);
                        $updated_at = new DateTime($customer['updated_at']);
                        ?>

                        <td>
                            <p class="timeStamp"><?=$created_at->format('Y-m-d');?></p>
                            <p class="timeStamp"><?=$created_at->format('H:i:s');?></p>
                        </td>
                        <td>
                            <p class="timeStamp"><?=$updated_at->format('Y-m-d');?></p>
                            <p class="timeStamp"><?=$updated_at->format('H:i:s');?></p>
                        </td>
                        <td class="table-actions">
                            <a href="detail.php?<?= http_build_query(array_merge($_GET, ['id' => $customer['id']])) ?>" name="" class="btn-sm btn-more">
                                <i class="fas fa-arrow-circle-right"></i>
                            </a>
                            <a href="edit.php?<?= http_build_query(array_merge($_GET, ['id' => $customer['id']])) ?>" name="" class="btn-sm btn-edit"><i class="fa-solid fa-pen-to-square"></i></a>

                            <button type="button"
                                class="btn-sm btn-delete-trigger"
                                data-id="<?= $customer['id'] ?>">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
                                        
        <div class="pagination">
            <?php if (isset($page, $totalPages) && $totalPages > 1): ?>
                <?php if ($page > 1): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page - 1])) ?>#table-container" name="page" value="<?= $page - 1 ?>" class="page-link">« 前へ</a>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>#table-container"
                    class="<?= $i === $page ? 'active' : '' ?> page-link">
                    <?= $i ?>
                    </a>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $page + 1])) ?>#table-container" name="page" value="<?= $page + 1 ?>" class=" page-link">次へ »</a>
                <?php endif; ?>

            <?php endif; ?>
        </div>
        <!-- トップへ戻るボタン -->
        <div class="btn-row">
            <a href="index.php" class="btn btn-outline-green">トップページに戻る</a>
        </div>
    </main>
    <div id="delete-overlay">
        <div id="delete-modal">
            <p>本当に削除しますか？</p>
            <form id="delete-form" action="./deleteAction.php" method="POST">
                <input type="hidden" name="delete_customer_id" id="delete-customer-id">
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

    <script src="./js/list-validation.js"></script>
    <script src="./js/delete-modal.js"></script>
</body>
</html>
