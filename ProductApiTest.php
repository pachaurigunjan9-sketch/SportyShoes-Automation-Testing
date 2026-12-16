<?php

use PHPUnit\Framework\TestCase;

class ProductApiTest extends TestCase
{
    public function testProductsApiResponse()
    {
        $url = "http://localhost/SportyShoes/api/get_products.php";

        $response = file_get_contents($url);

        $this->assertNotFalse($response);

        $products = json_decode($response, true);

        $this->assertIsArray($products);

        $this->assertNotEmpty($products);
    }
}