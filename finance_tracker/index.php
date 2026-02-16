<!DOCTYPE html>
<?php error_reporting(E_ALL);
ini_set('display_errors', 1); ?>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>My Personal Finance Tracker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        header {
            background: #5a3c21;
            color: #fff;
            padding: 1rem;
        }

        ul.transaction {
            list-style-type: none;
            padding: 0;
        }

        ul.transaction-list li {
            margin-bottom: 0.8rem;
            padding: 0.5rem 0.8rem;
            background: #f9f3e8;
            border-left: 4px solid #c99d5a;
        }
    </style>
</head>

<body>

    <header>
        <h1>My Personal Finance Tracker</h1>
    </header>
    <div class="container">
        <!-- === php part : read from MySql === -->
        <?php
        //this loads the php connection
        require_once(__DIR__ . "/db_conn.php");


        try {
            //fetch all transactions
            $stmt = $pdo->query("SELECT * from transactions ORDER by created_at DESC");

            if ($stmt->rowCount() == 0) {
                echo "<p>No transactions.</p>";
            } else {
                echo "<ul class='transaction_list'>";
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<li>";
                    echo "<strong>" . htmlspecialchars($row['type']) . "</strong> - $" . $row['amount'];
                    echo " | <a href='edit_transaction.php?id=" . $row['id'] . "'>Edit</a>";
                    echo " | <a href='delete_transaction.php?id=" . $row['id'] . "' onclick=\"return confirm('Delete?')\">Delete</a>";  // FIXED!

                    if (!empty($row['description'])) {
                        echo " - " . htmlspecialchars($row['description']);
                    }
                    echo "</li>";
                }
                echo "</ul>";
            }

            echo "<a href='add_transaction.php'>Add Transaction</a>";
        } catch (PDOException $e) {
            echo "<p><strong>Database Error:</strong> " . $e->getMessage() . "</p>";
        }
        ?>

        <?php
        $income = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='income'")->fetchColumn() ?: 0;
        $expense = $pdo->query("SELECT SUM(amount) FROM transactions WHERE type='expense'")->fetchColumn() ?: 0;
        $balance = $income - $expense;



        echo "<div style='background:#e8f4f8; padding:20px 0; border-radius:8px;'>";
        echo            "<h2>Balance Summary</h2>";
        echo "<p><strong>Total Income</strong> $" . number_format($income, 2) . " </p>";
        echo "<p><strong>Total Expenses</strong> $" . number_format($expense, 2) . " </p>";
        echo "<p><strong>Balance</strong><span style=' font-size:1.2em; color:" . ($balance >= 0 ? 'green' : 'red') . "'> $" . number_format($balance, 2) . "</span></p>";
        echo        "</div>";
        echo    "</div>";
        ?>
        <h3>Expense Categories</h3>
        <div style="width:350px;height:250px; margin:20px 0;">
            <canvas id="expenseChart"></canvas>
        </div>
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                fetch('api_categories.php')
                    .then(r => r.json())
                    .then(data => new Chart(document.getElementById('expenseChart'), {
                        type: 'pie',
                        data: {
                            labels: data.labels,
                            datasets: [{
                                data: data.values,
                                backgroundColor: [
                                    'red', 'blue', 'green', 'orange', 'purple',
                                    'pink', 'teal', 'lime', 'navy', 'olive'
                                ]
                            }]
                        }

                    }))
            </script>
</body>

</html>