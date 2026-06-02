# Heroku デプロイ手順

## 1. GitHub にあげる

```bash
cd customer-management-heroku
git init
git add .
git commit -m "Initial commit"
git branch -M main
git remote add origin https://github.com/自分のユーザー名/リポジトリ名.git
git push -u origin main
```

## 2. Heroku アプリ作成

```bash
heroku login
heroku create アプリ名
heroku addons:create jawsdb:kitefin
```

## 3. DB テーブル作成

JawsDB の接続情報を確認します。

```bash
heroku config:get JAWSDB_URL
```

表示されたURLを使って MySQL クライアント等から接続し、`database/schema.sql` を実行してください。

例：

```bash
mysql -h ホスト名 -u ユーザー名 -p DB名 < database/schema.sql
```

## 4. Heroku にデプロイ

```bash
heroku git:remote -a アプリ名
git push heroku main
heroku open
```

## 補足

- `lib/DBCon.php` は Heroku では `JAWSDB_URL` / `CLEARDB_DATABASE_URL` / `DATABASE_URL` を自動で見に行きます。
- ローカルでは `localhost / root / パスワードなし / customer_management_system` に接続します。
- 入口は `index.php` です。
