<?php
//Budget Calculator 

  $budget = 10000;
  $groceries = 1500;
  $transport = 500;
  $entertainment = 700;
  $balance = $budget - ($groceries + $transport + $entertainment);

  echo "Your remaning Balance is: R$balance" . "<br>";

  // Age catergory Selector 
  $age = 68;
  
  if ($age < 12 ) 
    $ageCatergory = "Child";
  else if ($age >= 13 && $age <= 17)
    $ageCatergory = "Teen";
  else if ($age >= 18 && $age <= 64)
    $ageCatergory = "Adult";
  else 
    $ageCatergory = "Senior";

    echo "Your age catergory is: $ageCatergory" ."<br>" ;

    echo "<br>";

    //Simple Interest Calculator 

    $princAmount = 10000;
    $intRate = 5;
    $period = 3;

    $interest = ($princAmount * $intRate * $period) /100;
    
    $finAmount = $princAmount + $interest;

    echo "Your interest accrued is: R$interest" ."<br>". "Your Total amount: R$finAmount" . "<br>";

    
    // Voter Eligibility Check 
    $voterAge = 35;
    $registered = true;

    if (($voterAge >= 18 && $voterAge <= 35) && $registered === true)
      echo "This user is eligible to Vote";
    else
      echo "This user is not eligible to Vote" ;
   
?>