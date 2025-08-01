<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Varanasi Software Junction</title>
</head>
<body>
<?php

$hostname = "localhost";
$username = "naibasti";
$password = "forPr@ct1ce";
$database = "mydb";

$conn = new mysqli($hostname, $username, $password, $database);

// Check connection

if ($conn->connect_error) 
{
    echo $conn->connect_error;
    die("Connection failed: " . $conn->connect_error);
}

$user_name=$_GET["user_name"];
$name = $_GET["name"];
$password = $_GET["password"];

echo "User Name: $user_name <br>";
echo "Name: $name <br>";
echo "Password: $password <br><br>";

// echo "insert successfully";

$stmt = $conn->prepare("INSERT INTO  sign(user_name,name,password) VALUES (?,?,?)");
$stmt->bind_param("sss",$user_name, $name,$password);

try
{
$stmt->execute();
echo "insert successfully";
}
catch(Exception $e)
{
    echo "fail";
}

?>

<h2>Sign Up Form</h2>

    <form method="get">

       Check: <input type="hedden"name="check"/><br><br>

        User Name: <input type="text" name="user_name"id="user_name"/><br><br>

        Name: <input type="text" name="name"id="name"/><br><br>

        Password: <input type="password" name="password"id="password"/><br><br>

        <input type="submit" value="Submit"/>

    </form>
 
</body>
</html>