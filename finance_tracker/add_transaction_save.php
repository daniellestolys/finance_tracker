<?php
    require_once(__DIR__ . "/db_conn.php");
   
    //sanitize and validate input
    $type = trim($_POST['type'] ?? '');
    
    $category = trim($_POST['category'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $amount = floatval(trim($_POST['amount'] ?? 0));
   
    $date = trim($_POST['date'] ?? date('Y-m-d'));

    //simple validation
    if (empty($category)) {
        echo "<h2>Error</h2><p>Please provice a category</p>";
        echo "<a href='add_transaction.php'> <- try again</a>";
    }

    //keep price clean
    $amount = number_format($amount, 2, '.', '');
    
    //insert into transactions table
    try {
        $stmt = $pdo -> prepare (
            "INSERT into transactions (type, category, description, amount,date) values(?,?,?,?,?)"
        );
        $stmt -> execute([$type, $category, $description, $amount,$date]);
      //redirect to transaction list so can see new row
        header("Location: index.php");
        exit;
    }
    catch (PDOException $e){
        echo "<h2>Error</h2><p>Failed to save transaction: " . $e->getMessage() . "</p>";
        echo "<a href='add_transaction.php'> <- try again</a>";
    }
        
?>