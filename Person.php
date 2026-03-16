<?php

class Person {

    public $name;
    protected $age;

    public function __construct($name,$age){
        $this->name = $name;
        $this->age = $age;
    }

    public function showName(){
        echo "الاسم: " . $this->name . "<br>";
    }

}

?>