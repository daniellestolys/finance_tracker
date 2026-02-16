<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Edit Transaction - Personal Finance Tracker</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            max-width: 500px;
            margin: 0 auto;
            padding: 20px;
        }

        label {
            display: block;
            margin-top: 1rem;
            font-wight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 8px;
            box-sizing: border-box;
        }

        button {
            background: #4caf50;
            color: white;
            padding: 10px 20px;
            border: none;
            cursor: pointer;
            margin-top: 1rem;
        }

        .error {
            color: red;
        }
    </style>
</head>

<body>
    <?php require_once(__DIR__ . "/db_conn.php");
    $id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);  // GET loads, POST updates

    if (!$id) die("No ID: GET=" . ($_GET['id'] ?? '') . " POST=" . ($_POST['id'] ?? ''));
    if ($_POST) {
        $type = trim($_POST['type'] ?? '');
        $category = trim($_POST['category'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $amount = floatval(trim($_POST['amount'] ?? 0));
        $date = trim($_POST['date'] ?? date('Y-m-d'));

        if (empty($type) || !is_numeric($amount) || $amount < 0) {
            $error = 'Invalid Input';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE transactions set type=?, category=?, description=?, amount=?,date=? where id=?");
                $stmt->execute([$type, $category, $description, $amount, $date, $id]);
                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                $error = 'DB error: ' . $e->getMessage();
            }
        }
    }
    //fetch current data
    $stmt = $pdo->prepare("SELECT * from transactions where id=?");
    $stmt->execute([$id]);
    $transaction = $stmt->fetch();
    if (!$transaction) {
        die('Transaction not found.');
    }
    ?>
    <h1>Edit Transactions</h1>
    <?php if (isset($error)) {  ?>
        <p class="error">
            <?= htmlspecialchars($error) ?>
        </p>
    <?php } ?>

    <form method="post" action="edit_transaction.php">
        <input type="hidden" name="id" value="<?= $id ?>"> <!-- NO spaces/quotes! -->

        <label>Type</label>
        <input name="type" value="<?= htmlspecialchars($transaction['type']) ?>" required>
        <label>Category</label>
        <input name="category" value="<?= htmlspecialchars($transaction['category']) ?>" required>
        <label>Description</label>
        <textarea name="description">
                <?= htmlspecialchars($transaction['description']) ?>
            </textarea>
        <label>Amount:</label>
        <input name="amount" value="<?= $transaction['amount'] ?>" type="number" step="0.01" min="0" required>
        <input name="date" value="<?= $transaction['date'] ?>" type="date">
        <button type="submit">Update Transaction</button>
        <a href="index.php">Cancel</a>

    </form>
</body>

</html>