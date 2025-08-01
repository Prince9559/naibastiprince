 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prince Bhadohi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f3f3f3;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .for {
            background-color: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.67);
            width: 280px;
        }

        .label {
            display: block;
            margin-bottom: 15px;
            font-size: 16px;
        }

        .inpu{
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #ccc;
            border-radius: 8px;
            margin-top: 5px;
            font-size:17px;
        }

        .radio 
        {
            margin-right: 10px;
        }

        h2 {
            margin-top: 20px;
            color: #333;
        }

        .submit {
            background-color: #007bff;
            color: white;
            padding: 10px 16px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 16px;
        }

        .submit:hover 
        {
            background-color: #0056b3;
        }
    </style>
</head>
<body>

<?php
$result = "";
$n1 = "";
$n2 = "";
$select = "";

if (isset($_GET['submit'])) 
{
    $n1 = $_GET['num1'];
    $n2 = $_GET['num2'];

    if (isset($_GET['option'])) 
    {

        $select = $_GET['option'];

        if ($select == "add") 
        {
            $result = $n1 + $n2;
        } 
        elseif ($select == "sub") 
        {
            $result = $n1 - $n2;
        } 
        elseif ($select == "mul") 
        {
            $result = $n1 * $n2;
        } 
        elseif ($select == "div") 
        {
        if ($n2 != 0) 
        {
            $result = $n1 / $n2;
        } 
        else 
        {
            $result = "Cannot divide by zero";
        }
        }
    } 
    else 
    {
        $result = "Please select an operation";
    }
}
?>

<form class="for" method="get">
    <label class="label">
        <b>Value</b> I
        <input class="inpu" value="<?php echo $n1; ?>" type="number" name="num1" required />
    </label>

    <label class="label">
        <b>Value II</b>
        <input class="inpu" value="<?php echo $n2; ?>" type="number" name="num2" required />
    </label>

    <label class="label">
        <input class="radio" type="radio" name="option" value="add" <?php if($select == 'add')?> />
        <b>Add</b>
    </label>
    
    <label class="label">
        <input class="radio" type="radio" name="option" value="sub" <?php if($select == 'sub')?> />
        <b>Sub</b>
    </label>

    <label class="label">
        <input class="radio" type="radio" name="option" value="mul" <?php if($select == 'mul')?> />
        <b>Multiply</b>
    </label>

    <label class="label">
        <input class="radio" type="radio" name="option" value="div" <?php if($select == 'div')?> />
        <b>Divide</b>
    </label>

    <h2>Answer : <?php echo $result; ?></h2>

    <input class="submit" type="submit" name="submit" value="Calculate" />

</form>

</body>
</html>
