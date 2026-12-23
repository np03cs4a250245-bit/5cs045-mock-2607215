<?php
require __DIR__ . '/connect.php';

$stmt = $pdo->query('SELECT petID, petName, species FROM exam_pets ORDER BY petID DESC');
$pets = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pet Book</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Pet Book</h1>

        <form action="insert.php" method="POST">
            <div>
                <label for="petName">Pet Name:</label>
                <input type="text" id="petName" name="petName" required>
            </div>

            <div>
                <label for="species">Species:</label>
                <select id="species" name="species" required>
                    <option value="">-- Select a species --</option>
                    <option value="dog">Dog</option>
                    <option value="cat">Cat</option>
                    <option value="other">Other</option>
                </select>
            </div>

            <button type="submit">Submit</button>
        </form>

        <div class="cards">
            <?php foreach ($pets as $row): ?>
                <div class="card">
                    <p>ID: <?= htmlspecialchars((string) $row['petID']) ?></p>
                    <p>Name: <?= htmlspecialchars($row['petName']) ?></p>
                    <p>Species: <?= htmlspecialchars($row['species']) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</body>
</html>
