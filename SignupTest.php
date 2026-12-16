<?php

use PHPUnit\Framework\TestCase;

class SignupTest extends TestCase
{
    private $conn;
    private $email;

    protected function setUp(): void
    {
        require __DIR__ . '/../db.php';

        $this->conn = $conn;

        $this->email = 'phpunit_' . uniqid() . '@example.com';
    }

    public function testSignupStoresHashedPassword()
    {
        $password = 'TestPass123!';

        $data = http_build_query([
            'name' => 'PHPUnit Tester',
            'email' => $this->email,
            'password' => $password,
            'signup' => 'Signup'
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
            'http://localhost/SportyShoes/signup.php',
            false,
            $context
        );

        $this->assertNotFalse($response);

        $this->assertStringContainsString(
            'Registration successful!',
            $response
        );

        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT password FROM users WHERE email = ?"
        );

        mysqli_stmt_bind_param($stmt, "s", $this->email);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $storedHash);

        $found = mysqli_stmt_fetch($stmt);

        mysqli_stmt_close($stmt);

        $this->assertTrue($found);

        $this->assertNotSame($password, $storedHash);

        $this->assertTrue(password_verify($password, $storedHash));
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