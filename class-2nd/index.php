<?php 
    // The construction of OOP.

    class car{
        public $name;
        Public $color;
        public $year;

        function __construct($name, $color, $year) {
            $this->name = $name;
            $this->color = $color;
            $this->year = $year;
        }

        function get_car_info() {
            echo "Car name: ". $this->name . "<br>" .
                "Car color: " . $this->color . "<br>" .
                "Car year: " . $this->year . "<br><br>";
        }
    }

    $car1 = new car("Toyota", "Red", 2020);
    $car2 = new car("Honda", "Blue", 2019);

    $car1->get_car_info();
    $car2->get_car_info();

    class mobile {
        public $brand;
        public $model;
        public $color;
        public $year;

        function __construct($brand, $model, $color, $year) {
            $this->brand = $brand;
            $this->model = $model;
            $this->color = $color;
            $this->year = $year;
        }

        function get_mobile_info() {
            echo "Mobile brand: ". $this->brand . "<br>" .
                "Mobile model: " . $this->model . "<br>" .
                "Mobile color: " . $this->color . "<br>" .
                "Mobile year: " . $this->year . "<br><br>";
        }
    }

    $mobile1 = new mobile("Samsung", "Galaxy S21", "Black", 2021);
    $mobile2 = new mobile("Apple", "iPhone 13", "White", 2021);

    echo "<h2>Mobile Information:</h2>";
    $mobile1->get_mobile_info();
    $mobile2->get_mobile_info();