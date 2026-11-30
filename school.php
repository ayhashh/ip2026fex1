<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = $_POST["firstName"] ?? "";
    $lastName = $_POST["lastName"] ?? "";
    $indexNo = $_POST["indexNo"] ?? "";
    $scholarshipType = $_POST["scholarshipType"] ?? "";

    $course1 = $_POST["course1"] ?? "";
    $course2 = $_POST["course2"] ?? "";
    $course3 = $_POST["course3"] ?? "";
    $course4 = $_POST["course4"] ?? "";

    $grade1 = (float)($_POST["grade1"] ?? 0);
    $grade2 = (float)($_POST["grade2"] ?? 0);
    $grade3 = (float)($_POST["grade3"] ?? 0);
    $grade4 = (float)($_POST["grade4"] ?? 0);

    date_default_timezone_set("Europe/Skopje");
    $date = date("Y-m-d H:i:s");
    $averageGrade = ($grade1 + $grade2 + $grade3 + $grade4) / 4;

    echo "<p> submitting $date </p>"; 

    if ($scholarshipType == "typeA" && $averageGrade > 9) {
        echo "Successful Application for Scholarship Type A";
    } elseif ($scholarshipType == "typeA") {
        echo "Unsuccessful Application for Scholarship Type A";
    }
    if ($scholarshipType == "typeB" && $averageGrade > 8) { 
        echo "successful application for scholarship type B";
    } elseif ($scholarshipType == "typeB") {
        echo  "unsuccesfull application for scholarship type b";
    }
    if ($scholarshipType== "typeC" && $averageGrade > 7) {
        echo "Ssuccessful Application for Scholarship Type C";
    }
    elseif ($scholarshipType == "typeC"){
        echo "Unsuccessful Application for Scholarship Type C";
    }
}
?>