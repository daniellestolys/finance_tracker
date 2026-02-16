<?php 
    error_reporting(E_ALL);
    ini_set('display_errors', 1);
    
    /*
    $host = "sql113.infinityfree.com";
    $username = "if0_41120190";
    $password = "";
    $dbname = "if0_41120190_store_db";
    */
    $host = 'localhost';
    $username='dani';
    $password = 'SQLpw8510!';
    $dbname = 'finance_tracker';

    //===Try to connect with PDO (modern, cleaner)
    try {
        $pdo = new PDO(
            "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
            $username,
            $password,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }
    catch(PDOException $e){
        echo "Database connection failed: " . $e->getMessage();
        exit(1);
    }
?>