<?php
    //abstract of oop 

    abstract class Animal {
        abstract public function makeSound(); // Abstract method
        abstract public function intro();
    }

    class Dog extends Animal {
        public function makeSound() {
            return "Bark";
        }

        public function intro() {
            return "I am a Dog";
        }
    }

    class Cat extends Animal {
        public function makeSound() {
            return "Meow";
        }

        public function intro() {
            return "I am a Cat";
        }
    }

    $dog = new Dog();
    echo $dog->makeSound() . "<br>"; // Outputs: Bark
    echo $dog->intro() . "<br><br>";     // Outputs: I am a Dog

    $cat = new Cat();
    echo $cat->makeSound() . "<br>"; // Outputs: Meow
    echo $cat->intro() . "<br>";     // Outputs: I am a Cat

    abstract class Fruit{
        abstract public function intr();
        abstract public function taste();
        abstract public function color();
    };

    class Banana extends Fruit{
        public function taste() {
            return "It's taste sweet";
        }

        public function color() {
            return "Yellow";
        }

        public function intr(){
            return "This is Banana";
        }
    };

    class Watermelon extends Fruit{
        public function intr(){
            return "This is Watermelon";
        }
        public function taste() {
            return " Is's taste like sweet juice";
        }

        public function color() {
            return "Green";
        }
    };

    $banana = new Banana();

    echo "<br><br>" . $banana->intr() . "<br>" ; // Outputs: It's taste sweet
    echo $banana->taste() . "<br>";
    echo $banana->color() . "<br><br>";

    $watermelon = new Watermelon();
    echo $watermelon->intr() . "<br>";
    echo $watermelon->taste() . "<br>";
    echo $watermelon->color();
