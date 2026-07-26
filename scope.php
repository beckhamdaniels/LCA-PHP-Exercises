<?php
//Declaring global varaible 
$hobby1 ="Dancing";

function newHobby(){
  $hobby2 = "Baking";
  echo $hobby2;
  echo $hobby1; // Hobby1 doesnt pick up 
}

newHobby();

function newHobby2(){
  $hobby2 = "Baking";
  global $hobby1;
  echo $hobby2 . "<br>";
  echo $hobby1 . "<br>"; // Works once global is declared 
}

newHobby2();

function favSports(){
  $sport1 = "Swimming";
  echo $sport1;
}

favSports();

 echo $sport1; // Sport1 is local and wont pick up outside of the function 

 function Calculate(){
  $cal = 0;
  $cal ++;
  $cal ++;
  echo $cal . "<br>";
 } //Stays the same result everytime 

 Calculate();

 function Calculate2(){
  static $cal = 0;
  $cal ++;
  $cal ++;
  echo $cal. "<br>";
 }

 Calculate2(); // Shows everytime called the results change 
 Calculate2();
 Calculate2();

?>