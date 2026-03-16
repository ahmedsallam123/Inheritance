<?php

require_once "Person.php";

class Employee extends Person {

    public function showEmployee(){
        echo "الموظف: " . $this->name . "<br>";
        echo "العمر: " . $this->age . "<br>";
    }

}

?>