<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    
<?php

$n1="";
$n2="";
$result="";
$select="";

if(isset($_GET['submit']))
{
    $n1=$_GET['num1'];
    $n2=$_GET['num2'];

    // $result=$n1+$n2;

    // echo "<h1>Sum : $result</h1>";

    if(isset($_GET['option']))
    {
        $select=$_GET['option'];

        if($select=="add")
        {
            $result=$n1+$n2;
        }
        elseif($select=="sub")
        {
            $result=$n1-$n2;
        }
    }
    else
    {
        echo "Please select the radio button";
    }
}

?>

<form method="get">

<input type="number"name="num1"value="<?php echo $n1 ?>" required/><br>

<input type="number"name="num2"value="<?php echo $n2 ?>" required/><br>

Add<input type="radio"name="option"value="add" <?php if($select=='add') ?>/><br>

Sub<input type="radio"name="option"value="sub"<?php if($select=='sub') ?><br>


<h1>Sum : <?php echo $result?></h1>

<input type="submit" value="Add"name="submit"/>

</from>

</body>
</html> 