# Sporty Shoes – Automation Testing Project

## 1. Project Overview
Sporty Shoes is an e-commerce web application developed using PHP and MySQL. This project focuses on testing the application's main functionalities using different software testing tools and techniques.

## 2. Project Objectives
- Test the main website functionalities.
- Automate website testing using Selenium WebDriver and TestNG.
- Perform backend unit testing using PHPUnit.
- Test REST API endpoints using Postman.
- Perform load testing using Apache JMeter.

## 3. Tools and Technologies
- **Programming Language:** Java, PHP
- **Database:** MySQL
- **Automation Tool:** Selenium WebDriver
- **Testing Framework:** TestNG
- **Unit Testing:** PHPUnit
- **API Testing:** Postman
- **Performance Testing:** Apache JMeter
- **Build Tool:** Maven
- **Server:** XAMPP
- **Version Control:** GitHub

## 4. Selenium Automation Testing
The following test cases were automated using Selenium WebDriver and TestNG:

1. Product Test
2. Login Test
3. Invalid Login Test
4. Signup Test
5. Dashboard Test
6. Cart Test
7. Checkout Test
8. Order History Test

**Execution Result:**
- Total Tests: 8
- Passed: 8
- Failed: 0
- Skipped: 0

The Selenium Maven project and TestNG execution reports are included in `sportyshoes.zip`.

## 5. Backend Unit Testing
PHPUnit was used to test backend functionality.

Tested modules:
- Database Connection
- Product API
- User API
- Signup
- Login
- Dashboard
- Cart
- Checkout
- Order History

**Execution Result:**
- Total Tests: 9
- Assertions: 34
- Passed: 9
- Failed: 0

## 6. REST API Testing
Two GET API endpoints were tested:

- `http://localhost/SportyShoes/api/get_products.php`
- `http://localhost/SportyShoes/api/get_users.php`

The Products API retrieves product information, and the Users API retrieves registered user information.

Both API requests were executed successfully in Postman.

## 7. Performance Testing Using JMeter
Apache JMeter was used to test:

- Sporty Shoes Homepage
- Product Details Page

The HTTP GET requests were executed successfully, and the response status was verified as HTTP 200 OK.

The JMeter test plan and CSV reports are included in the repository.

## 8. Project Repository
GitHub Repository:

https://github.com/pachaurigunjan9-sketch/SportyShoes-Automation-Testing

## 9. Conclusion
This project provided practical experience in functional testing, automation testing, backend unit testing, API testing, and performance testing.

The testing activities helped verify the main functionalities of the Sporty Shoes application and identify areas for further improvement.

## 10. Future Enhancements
- Improve application security.
- Add more product categories.
- Improve search and filtering functionality.
- Add more automated test scenarios.
- Enhance performance and user experience.
