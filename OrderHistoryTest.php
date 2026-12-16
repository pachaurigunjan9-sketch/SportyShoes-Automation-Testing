
<?php

use PHPUnit\Framework\TestCase;

class OrderHistoryTest extends TestCase
{
    private $conn;
    private $userId;
    private $orderId;

    protected function setUp(): void
    {
        require __DIR__ . '/../db.php';

        $this->conn = $conn;

        $name = 'Order History Tester';
        $email = 'history_' . uniqid() . '@example.com';
        $password = password_hash('TestPass123!', PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO users (name, email, password)
             VALUES (?, ?, ?)"
        );

        mysqli_stmt_bind_param($stmt, "sss", $name, $email, $password);
        mysqli_stmt_execute($stmt);

        $this->userId = mysqli_insert_id($this->conn);
        mysqli_stmt_close($stmt);

        $totalAmount = 1999.00;

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO orders (user_id, total_amount)
             VALUES (?, ?)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "id",
            $this->userId,
            $totalAmount
        );

        mysqli_stmt_execute($stmt);

        $this->orderId = mysqli_insert_id($this->conn);
        mysqli_stmt_close($stmt);
    }

    public function testOrderHistoryDisplaysSavedOrders()
    {
        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT id, total_amount
             FROM orders
             WHERE user_id = ?
             ORDER BY id DESC"
        );

        mysqli_stmt_bind_param($stmt, "i", $this->userId);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $orderId,
            $totalAmount
        );

        $this->assertTrue(mysqli_stmt_fetch($stmt));

        $this->assertEquals($this->orderId, $orderId);

        $this->assertEquals(1999.00, (float)$totalAmount);

        mysqli_stmt_close($stmt);
    }

    protected function tearDown(): void
    {
        if (isset($this->conn, $this->userId)) {

            $stmt = mysqli_prepare(
                $this->conn,
                "DELETE FROM orders WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $this->userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $this->conn,
                "DELETE FROM users WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $this->userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            mysqli_close($this->conn);
        }
    }
}
