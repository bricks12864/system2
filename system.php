<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daily Rate Salary Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #131415ff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        }
        .calculator {
            background: white;
            padding: 25px 30px;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(249, 249, 249, 0.1);
            width: 360px;
        }
        .calculator h2 {
            margin-bottom: 20px;
            color: #ff0000ff;
            text-align: center;
        }
        .btn-primary {
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="calculator">
        <h2>Daily Rate Salary Calculator</h2>
        <form action="back.php" method="post">
            <div class="mb-3">
                <label for="total_days" class="form-label">Total Days Worked</label>
                <input type="number" min="0" step="1" class="form-control" id="total_days" name="total_days" required />
            </div>
            <div class="mb-3">
                <label for="daily_rate" class="form-label">Daily Rate (PHP)</label>
                <input type="number" min="0" step="0.01" class="form-control" id="daily_rate" name="daily_rate" required />
            </div>
            <button type="submit" class="btn btn-primary">Calculate Salary</button>
        </form>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
