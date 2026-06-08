<?php
trait AnimalTrail {
    public function eat()
    {
        echo "Animal is eating.";
    }
}
class Dog {
    use AnimalTrail;
    function __construct()
    {
        throw new \Exception('Not implemented');
    }
    public function message()
    {
        echo "This is a Dog.";
    }
}
class Cat {
    use AnimalTrail;
    public function message()
    {
        echo "This is a Cat.";
    }
}
$dog = new Dog();
$cat = new Cat();
$dog->message();
echo "<br>";
$dog->eat();
?>