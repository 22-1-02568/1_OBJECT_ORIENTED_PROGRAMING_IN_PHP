<!DOCTYPE html>
<html>
<head>
    <title>StudentEnrollment Class Demonstration</title>
</head>
<body>
    <h2>StudentEnrollment Class Demonstration</h2>
    <pre>
<?php
class Student {
    private $name;
    private $courses = [];
    private $courseFee = 1450;

    public function __construct($name) {
        $this->name = $name;
    }

    public function addCourse($courseName) {
        $this->courses[] = $courseName;
    }

    public function deleteCourse($courseName) {
        $index = array_search($courseName, $this->courses);
        if ($index !== false) {
            unset($this->courses[$index]);
            $this->courses = array_values($this->courses);
        }
    }

    public function getTotalFee() {
        return count($this->courses) * $this->courseFee;
    }

    public function displayInfo() {
        echo "Student Name: " . $this->name . "\n";
        echo "Enrolled Courses: " . (empty($this->courses) ? "None" : implode(", ", $this->courses)) . "\n";
        echo "Number of Courses: " . count($this->courses) . "\n";
        echo "Total Enrollment Fee: " . $this->getTotalFee() . " PHP\n\n";
    }
}

// Demonstration
$student = new Student("Maria Santos");

// Enrollment
echo "Enrollment:\n";
$student->addCourse("CS Thesis Writing");
$student->addCourse("Software Engineer 2");
$student->addCourse("Professional Elective");
$student->displayInfo();

// After removing
echo "After Removing a Course:\n";
$student->deleteCourse("Professional Elective");
$student->displayInfo();
?>
    </pre>
</body>
</html>
