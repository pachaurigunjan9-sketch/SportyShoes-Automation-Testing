<?php

use PHPUnit\Framework\TestCase;

class UserApiTest extends TestCase
{
    public function testUsersApiResponse()
    {
        $url = "http://localhost/SportyShoes/api/get_users.php";

        $response = file_get_contents($url);

        $this->assertNotFalse($response);

        $users = json_decode($response, true);

        $this->assertIsArray($users);

        $this->assertNotEmpty($users);

        $this->assertArrayHasKey('email', $users[0]);
    }
}