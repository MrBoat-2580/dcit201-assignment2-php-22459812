<?php
declare(strict_types=1);

// Clement Boateng, 22459812, Question 1

require_once __DIR__ . "/StudentRecord.php";

$student=new StudentRecord("11379812","Clement");
var_dump($student-> addScore("DCIT 201",88));

var_dump($student -> addScore("DCIT 201", 209));

$student->addScore("DCIT 203",95);

echo$student->getAverage(), PHP_EOL;

echo $student->getGrade("DCIT 203"), PHP_EOL;