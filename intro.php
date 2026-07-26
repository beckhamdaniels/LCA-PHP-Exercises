<?php 
  //Printing my name, Surname and favourite programming language
  echo "My Name is Beckham Daniels. <br>". "My favourite programming language is python becuase i like seeing how my code ends up working <br>";

  // Calculating the sum of 2 numbers 
  $num1 = 3;
  $num2 = 4;

  echo " The sum of ". $num1. " and ". $num2. " is = ". $num1+$num2. "<br>";
// Displaying the date 
  echo "Today is ". date("l"). ", ". date("F"). ", ". date("d") . "," . date("Y"). "<br>";

 //Random Number  

 $ranNum = rand(1,100);

 echo "Your lucky number today is: ". $ranNum;
?>