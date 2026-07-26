<?php 
 //The bio paragraph 
  $fullName = "Beckham Daniels";
  $age = 22;
  $favouriteColor = "Red";
  $hobby = "Dancing";

 echo "My full name is ". $fullName. " and I am ". $age .' ' . "years old.". "My favourite color is ". $favouriteColor. ". ". "My favourite hobby in the world has to be ". $hobby. ".<br>";


  //BMI calculator 

  $height = 1.75; //in metres 
  $weight = 150; // in kg's

  $bmiResult = number_format($weight / ($height * $height),2);

  if ($bmiResult < 18.5)  
    echo $bmiResult. " Underweight <br>";
  else if ($bmiResult > 18.5 & $bmiResult <24.9)
    echo $bmiResult. " Healthy Range <br>";
  else if ($bmiResult > 25 & $bmiResult <29.9)
    echo $bmiResult. " Overweight <br>";
  else 
    echo $bmiResult. " Obesity Range <br>";


  //Float Conversion

  $floatNum = 2.55;
  $intNum = intval($floatNum);

  echo "Float Number : ". $floatNum. "<br>". "Int Number: ". $intNum . "<br>";

  //get type of date 

  $fruits = array("Apple", "Banana", "Grape", "Strawberry");

  echo $fullName. " - "  . gettype($fullName). "<br>";
  echo $age .  " - "  . gettype($age) . "<br>";
  echo $floatNum.  " - "  . gettype($floatNum) . "<br>";
  echo print_r($fruits). " - "  . gettype($fruits) . "<br>";
  
?>