<?php
class DBCon {
    private $dbServer = "localhost";
    private $dbUser = "root";
    private $dbPassword = "";
    private $dbName = "customer_management_system";

    // DB接続リソース
    private $resource;

    public function __construct()
    {
        // Heroku + JawsDB/ClearDB では環境変数からDB接続情報を取得する。
        // ローカルでは下の固定値（localhost / root / 空パスワード）を使う。
        $databaseUrl = getenv('JAWSDB_URL') ?: getenv('CLEARDB_DATABASE_URL') ?: getenv('DATABASE_URL');

        if ($databaseUrl) {
            $parts = parse_url($databaseUrl);
            $this->dbServer = $parts['host'] ?? $this->dbServer;
            $this->dbUser = $parts['user'] ?? $this->dbUser;
            $this->dbPassword = $parts['pass'] ?? $this->dbPassword;
            $this->dbName = isset($parts['path']) ? ltrim($parts['path'], '/') : $this->dbName;
            $port = $parts['port'] ?? 3306;
        } else {
            $port = 3306;
        }

        $this->resource = new mysqli(
            $this->dbServer,
            $this->dbUser,
            $this->dbPassword,
            $this->dbName,
            $port
        );

        if ($this->resource->connect_error) {
            die("DB接続失敗: " . $this->resource->connect_error);
        }

        $this->resource->set_charset("utf8mb4");
    }

    public function getResource()
    {
        return $this->resource;
    }
}
