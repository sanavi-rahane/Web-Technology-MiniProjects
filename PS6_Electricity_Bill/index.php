<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electricity Bill Calculator</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f7f6; padding-top: 50px; }
        .calculator-card { max-width: 500px; margin: auto; background: white; padding: 30px; border-radius: 15px; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .result-area { margin-top: 20px; font-size: 1.2rem; font-weight: bold; color: #198754; }
    </style>
</head>
<body>

<div class="container">
    <div class="calculator-card">
        <h3 class="text-center mb-4">Electricity Bill Calculator</h3>
        
        <form action="" method="POST">
            <div class="mb-3">
                <label class="form-label">Enter Number of Units:</label>
                <input type="number" name="units" class="form-control" placeholder="e.g. 150" required>
            </div>
            <button type="submit" name="calculate" class="btn btn-primary w-100">Calculate Bill</button>
        </form>

        <?php
        if (isset($_POST['calculate'])) {
            $units = $_POST['units'];
            $bill = 0;

            if ($units <= 50) {
                $bill = $units * 3.50;
            } 
            else if ($units <= 150) {
                // Pehle 50 units @ 3.50 + bache huye @ 4.00
                $bill = (50 * 3.50) + (($units - 50) * 4.00);
            } 
            else if ($units <= 250) {
                // Pehle 50 @ 3.50 + next 100 @ 4.00 + bache huye @ 5.20
                $bill = (50 * 3.50) + (100 * 4.00) + (($units - 150) * 5.20);
            } 
            else {
                // Pehle 50 @ 3.50 + next 100 @ 4.00 + next 100 @ 5.20 + bache huye @ 6.50
                $bill = (50 * 3.50) + (100 * 4.00) + (100 * 5.20) + (($units - 250) * 6.50);
            }

            echo "<div class='result-area text-center border-top pt-3'>";
            echo "Total Bill for $units units is: ₹" . number_format($bill, 2);
            echo "</div>";
        }
        ?>
    </div>
</div>

</body>
</html>


http://localhost/bill_project/index.php