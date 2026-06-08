
<?php
class Animal
{
    private $name;
    private $color;

    function __construct($name, $color)
    {
        $this->name = $name;
        $this->color = $color;
    }
    function getName()
    {
        return $this->name;
    }
    function getColor()
    {
        return $this->color;
    }
    public function __toString()
    {
        return "Animal: {$this->name}, Color: {$this->color}";
    }
}
class Dog extends Animal {
    public function message()
    {
        echo "This is a Dog.";
    }
}

$dog = new Dog("Buddy", "Brown");
echo $dog; // This will call the __toString() method
echo "<br>";
$dog->message();
?>