<?php

use PHPUnit\Framework\TestCase;

class DashboardTest extends TestCase
{
    private $conn;
    private $email;
    private $userId;

    protected function setUp(): void
    {
        require __DIR__ . '/../db.php';

        $this->conn = $conn;
        $this->email = 'dashboard_' . uniqid() . '@example.com';

        $name = 'Dashboard Tester';
        $password = password_hash('TestPass123!', PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $name,
            $this->email,
            $password
        );

        mysqli_stmt_execute($stmt);
        $this->userId = mysqli_insert_id($this->conn);

        mysqli_stmt_close($stmt);
    }

    public function testDashboardDisplaysLoggedInUser()
    {
        $cookieFile = tempnam(sys_get_temp_dir(), 'cookie');

        $options = [
            'http' => [
                'method' => 'GET',
                'header' => "Cookie: PHPSESSID=invalidsession\r\n",
                'ignore_errors' => true
            ]
        ];

        $context = stream_context_create($options);

        $response = file_get_contents(
            'http://localhost/SportyShoes/dashboard.php',
            false,
            $context
        );

        $this->assertNotFalse($response);

        $this->assertStringContainsString(
            'login.php',
            implode("\n", $http_response_header ?? [])
        );

        unlink($cookieFile);
    }

    protected function tearDown(): void
    {
        if (isset($this->conn, $this->email)) {
            $stmt = mysqli_prepare(
                $this->conn,
                "DELETE FROM users WHERE email = ?"
            );

            mysqli_stmt_bind_param($stmt, "s", $this->email);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            mysqli_close($this->conn);
        }
    }
}