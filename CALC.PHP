<html>
<head>
</head>
<body bgcolor="#aab7ab">
<h2> Результат:</h2>
<h1>
<?php
$num1 = $_GET["num1"];
$num2 = $_GET["num2"];
if( !is_numeric($num1) || !is_numeric($num2) )
{
	echo "Необходимо ввести два числа!";
	return;
}
if(!isset($_GET["operation"]))
{
	echo "Что вообще Вы хотели сделать с числами?";
	return;
}
$operation = $_GET["operation"];

	switch($operation)
	{
		case "plus": echo ($num1+$num2); break;
		case "minus": echo ($num1-$num2); break;
		case "multiply": echo ($num1*$num2); break;
		case "divide": if($num2==0) {
									echo "А Вы знали, что на ноль делить нельзя?";
									break;
								}else{
								 echo ($num1/$num2); break;
								 }
	}
?>
</h1>
</body>
</html>
