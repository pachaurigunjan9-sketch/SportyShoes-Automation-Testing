<?php

use PHPUnit\Framework\TestCase;

class LoginTest extends TestCase
{
    private $conn;
    private $email;
    private $password;

    protected function setUp(): void
    {
        require __DIR__ . '/../db.php';

        $this->conn = $conn;
        $this->email = 'login_' . uniqid() . '@example.com';
        $this->password = 'TestPass123!';

        $hashedPassword = password_hash(
            $this->password,
            PASSWORD_DEFAULT
        );

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO users (name, email, password) VALUES (?, ?, ?)"
        );

        $name = 'Login Tester';

        mysqli_stmt_bind_param(
            $stmt,
            "sss",
            $name,
            $this->email,
            $hashedPassword
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    public function testLoginWithValidCredentials()
    {
        $data = http_build_query([
            'email' => $this->email,
            'password' => $this->password,
            'login' => 'Login'
        ]);

        $options = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/x-www-form-urlencoded\r\n",
                'content' => $data,
                'ignore_errors' => true
            ]
        ];

        $context = stream_context_create($options);

        $response = file_get_contents(
            'http://localhost/SportyShoes/login.php',
            false,
            $context
        );

        $this->assertNotFalse($response);

        $this->assertStringContainsString(
            'dashboard.php',
            implode("\n", $http_response_header ?? [])
        );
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