<html>
<head>
</head>
<body bgcolor="#99cc99">
<?php
$number1 = $_POST["number1"];
$number2 = $_POST["number2"];
	if($number1 == 0 || $number1 ==1)
		$number1 = 2;
	if($number2 == 0){
		$number2=10;
	}
	if($number1 >= $number2){
		echo "<h2>Введите первое число меньше второго!</h2>";
		return;
	}
	echo "<table border=3 cellpadding=5><tr>";
	for($z = 1; $z <=10; $z++)
		echo "<th bgcolor=\"#99cc33\">".$z."</th>";
	echo "</tr>";
	for($i = $number1; $i <= $number2; $i++) {
		echo "<tr>";
		for( $y = 1; $y <= 10; $y++){
			echo "<td>".$i*$y."</td>";
		}
		echo "</tr>";
	}
	echo "</table>";
?>
</body>
</html>
