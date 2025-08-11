<?php
// PDO (PHP Data Objects) is a consistent, secure, and flexible database access layer in PHP 
// that allows developers to connect to and interact with different types of databases using the same set of functions. 
// Unlike older methods like mysql_* functions, PDO supports multiple database systems such as MySQL, PostgreSQL, SQLite, and more, 
// making it easier to switch databases without rewriting code. PDO uses prepared statements which help prevent 
// SQL injection attacks by separating SQL logic from data input. Additionally, it provides useful features like transaction support, 
// error handling, and the ability to fetch data in various formats. Overall, PDO improves both the security and portability of PHP database applications.


// db.php - PDO database connection

$host = 'localhost';        // Your DB host
$db   = 'user_management_system';    // Your DB name
$user = 'root';    // Your DB username
$pass = '486205';    // Your DB password
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // Show errors as exceptions
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // Fetch associative arrays
];

try {
    $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
    // The backslash \ before PDOException in PHP is used to specify the global namespace
    // If connection fails, show error message
    throw new \PDOException($e->getMessage(), (int)$e->getCode());
}
?>
