<?php


function getScoreLetterGrade($score){

    $letterGrade = "";
     
    if($score >= 90)
    {
      $letterGrade = "A+";

    }
    else if($score>=80 && $score<=89)
    {
      $letterGrade = "A";
   }
    else if($score>=75 && $score<=79)
    {
      $letterGrade = "A-";
   }
    else if($score>=70 && $score<=74)
    {
      $letterGrade = "B+";
   }
    else if($score>=65 && $score<=69)
    {
      $letterGrade = "B";
   }
    else if($score>=60 && $score<=64)
    {
      $letterGrade = "B-";
   }
    else if($score>=55 && $score<=59)
    {
      $letterGrade = "C+";
   }
    else if($score>=50 && $score<=54)
    {
      $letterGrade = "C";
   }
    else if($score>=40 && $score<=49)
    {
      $letterGrade = "D";
   }
    else if( $score<40)
    {
      $letterGrade = "F";
   }

     return $letterGrade;
}

// -------------------------- Score Grade Point -------------------------

function getScoreGradePoint($score){

    $gradePoint = "";

     if($score >= 90)
     {
        $gradePoint = 4.00;
     }
     else if($score>=80 && $score<=89)
     {
      $gradePoint = 4.00;
     }
     else if($score>=75 && $score<=79)
     {
      $gradePoint = 3.67;
     }
     else if($score>=70 && $score<=74)
     {
      $gradePoint = 3.33;
     }
     else if($score>=65 && $score<=69)
     {
      $gradePoint = 3.00;
     }
     else if($score>=60 && $score<=64)
     {
      $gradePoint = 2.67;
     }
     else if($score>=55 && $score<=59)
     {
      $gradePoint = 2.33;
     }
     else if($score>=50 && $score<=54)
     {
      $gradePoint = 2.00;
     }
     else if($score>=40 && $score<=49)
     {
      $gradePoint = 1.00;
     }
     else if( $score<40)
     {
      $gradePoint = 0.00;
     }

     return $gradePoint;
}


function getClassOfDiploma($gpa){

    $classOfDiploma = "";

     if($gpa >= 4.00)
     {
        $classOfDiploma = "Distinction";
     }
     else if($gpa >= 3.00){
        $classOfDiploma = "Upper Credit";
     }
     else if($gpa >= 2.50){
       $classOfDiploma = "Lower Credit";
     }
     else if($gpa >= 2.00){
         $classOfDiploma = "Pass";
     }
     else if($gpa < 2.00){
        $classOfDiploma = "Fail";
     }

     return $classOfDiploma;
}


?>