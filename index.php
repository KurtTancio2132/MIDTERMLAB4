<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Midterm Lab 4</title>
    <style>
        /* Simple, direct CSS to turn text bold blue per the professor's browser screens */
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            font-weight: bold;
            color: #0000ff; /* Exact blue color from video output */
        }
        h2 {
            color: #1e3a8a; /* Deep blue heading color from lecture slides */
            font-size: 1.5rem;
            margin-top: 20px;
            margin-bottom: 5px;
            font-weight: normal; /* Keeps headings looking like standard h2 tags */
        }
    </style>
</head>
<body>

    <?php include('functions.php'); ?>

    <h2>Creating Simple Function</h2>
    <?php
        simpleHello(); 
        withParam("Kurt");
        withParam("Aliyah");
        withParam("Sophia");
        withParam(); 
    ?>

    <h2>Function Returning Value</h2>
    <?php
        computeSum(5, 6);
        echo "<br />";
        
        $br = "<br />"; // Declaring line break variable exactly like video 3
        echo "The sum of my groceries is " . (789 + 586) . $br;
        echo "The sum of the student's enrolled in this class is " . (99 + 88) . $br;
    ?>

    <h2>Function Return Reference</h2>
    <?php
        $myNum = 10;
        
        addFive($myNum);
        echo "Value without Reference: " . $myNum . "<br />";
        
        addTen($myNum);
        echo "Value with Reference (&): " . $myNum . "<br />";
    ?>

    <h2>Function with Multiple Returns</h2>
    <?php
        $results = addAndSubtract(89, 24); 
        echo "Value of Addition: " . $results[0] . $br;
        echo "Value of Subtraction: " . $results[1] . $br;
    ?>

    <h2>Use of List in Multiple Returns</h2>
    <?php
        list($addResult, $subResult) = addAndSubtract(589, 124);
        echo "Value of Addition: " . $addResult . $br;
        echo "Value of Subtraction: " . $subResult . $br;
    ?>

</body>
</html>