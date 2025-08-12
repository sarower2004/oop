<?php

// access Modifier 

class accessModifier {
    public $publicVar = "I am a public variable";
    private $privateVar = "I am a private variable";
    protected $protectedVar = "I am a protected variable";

    // Method to demonstrate access modifiers

    private function getPrivateVar() {
        return $this->privateVar; // Accessing private variable within the class
    }
    public function getPrivateShow() {
        return $this->getPrivateVar(); // Accessing private method within the class
    }
    protected function getProtectedVar() {
        return $this->protectedVar; // Accessing protected variable within the class
    }
    public function getPublicVar() {
        return $this->publicVar; // Accessing public variable within the class
    }

}

class protectedClass extends accessModifier {
    public function showProtectedVar() {
        return $this->getProtectedVar(); // Accessing protected method from the parent class
    }
}


// Creating an instance of the class
$Modifier1 = new accessModifier();

// Accessing public variable
echo $Modifier1->getPublicVar() . "<br>"; // Output: I am a public variable

// Accessing private variable directly will cause an error
echo $Modifier1->getPrivateShow() . "<br>"; // Output: I am a private variable

// Accessing protected variable directly will cause an error
$Modifier2 = new protectedClass();
echo $Modifier2->showProtectedVar() . "<br>"; // Output: I am a protected variable



 