<?php

// This is a simple PHP class example demonstrating the use of a constructor and destructor.
// The class 'person' has properties for name, phone, and email, and it outputs

class person{
    public $name;
    public $phone;
    public $email;

    function __construct($name, $phone, $email) {
        $this->name = $name;
        $this->phone = $phone;
        $this->email = $email;
    }
    


  function __destruct(){
        echo "<br> Name: " . $this->name . "<br>" . "Phone: " . $this->phone . "<br>" . "Email: " . $this->email . "<br>";
    }
}


$person2 = new person("John Doe", "0123456789", "john@example.com");

$person1 = new person("Sarower jahan", "01712345678", "sarower@example.com");

$person3 = new person("Jane Smith", "01987654321", "jane@example.com");


?>