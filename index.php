<?php
require __DIR__ . '/connect.php';
$sql="SELECT hotel_name, price, city_name
FROM exam_hotels
INNER JOIN exam_cities 
ON exam_hotels.city_id = exam_cities.city_id";
$stmt=$pdo->query($sql);
$exams=$stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
     <meta charset="utf-8">
     <link rel="stylesheet" href="style.css">
    </head>
<body>

   <h1>Hotels</h1>


  <form action="add.php" method="post">
  hotel_name: <input type="text" name="hotel_name">
  price : <input type="text" name="price">

  city_id: <input type="number" name="city_id">
    <button type="submit">Add</button>
</form>

<table>
  <tr>
    <th>hotel_name</th>
    <th>price</th>
    <th>city_name</th>
    
  </tr>


  <?php foreach ($exams as $exam){ ?>
    <tr>
    <td><?= htmlspecialchars($exam['hotel_name']) ?></td>
    <td><?= htmlspecialchars($exam['price']) ?></td>
    <td><?= htmlspecialchars($exam['city_name']) ?></td>
    
  </tr>
  <?php } ?>
</table>
</body>
</html>
