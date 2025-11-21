<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
</head>
<body>
    <h1 class="display-1">

    <?php

        $greetings = "Hello, PHP is the beast. ";
        echo $greetings;
    ?>
    <?php
    echo $a + $b; // 13
    echo $a - $b; // 7
    echo $a * $b; // 30
    echo $a / $b; // 3.333...
    ?>

    <?php
        $min_age = 18;
        $age = 13
        if ($age >= 18) {
        echo "You are an adult.";
        } else {
        echo "You are a minor.";
        }
    ?>

    <?php
        $i = 1;
        while($i <= 10){
            echo $i . "<br>";
            $i++;
        }
    ?>
    <?php
        for ($j = 1; $j <= 5; $j++) {
        echo "Count: $j <br>";
        }
    ?>

    <?php
        $fruits = ['Apple', 'Banana', ' Mango'];
        echo $fruits[0];
    ?>

    <?php
        $fruits = ['Apple', 'Banana', ' Mango', 'Atis']; //index
        
        $products = ['Fruit' => 'Apple', ' Price' => 30.00, 'Color' => 'Red'];

        print_r($fruits);

        foreach($fruits as $f){
            echo $f . ",";
        }
    ?>
    <?php
        $fruits = ['Apple', 'Banana', ' Mango', 'Atis']; //index
        
        $products = ['Fruit' => 'Apple', ' Price' => 30.00, 'Color' => 'Red'];

        foreach($products as $key => $value){
            echo $key . " = " . $value . "<br>";
        }
        echo $products['Fruit'];
        echo number_format($products['Price'])
    ?>
    //functions
    <?php

        $people = ['Ryecco', 'John Drex', 'Abby', 'Aira', 'Alexis']
        foreach($people as $p)
            echo "hello" . 4p
        echo "HELLO" .$people [0];

    ?>
    <?php

        $people = ['Ryecco', 'John Drex', 'Abby', 'Aira', 'Alexis']
        
        function greetPeople($name){
            echo "Hello, ", $name;
        }

        greetPeople('Abby');
    ?>
    <?php

        $people = ['Ryecco'=> 15
                    , 'John Drex' => 23
                    , 'Abby' => 30
                    , 'Aira' => 35
                    , 'Alexis' => 25];
        
        function isMinor($name, $age){
            $min_age = 18;
            if($age <= $min_age){
                echo $name . " is MINOR,"
            }
            else{
                echo $name . " is an ADULT."
            }
            echo "<br>";
        }

        foreach($people as $name => $age){
            isMinor($name, $age);
        }
    ?>

    </h1>
    <script src= "js/bootstrap.bundle.min.js></script>
</body>
</html>