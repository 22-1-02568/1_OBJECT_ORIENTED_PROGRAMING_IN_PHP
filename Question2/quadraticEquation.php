<?php
class QuadraticEquation {
    private $a;
    private $b;
    private $c;
    
    public function __construct($a, $b, $c) {
        $this->a = $a;
        $this->b = $b;
        $this->c = $c;
    }
    
    // Getter methods
    public function getA() {
        return $this->a;
    }
    
    public function getB() {
        return $this->b;
    }
    
    public function getC() {
        return $this->c;
    }
    
    public function getDiscriminant() {
        return ($this->b * $this->b) - (4 * $this->a * $this->c);
    }
    
    public function getRoot1() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return "No real root";
        }
        return (-$this->b + sqrt($discriminant)) / (2 * $this->a);
    }
    
    public function getRoot2() {
        $discriminant = $this->getDiscriminant();
        if ($discriminant < 0) {
            return "No real root";
        }
        return (-$this->b - sqrt($discriminant)) / (2 * $this->a);
    }
}

// Test the class
echo "<h2>QuadraticEquation Class Demonstration</h2>";

// Test case 1: ax² + bx + c = 0 where a=1, b=-3, c=2
$equation1 = new QuadraticEquation(1, -3, 2);

echo "Equation: " . $equation1->getA() . "x² + (" . $equation1->getB() . ")x + " . $equation1->getC() . " = 0<br>";
echo "a = " . $equation1->getA() . ", b = " . $equation1->getB() . ", c = " . $equation1->getC() . "<br>";
echo "Discriminant: " . $equation1->getDiscriminant() . "<br>";
echo "Root 1: " . $equation1->getRoot1() . "<br>";
echo "Root 2: " . $equation1->getRoot2() . "<br><br>";

// Test case 2: ax² + bx + c = 0 where a=1, b=2, c=5 (no real roots)
$equation2 = new QuadraticEquation(1, 2, 5);

echo "Equation: " . $equation2->getA() . "x² + (" . $equation2->getB() . ")x + " . $equation2->getC() . " = 0<br>";
echo "a = " . $equation2->getA() . ", b = " . $equation2->getB() . ", c = " . $equation2->getC() . "<br>";
echo "Discriminant: " . $equation2->getDiscriminant() . "<br>";
echo "Root 1: " . $equation2->getRoot1() . "<br>";
echo "Root 2: " . $equation2->getRoot2() . "<br>";
?>
