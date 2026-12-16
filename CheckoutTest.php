
<?php

use PHPUnit\Framework\TestCase;

class CheckoutTest extends TestCase
{
    private $conn;
    private $userId;
    private $productId = 1;

    protected function setUp(): void
    {
        require __DIR__ . '/../db.php';

        $this->conn = $conn;

        $email = 'checkout_' . uniqid() . '@example.com';
        $name = 'Checkout Tester';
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

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO cart (user_id, product_id, quantity)
             VALUES (?, ?, 1)"
        );

        mysqli_stmt_bind_param(
            $stmt,
            "ii",
            $this->userId,
            $this->productId
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    public function testCheckoutPlacesOrderAndClearsCart()
    {
        $this->conn->begin_transaction();

        try {
            $stmt = mysqli_prepare(
                $this->conn,
                "SELECT SUM(products.price * cart.quantity)
                 FROM cart
                 JOIN products ON cart.product_id = products.id
                 WHERE cart.user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $this->userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $totalAmount);
            $this->assertTrue(mysqli_stmt_fetch($stmt));
            mysqli_stmt_close($stmt);

            $this->assertGreaterThan(0, (float)$totalAmount);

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

            $this->assertTrue(mysqli_stmt_execute($stmt));

            $orderId = mysqli_insert_id($this->conn);
            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $this->conn,
                "INSERT INTO order_items (order_id, product_id, quantity)
                 SELECT ?, product_id, quantity
                 FROM cart
                 WHERE user_id = ?"
            );

            mysqli_stmt_bind_param(
                $stmt,
                "ii",
                $orderId,
                $this->userId
            );

            $this->assertTrue(mysqli_stmt_execute($stmt));
            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $this->conn,
                "DELETE FROM cart WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $this->userId);
            $this->assertTrue(mysqli_stmt_execute($stmt));
            mysqli_stmt_close($stmt);

            $this->conn->commit();

            $stmt = mysqli_prepare(
                $this->conn,
                "SELECT total_amount FROM orders WHERE id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $orderId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $savedTotal);

            $this->assertTrue(mysqli_stmt_fetch($stmt));
            $this->assertEquals(
                (float)$totalAmount,
                (float)$savedTotal
            );

            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $this->conn,
                "SELECT COUNT(*) FROM order_items WHERE order_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $orderId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $itemCount);
            mysqli_stmt_fetch($stmt);

            $this->assertEquals(1, $itemCount);
            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $this->conn,
                "SELECT COUNT(*) FROM cart WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $this->userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $cartCount);
            mysqli_stmt_fetch($stmt);

            $this->assertEquals(0, $cartCount);
            mysqli_stmt_close($stmt);

        } catch (Throwable $e) {
            $this->conn->rollback();
            throw $e;
        }
    }

    protected function tearDown(): void
    {
        if (isset($this->conn, $this->userId)) {

            $stmt = mysqli_prepare(
                $this->conn,
                "SELECT id FROM orders WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $this->userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_bind_result($stmt, $orderId);

            $orderIds = [];

            while (mysqli_stmt_fetch($stmt)) {
                $orderIds[] = $orderId;
            }

            mysqli_stmt_close($stmt);

            foreach ($orderIds as $id) {
                $stmt = mysqli_prepare(
                    $this->conn,
                    "DELETE FROM order_items WHERE order_id = ?"
                );

                mysqli_stmt_bind_param($stmt, "i", $id);
                mysqli_stmt_execute($stmt);
                mysqli_stmt_close($stmt);
            }

            $stmt = mysqli_prepare(
                $this->conn,
                "DELETE FROM orders WHERE user_id = ?"
            );

            mysqli_stmt_bind_param($stmt, "i", $this->userId);
            mysqli_stmt_execute($stmt);
            mysqli_stmt_close($stmt);

            $stmt = mysqli_prepare(
                $this->conn,
                "DELETE FROM cart WHERE user_id = ?"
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
