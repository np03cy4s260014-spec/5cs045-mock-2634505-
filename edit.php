
<?php
require __DIR__.'/connect.php';
try{

    $sql="SELECT hotel_name, price,city_id
FROM exam_hotels
INNER JOIN exam_cities
ON exam_hotels.city_id = exam_cities.city_id";

$stmt=$pdo->query($sql);
$phoneWithBrand=$stmt->fetchAll();
}catch(PDOException $e){
    exit($e->getMessage());
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Document</title>
</head>
<body>
    <h1>hotels</h1>
    <table>
        
    <?php foreach ($exams as $exam) { ?>
        <tr>
    <td><?= htmlspecialchars($exam["hotel_name"]) ?></td>
    <td><?= htmlspecialchars($exam["price"]) ?></td>
    <td><?= htmlspecialchars($exam['city_name']) ?></td>
     <td><a href="edit.php?id=<?htmlspecialchars($value['city_id'])">Edit</a></td>
    </tr>
<?php } ?>
</table>
</body>
</html>

