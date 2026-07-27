<?php 

//printgreeting Function 
function printGreeting($name){
    echo "Hello $name!, Welcome to LCA!!!!" ."<br>";
}

printGreeting("Beckham");


//multiply function

function multiply($x,$y){
 echo $x*$y ."<br>";
}

multiply(20,2);

//array function

function arrayLooper($array) {
    foreach ($array as $item) {
        echo $item . "<br>";
    }
}
$fruits = ["Apple", "Banana", "Mango", "Orange"];

arrayLooper($fruits);


// Discount funtion 


// Function to calculate discount percentage and display final amount
function calculateDiscount($amount) {
    if ($amount > 1000) {
        $discountRate = 0.10; 
    } elseif ($amount >= 500) {
        $discountRate = 0.05; 
    } elseif ($amount >= 250) {
        $discountRate = 0.02; 
    } else {
        $discountRate = 0.00; 
    }

    $discountAmount = $amount * $discountRate;
    $finalAmount = $amount - $discountAmount;

    
    echo "Original Amount: R" . number_format($amount, 2) . "<br>";
    echo "Discount Applied: " . ($discountRate * 100) . "%<br>";
    echo "Final Amount: R" . number_format($finalAmount, 2) . "<br><br>";

    return $finalAmount;
}

calculateDiscount(1200); 
calculateDiscount(750);  

?>