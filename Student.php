<?php

require_once "Person.php";

class Student extends Person {

    public function showStudent(){
        echo "الطالب: " . $this->name . "<br>";
        echo "العمر: " . $this->age . "<br>";
    }

}

?>