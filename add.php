



<?php
require __DIR__ . '/connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name'] ?? '');
    $price = $_POST['price'] ?? '';


    if ($name !== '' && is_numeric($price) && $price >= 0) {

        $stmt = $pdo->prepare(
            "INSERT INTO exam_hotels(hotel_name, price) VALUES (?, ?)"
        );

        $stmt->execute([$name, $price]);
    }
}

header('Location: index.php');
exit;
