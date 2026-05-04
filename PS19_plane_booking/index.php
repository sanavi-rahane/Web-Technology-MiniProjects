<?php
session_start();

// 1. Initialize Airplane Seats (10 Rows, 4 Columns)
if (!isset($_SESSION['seats'])) {
    $seats = [];
    for ($i = 1; $i <= 10; $i++) {
        for ($j = 'A'; $j <= 'D'; $j++) {
            $seats[$i . $j] = "Available"; // e.g., 1A, 1B... are Available
        }
    }
    $_SESSION['seats'] = $seats;
}

// 2. Logic: Handle Booking Request
$msg = "";
if (isset($_POST['book_seat'])) {
    $selected_seat = $_POST['seat_no'];
    
    if ($_SESSION['seats'][$selected_seat] == "Booked") {
        $msg = "<div class='error'>Seat $selected_seat is already taken!</div>";
    } else {
        $_SESSION['seats'][$selected_seat] = "Booked";
        $msg = "<div class='success'>Seat $selected_seat booked successfully!</div>";
    }
}

// 3. Reset Plane (Optional)
if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Airplane Seat Booking</title>
    <style>
        body { font-family: sans-serif; text-align: center; background: #f0f2f5; }
        .plane-container { background: white; padding: 20px; display: inline-block; border-radius: 50px 50px 10px 10px; border: 3px solid #ccc; margin-top: 20px; }
        .grid { display: grid; grid-template-columns: repeat(4, 50px); gap: 10px; margin-top: 20px; }
        .seat { width: 50px; height: 50px; border: 1px solid #999; display: flex; align-items: center; justify-content: center; cursor: pointer; border-radius: 5px; font-size: 12px; }
        .Available { background-color: #d4edda; color: #155724; }
        .Booked { background-color: #f8d7da; color: #721c24; cursor: not-allowed; }
        .aisle { margin-right: 20px; } /* Space between seat B and C */
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        .legend { margin: 20px; }
        .legend span { padding: 5px 15px; margin: 5px; border-radius: 4px; }
    </style>
</head>
<body>

    <h1>✈️ Flight Seat Selection</h1>
    <?php echo $msg; ?>

    <div class="legend">
        <span class="Available">Available</span>
        <span class="Booked">Booked</span>
    </div>

    <div class="plane-container">
        <h3>Cockpit / Front</h3>
        <div class="grid">
            <?php 
            foreach ($_SESSION['seats'] as $seat_no => $status) {
                // Add Aisle space after column B
                $style = (strpos($seat_no, 'B') !== false) ? "aisle" : "";
                echo "<div class='seat $status $style'>$seat_no</div>";
            }
            ?>
        </div>
    </div>

    <div style="margin-top: 30px;">
        <form method="POST">
            <label>Enter Seat Number (e.g. 1A, 5C):</label><br>
            <input type="text" name="seat_no" placeholder="Seat No" required style="padding: 8px; text-transform: uppercase;">
            <button type="submit" name="book_seat" style="padding: 8px 20px; background: #007bff; color: white; border: none; cursor: pointer;">Book Now</button>
        </form>
        <br>
        <a href="index.php?reset=1" style="color: grey; font-size: 12px;">Reset All Seats</a>
    </div>

</body>
</html>

<!-- 
Session-Based Storage: Maine $_SESSION ka use kiya hai taaki jab aap ek seat book karein, toh page refresh hone par wo "Booked" hi rahe.

The Grid: foreach loop ke zariye har seat ko status ke hisab se class (Available ya Booked) di gayi hai. CSS se humne available ko Green aur booked ko Red color diya hai.

Booking Process: User seat ka naam (jaise '1A') input box mein dalta hai. PHP check karta hai ki wo pehle se booked toh nahi hai, agar nahi toh use update kar deta hai.

Aisle Logic: Flight mein beech mein rasta hota hai, isliye humne column 'B' ke baad extra margin (aisle class) add ki hai taaki seating arrangement real plane jaisa dikhe. -->