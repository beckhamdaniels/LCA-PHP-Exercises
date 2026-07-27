<?php

// For loop displaying 0-10

for ($num = 0; $num <=10; $num ++){
  echo "i is equal to $num". "<br>";
}

echo "<br>";

//for each loop 

$saCities = ["Pretoria","Cape Town","Bloemfontein","Durban","Gqeberha"];

foreach($saCities as $cities){
  echo $cities . "<br>";
}

echo "<br>";

// While loop displaying 10-0
$y = 10;

while ($y >= 0){
  echo "X is equal to: $y" . "<br>";
  $y--;
}

$x = 6;

// Do while loop

// do {
//   echo $x ."<br>";
//   $x;
// }  while ($x <= 5); // This loop runs infintely and causes the browser to crash 



?>