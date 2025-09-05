<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $total_days = floatval($_POST['total_days']);
    $daily_rate = floatval($_POST['daily_rate']);
    
    
    $total_salary = $total_days * $daily_rate;
} else {
    
    header("Location: system.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Salary Result</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <style>
        body {
            background-color: #e9ecef;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: Arial, sans-serif;
        }
        .result-box {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 6px 20px rgba(0,0,0,0.1);
            width: 400px;
            text-align: center;
        }
        .result-box h2 {
            color: #ff0000ff;
            margin-bottom: 20px;
        }
        .result-box p {
            font-size: 1.3rem;
            margin: 10px 0;
        }
        .btn-back {
            margin-top: 25px;
            width: 100%;
        }
    </style>
</head>
<body>
    <div class="result-box">
        <h2>Salary Calculation</h2>
        <p><strong>Total Days Worked:</strong> <?= htmlspecialchars($total_days) ?></p>
        <p><strong>Daily Rate (PHP):</strong> ₱<?= number_format($daily_rate, 2) ?></p>
        <p><strong>Total Salary:</strong> <span class="text-success">₱<?= number_format($total_salary, 2) ?></span></p>
        <a href="system.php" class="btn btn-secondary btn-back">← Back to Calculator</a>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
