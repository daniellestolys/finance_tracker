<?php
    require_once(__DIR__ . "/db_conn.php");

    $id = (int)($_GET['id'] ??0);
    if ($id) {
        try {
            $stmt = $pdo->prepare("DELETE from transactions where id=?");
            $stmt -> execute([$id]);
            header("Location:index.php");
            exit;
        }
        catch(PDOException $e) {
            //silently fail or log; for demo ignore;
        }
    }
   
?>