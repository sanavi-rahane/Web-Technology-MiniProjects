<?php
session_start();

// 1. Game Reset logic ya Initial setup
if (!isset($_SESSION['board']) || isset($_GET['reset'])) {
    $_SESSION['board'] = array_fill(0, 9, ''); // 3x3 grid (9 empty cells)
    $_SESSION['turn'] = 'X';
    $_SESSION['winner'] = null;
}

// 2. Click handle karna
if (isset($_GET['cell']) && $_SESSION['winner'] == null) {
    $id = $_GET['cell'];
    if ($_SESSION['board'][$id] == '') {
        $_SESSION['board'][$id] = $_SESSION['turn'];
        // Turn badalna
        $_SESSION['turn'] = ($_SESSION['turn'] == 'X') ? 'O' : 'X';
        checkWinner();
    }
}

// 3. Winner check karne ka logic
function checkWinner() {
    $b = $_SESSION['board'];
    $winning_combos = [
        [0, 1, 2], [3, 4, 5], [6, 7, 8], // Rows
        [0, 3, 6], [1, 4, 7], [2, 5, 8], // Columns
        [0, 4, 8], [2, 4, 6]             // Diagonals
    ];

    foreach ($winning_combos as $c) {
        if ($b[$c[0]] != '' && $b[$c[0]] == $b[$c[1]] && $b[$c[1]] == $b[$c[2]]) {
            $_SESSION['winner'] = $b[$c[0]];
            return;
        }
    }
    
    if (!in_array('', $b)) {
        $_SESSION['winner'] = 'Draw';
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP Tic-Tac-Toe</title>
    <style>
        body { font-family: sans-serif; text-align: center; margin-top: 50px; }
        .grid { display: grid; grid-template-columns: repeat(3, 100px); gap: 5px; justify-content: center; }
        .cell { width: 100px; height: 100px; background: #eee; display: flex; 
                align-items: center; justify-content: center; font-size: 40px; 
                text-decoration: none; color: #333; border: 1px solid #ccc; }
        .cell:hover { background: #ddd; }
        .winner { color: green; font-size: 24px; margin-bottom: 20px; }
        .reset { margin-top: 20px; display: inline-block; padding: 10px 20px; background: #333; color: #fff; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>

    <h1>Tic-Tac-Toe (PHP)</h1>

    <?php if ($_SESSION['winner']): ?>
        <div class="winner">
            <?php echo ($_SESSION['winner'] == 'Draw') ? "It's a Draw!" : "Winner: Player " . $_SESSION['winner']; ?>
        </div>
    <?php else: ?>
        <p>Current Turn: <b><?php echo $_SESSION['turn']; ?></b></p>
    <?php endif; ?>

    <div class="grid">
        <?php foreach ($_SESSION['board'] as $id => $value): ?>
            <a href="?cell=<?php echo $id; ?>" class="cell"><?php echo $value; ?></a>
        <?php endforeach; ?>
    </div>

    <a href="?reset=1" class="reset">Restart Game</a>

</body>
</html>