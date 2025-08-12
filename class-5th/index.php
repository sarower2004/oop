<?php

    // Inheritanece in PHP

    class car{
        public $name;
        public $color;

        public function __construct($name, $color){
            $this->name = $name;
            $this->color = $color;
        }

        public function intro(){
            return "The car is a " . $this->name . "<br>" . "Color: " . $this->color;
        }

    }
        class buyers extends car{
            public function message(){
                return "Do you want to Buy this?";
            }
        }
       
        $car1 = new buyers ("BMW", "Black");

        echo $car1->intro();
        echo "<br>";
        echo $car1->message();