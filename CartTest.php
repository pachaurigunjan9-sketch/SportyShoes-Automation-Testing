
<?php

use PHPUnit\Framework\TestCase;

class CartTest extends TestCase
{
    private $conn;
    private $email;
    private $userId;
    private $productId = 1;

    protected function setUp(): void
    {
        require __DIR__ . '/../db.php';

        $this->conn = $conn;
        $this->email = 'cart_' . uniqid() . '@example.com';

        $name = 'Cart Tester';
        $password = password_hash('TestPass123!', PASSWORD_DEFAULT);

        $stmt = mysqli_prepare(
            $this->conn,
            "INSERT INTO users (name, email, password)
             VALUES (?, ?, ?)"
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

    public function testProductCanBeAddedToCart()
    {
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

        $this->assertTrue(mysqli_stmt_execute($stmt));
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare(
            $this->conn,
            "SELECT products.name, products.price, cart.quantity
             FROM cart
             JOIN products ON cart.product_id = products.id
             WHERE cart.user_id = ?"
        );

        mysqli_stmt_bind_param($stmt, "i", $this->userId);
        mysqli_stmt_execute($stmt);

        mysqli_stmt_bind_result(
            $stmt,
            $productName,
            $price,
            $quantity
        );

        $found = mysqli_stmt_fetch($stmt);

        $this->assertTrue($found);
        $this->assertNotEmpty($productName);
        $this->assertGreaterThan(0, $price);
        $this->assertEquals(1, $quantity);

        mysqli_stmt_close($stmt);
    }

    protected function tearDown(): void
    {
        if (isset($this->conn, $this->userId)) {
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
