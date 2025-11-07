<!DOCTYPE html>
<html>
<head>
    <title>PHP Example</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
            padding: 20px;
        }
        h1, h2 {
            color: #333;
        }
        .section {
            background: #fff;
            padding: 15px 20px;
            margin-bottom: 15px;
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
        }
        .one {
            background: #eee;
            padding: 10px;
            border-radius: 5px;
        }
    </style>
</head>
<body>

<h1>PHP Variables & Operations</h1>

<div class="section">
    <h2>Variables</h2>
    <?php
    
        $num1 = 10;              
        $num2 = 5;               
        $name = "Laravel";       
        $price = 99.99;          

        echo "<div class='one'>";
        echo "Integer 1: $num1<br>";
        echo "Integer 2: $num2<br>";
        echo "String: $name<br>";
        echo "Float: $price<br>";
        echo "</div>";
    ?>
</div>

<div class="section">
    <?php
        echo "<div class='one'>";
        echo "Addition: " . ($num1 + $num2) . "<br>";     
        echo "Subtraction: " . ($num1 - $num2) . "<br>";  
        echo "Multiplication: " . ($num1 * $num2) . "<br>"; 
        echo "</div>";
    ?>
</div>


</div>

</body>
</html>
