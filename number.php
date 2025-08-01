<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<?php

$result="";
$n1="";
$n2="";

if(isset($_POST['submit']))
{

$n1=$_POST['num1'];
$n2=$_POST['num2'];

$result=$n1+$n2;

}

?>

<form method="post">

<input value="<?php echo $n1?>" type="number"name="num1"required/><br>

<input value="<?php echo $n2 ?>" type="number"name="num2"required/><br>

<h2>Sum : <?php echo $result?></h2>

<input type="submit"name="submit"value="Add"/>

</form>
</body>
</html>