<?php

// Constants in PHP
class Goodbye {
  const BYE_MESSAGE = "Goodbye, see you next time!";
    public function byebye() {
        echo self::BYE_MESSAGE; // Accessing constant within the class
    }
}

$goodbye = new Goodbye();
$goodbye->byebye();
?>