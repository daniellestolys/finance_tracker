<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <title>Add transaction</title>
        <style>
            body { 
                font-family:Arial, sans-serif;
            }
            form { 
                max-width:500px;
                margin:0 auto;
            }
            label {
                display:block;
                margin-top:1em;
                font-weight:bold;
            }
            input, textarea{
                width:100%;
                padding:0.5rem;
            }
            input[type="submit"] {
                margin-top:1.5rem;
                padding:0.7rem;
                background:#5a3c21;
                color:white;
                border:none;
                cursor:pointer;
            }
        </style>
    </head>
    <body>
        <h1>Add Transaction</h1>
        <form method="POST" action="add_transaction_save.php">
            <label for="type">Type</label>
            <select name="type" required>
                <option value="income">Income</option>
                <option value="expense">Expense</option>
            </select>
            <br>
            <label for="category">Category</label>
            <input type="text" id="category" name="category" required>
            <label for="description">Description (optional)</label>
            <textarea id="description" name="description" rows=3></textarea>
            <label for="amount">Amount</label>
            <input type="number" id="amount" name="amount" step="0.01" min="0" required>
            <input type="date" id="date" name="date">
            <p>
                <input type="submit" value="Add Transaction"  >
            </p>
            <p>
                <a href="index.php"> <- back to Transactions</a>
            </p>

        </form>
    </body>
</html>