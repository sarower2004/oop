<?php 
    class calculation{
        public $a, $b, $c; // properties

        function sum(){ // method to calculate sum
            $this->c= $this->a + $this->b; // using $this to refer to the current object
            return $this->c;
        }
        function sub(){
            $this->c = $this->a - $this->b;
            return $this->c;
        }
    }

    $c1 = new calculation(); // creating an object of class calculation
    $c1->a = 20; // assigning value to property a
    $c1->b = 10;

    $c2 = new calculation();
    $c2->a =30;
    $c2->b = 15;

    echo "sum of a and b of c1 is: " . $c1->sum() . "<br>";
    echo "subtraction of a and b of c1 is: " . $c1->sub() . "<br>";

    echo " substraction of a and b of c2 is: " . $c2->sum() . "<br>";

    echo "sum of a and b of c2 is: " . $c2->sub() . "<br>";

    class fruit{
        public $name, $color, $weight; // properties
        function getName(){ // method to get name
            return $this->name;
        }
        function __construct($name, $color, $weight){ // constructor to initialize properties
            $this->name = $name;
            $this->color = $color;
            $this->weight = $weight;
        }
      
        function display(){ // method to display fruit details
            echo "Name: " . $this->name . ", Color: " . $this->color . ", Weight: " . $this->weight . "<br>";
        }
    }

    $fruit1 = new fruit("Apple", "Red", "150g"); // creating an object of class fruit
    $fruit1->display(); // displaying fruit details

    class person{
        public $name="Sarower jahan", $phone="01700000000", $email="sarower@example.com"; // properties

        function show(){
            return "Name: " . $this->name . "<br>Phone: " . $this->phone . "<br>Email: " . $this->email;
        }
    }

    $p1 = new person(); // creating an object of class person
    echo "<br><br>" . $p1->show(); // displaying details of the first object
    echo "<br>";

    $p2 = new person(); // creating another object of class person
    $p2->name = "John Doe"; // modifying properties of the second object
    $p2->phone = "01234567890";
    $p2->email = "john@example.com";

    echo "<br><br>" . $p2->show(); // displaying details of the second object
    echo "<br>";

?>