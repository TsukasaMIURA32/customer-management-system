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

    ?>
    <header>
        <h1><a href="index.php">顧客管理システム</a></h1>
        <nav>
            <a href="index.php"><i class="fas fa-home"></i><span class="sm-none">トップ</span></a>
            <a href="register.php"><i class="fas fa-plus-circle"></i><span class="sm-none">顧客登録</span></a>
        </nav>
    </header>

    <main class="main-wrapper">
        <h2>顧客検索</h2>

        <!-- 検索フォーム -->
        <form action="search_action.php" method="POST" class="card">
            <div class="card-wrapper">
                <!-- 氏名（漢字） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名 <span class="d-sm">（漢字）</span></label>
                    </div>
                    <div class="input">
                        <input type="text" id="search-name-kanji" name="name_kanji" placeholder="（例：山田　太郎）"  value="<?= htmlspecialchars($search['name_kanji'] ?? '') ?>">
                    </div>
                </div>

                <!-- 氏名（カナ） -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">姓名<span class="d-sm">（カナ）</span></label>
                    </div>
                    <div class="input">
                        <input type="text" id="search-name-kana" name="name_kana" placeholder="（例：ヤマダ　タロウ）" value="<?= htmlspecialchars($search['name_kana'] ?? '') ?>">
                    </div>
                </div>

                <!-- 性別 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">性別</label>
                    </div>
                    <div class="input">
                        <div class="gender-row">
                            <label><input type="radio" name="gender" id="search-gender-male" value="1" <?= (($search['gender'] ?? '') == '1') ? 'checked' : '' ?>> 男</label>
                            <label><input type="radio" name="gender" id="search-gender-female" value="2" <?= (($search['gender'] ?? '') == '2') ? 'checked' : '' ?>> 女</label>
                            <label><input type="radio" name="gender" id="search-gender-none" value="3" <?= (($search['gender'] ?? '') == '3') ? 'checked' : '' ?>> 未回答</label>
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
                            <input type="text" id="search-birthday-from" name="birthday_from" placeholder="YYYY-MM-DD" value="<?= htmlspecialchars($search['birthday_from'] ?? '') ?>">
                            <div class="rotate">
                                <i class="fas fa-caret-right"></i>
                            </div>
                            <input type="text" id="search-birthday-to" name="birthday_to" placeholder="YYYY-MM-DD" value="<?= htmlspecialchars($search['birthday_to'] ?? '') ?>">
                        </div>
                    </div>
                </div>
                <div class="error-row">
                    <div class="error-flex-left"></div>
                    <div id="error-search-birthday" class="error-flex-right"></div>
                </div>

                <!-- 所属会社 -->
                <div class="form-row">
                    <div class="label">
                        <label class="form-label">所属会社</label>
                    </div>
                    <div class="input">
                        <select id="company" name="company">
                            <option value="disabled" <?= (!isset($search['company']) )? 'selected' : '' ?>>会社を選択してください</option>
                            <?php while ($company = $companies->fetch_assoc()): ?>
                            <option value="<?= $company['id'] ?>"
                            <?= (($search['company'] ?? '') == $company['id']) ? 'selected' : '' ?>>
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
                            <option value="10" <?= (($search['limit'] ?? 10) == 10) ? 'selected' : '' ?>>10件</option>
                            <option value="20" <?= (($search['limit'] ?? 10) == 20) ? 'selected' : '' ?>>20件</option>
                        </select>
                    </div>
                </div>

                <!-- ボタン -->
                <div class="btn-row">
                    <button type="button" class="btn btn-outline-green" id="reset-btn" onclick="location.href='search_reset.php'">
                        <span class="hide">検索条件を</span>リセット
                    </button>
                    <button type="submit" method="POST" class="btn btn-green" id="search-btn" name="search-btn">検索</button>
                </div>
            </div>



            <!-- 顧客一覧 -->
            <h2>顧客一覧</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>
                                <?php
                                    $currentSort  = $_SESSION['search']['sort'] ?? '';
                                    $currentOrder = $_SESSION['search']['order'] ?? 'asc';
                                    

                                    if ($currentSort === 'id') {
                                        $newOrder = $currentOrder === 'asc' ? 'desc' : 'asc';

                                        // var_dump($newOrder);
                                    } else {
                                        $newOrder = 'asc';
                                        // var_dump('２つめ！');
                                    }
                                ?>
                                <button type="submit"
                                    name="sort"
                                    value="id"
                                    formaction="search_action.php"
                                    class="sort-btn">
                                    ID
                                    <input type="hidden" name="order" value="<?= $newOrder ?>">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </th>
                            <th>氏名</th>
                            <th>性別</th>
                            <th>生年月日</th>
                            <th>所属会社</th>
                            <th>メールアドレス</th>
                            <th>電話番号</th>
                            <th>
                                新規登録日
                            </th>
                            <th>
                                <?php
                                $currentSort  = $_SESSION['search']['sort'] ?? 'updated_at';
                                $currentOrder = $_SESSION['search']['order'] ?? 'asc';

                                if ($currentSort === 'updated_at') {
                                    $newOrder = $currentOrder === 'asc' ? 'desc' : 'asc';
                                } else {
                                    $newOrder = 'asc';
                                }
                                ?>
                                <button type="submit"
                                    name="sort"
                                    value="updated_at"
                                    formaction="search_action.php"
                                    class="sort-btn">
                                    最終更新日
                                    <input type="hidden" name="order" value="<?= $newOrder ?>">
                                    <i class="fas fa-sort"></i>
                                </button>
                            </th>

                            <th></th>
                        </tr>
                    </thead>
                    <tbody id="customer">
                        <?php if (isset($customers)): ?>
                        <?php while ($customer = $customers->fetch_assoc()): ?>
                        <tr>
                            <td><?=$customer['id']?></td>
                            <td>
                                <p class="fs-small"><?=$customer['name_kana']?></p>
                                <?=$customer['name_kanji']?>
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
                            <td><?=$customer['company_name']?></td>
                            <td><?=$customer['email']?></td>
                            <td><?=$customer['phone_number']?></td>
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
                                <a href="detail.php?id=<?=$customer['id']?>" name="" class="btn-sm btn-more">
                                    <i class="fas fa-arrow-circle-right"></i>
                                </a>
                                <a href="edit.php?id=<?=$customer['id']?>" name="" class="btn-sm btn-edit"><i class="fa-solid fa-pen-to-square"></i></a>

                                <form action="./delete_action.php" method="POST" name="deleteForm" >
                                    <input type="hidden" name="customer_id" value="<?= $customer['id'] ?>" />
                                    
                                    <button type="submit" class="btn-sm btn-delete">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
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
                    <button type="submit" name="page" value="<?= $page - 1 ?>" class="page-link">« 前へ</button>
                <?php endif; ?>

                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                    <button
                        type="submit"
                        name="page"
                        value="<?= $i ?>"
                        class="<?= $i === $page ? 'active' : '' ?> page-link">
                        <?= $i ?>
                    </button>
                <?php endfor; ?>

                <?php if ($page < $totalPages): ?>
                    <button type="submit" name="page" value="<?= $page + 1 ?>" class=" page-link">次へ »</button>
                <?php endif; ?>

            <?php endif; ?>
            </div>

        </form>
        <!-- トップへ戻るボタン -->
        <div class="btn-row">
            <a href="index.php" class="btn btn-outline-green">トップページに戻る</a>
        </div>
    </main>

    <footer>© 2026 顧客管理システム</footer>

    <script src="./js/list-validation.js"></script>
</body>
</html>
