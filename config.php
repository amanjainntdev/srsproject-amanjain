<?php
class Database {
    private string $host = 'localhost';
    private string $username = 'root';
    private string $password = '';
    private string $database = 'course_registration';
    private ?mysqli $connection = null;

    public function connect(): mysqli {
        if ($this->connection instanceof mysqli) {
            return $this->connection;
        }

        $this->connection = new mysqli(
            $this->host,
            $this->username,
            $this->password,
            $this->database
        );

        if ($this->connection->connect_error) {
            die('Database connection failed: ' . $this->connection->connect_error);
        }

        return $this->connection;
    }
}

function sanitize_input(string $value): string {
    return htmlspecialchars(trim($value), ENT_QUOTES, 'UTF-8');
}
?>
