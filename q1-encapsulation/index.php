<?php
// Senanu Yao Folikumah
// 22490587
// Question 1: Encapsulation

declare(strict_types=1);
require_once "StudentRecord.php";

$sena = new StudentRecord("22490587", "Senanu");

echo "Score added: " . var_export($sena->addScore("DCIT 201", 96), true) . "\n";
echo "Score added: " . var_export($sena->addScore("DCIT 207", 87), true) . "\n\n";

echo "Score added (above 100): " . var_export($sena->addScore("CBAS 210", 120), true) . "\n";
echo "Score added (duplicate course): " . var_export($sena->addScore("DCIT 207", 92), true) . "\n";
echo "Score added (badly formatted course): " . var_export($sena->addScore("dcit203", 90), true) . "\n\n";

echo "Average: " . $sena->getAverage() . "\n";
echo "Grade: " . $sena->getGrade("DCIT 201") . "\n";
echo "Grade: " . $sena->getGrade("DCIT 207") . "\n";
echo "Grade: " . $sena->getGrade("DCIT 203") . "\n\n";

try {
    $silas = new StudentRecord("22443666", "");
} catch (InvalidArgumentException $e) {
    echo "Name error: " . $e->getMessage() . "\n";
}

try {
    $sena->scores;
} catch (Error $e) {
    echo "Access scores from outside: " . $e->getMessage() . "\n";
}

try {
    $sena->studentId = "22457123";
} catch (Error $e) {
    echo "Change studentId: " . $e->getMessage() . "\n";
}