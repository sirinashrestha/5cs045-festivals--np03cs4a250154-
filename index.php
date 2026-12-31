<?php
require __DIR__. '/connect.php';

$sql = "SELECT exam_cities.city_id, exam_cities.city_name
		FROM exam_cities
		INNER JOIN exam_festivals 
		ON exam_cities.city_id=exam_festivals.city_id";
$stmt = $pdo -> query($sql);
$festivals = $stmt -> fetchAll();

if($_SERVER['REQUEST_METHOD'] === 'POST'){
	$festival_name = $_POST['festival_name'];
	$days = $_POST['days'];

	try{
	$sql = "INSERT INTO exam_festivals(festival_name,days)
			VALUES (?,?)";
	$stmt = $pdo->prepare($sql);
	$stmt-> execute([$festival_name,$days]);

	header("Location:index.php");
	exit;


	}catch(PDOException $e){
	exit($e->getMessage());
	}

}


?>

<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>Exam</title>
</head>
<body>
	<h1>Festivals</h1>
	<link rel="stylesheet" type="text/css" href="style.css">

	<form method="POST">
		<label for="festival_name">Festival Name:</label><br>
  		<input type="text" name="festival_name"><br><br>

		<label for="days">Days:</label><br>
  		<input type="number" name="days"><br><br>

  		<label for="city_id">City Id:</label><br>
  		<input type="number" name="city_id"><br><br>

  		<button type="Submit">Submit</button>

	</form>

 	
	<table class="table">
		<?php foreach ($festivals as $festival) :?>
			<tr>
				<td>Festival Name:<?=htmlspecialchars($festival['festival_name'])?></td>
				<td>Days:<?=htmlspecialchars($festival['days'])?></td>
				<td>City Name:<?=htmlspecialchars($festival['city_name'])?></td>

				</tr>
		<?php endforeach; ?>
		
	</table>

</body>
</html>