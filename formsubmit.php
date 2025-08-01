<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Document</title>
</head>
<body>

<?php 

echo ($_GET['check']);

$ispostback=isset($_GET['check']);

if($ispostback)
{

    echo "postback";
}
else
{
echo "firsttime";
}

?>

<h1>Hello</h1>

<form method="get">

<input type="hidden" value="z" name="check"/>

<input type="submit" value="Add"/>

</form>
    
</body>
</html>