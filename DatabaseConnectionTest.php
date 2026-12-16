<?php

use PHPUnit\Framework\TestCase;

class DatabaseConnectionTest extends TestCase
{
    public function testDatabaseConnection()
    {
        require __DIR__ . '/../db.php';

        $this->assertInstanceOf(mysqli::class, $conn);
    }
}