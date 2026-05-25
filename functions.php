<?php

function simpleHello() {
    // statements
    echo "Hello World!<br />";
}

function withParam($name = "User") {
    echo "Welcome " . $name . "<br />";
}


function computeSum($num1, $num2) {
    $sum = $num1 + $num2;
    echo "The sum of the numbers is " . $sum;
}


function addFive($num) {
    $num += 5;
    // $num = $num + 5;
}

function addTen(&$num) { 
    $num += 10;
    // $num = $num + 10;
}

// 
function addAndSubtract($num1, $num2) {
    $add = $num1 + $num2;
    $sub = $num1 - $num2;
    return array($add, $sub);
}
?>