<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>顧客管理システム</title>
    <!-- <link href="css/reset.css" rel="stylesheet" type="text/css" /> -->
    <link rel="stylesheet" href="./css/style.css">
    <link href="https://use.fontawesome.com/releases/v5.0.6/css/all.css" rel="stylesheet">
</head>
<body>
    <main>
        <header>
            <h1><a href="index.php">顧客管理システム</a></h1>
            <nav>
                <a href="index.php"><i class="fas fa-home"></i><span class="sm-none">トップ</span></a>
                <a href="register.php"><i class="fas fa-plus-circle"></i><span class="sm-none">顧客登録</span></a>
                <a href="search.php"><i class="fas fa-list"></i><span class="sm-none">顧客一覧</span></a>
            </nav>
        </header>
        <div class="card">
            <div class="card-wrapper">
                <h2>ようこそ！</h2>
                <p>以下のメニューから操作を選んでください。</p>
                <div>
                    <a href="search.php" class="btn btn-green">顧客検索・一覧</a>
                    <a href="register.php" class="btn btn-green">顧客登録</a>
                    <a href="" class="btn btn-green">所属会社一覧</a>
                </div>
            </div>
        </div>
    </main>

    <footer>
        © 2026 顧客管理システム
    </footer>
</body>
</html>
