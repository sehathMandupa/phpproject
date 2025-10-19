<html>
<body>

<?php
    class Fruit{

        public $name;
        public $color;

        public function __construct($name, $color){
            $this->name=$name;
            $this->color=$color;
        }
    
        public function intro(){

            echo"A {$this->name} is afruit and the color of the fruit is {$this->color}.";
        }
    }

class Cherry extends Fruit{
   
    public function message(){
       echo "Is cheery a fruit or a berry?";
    }   
}
    $cherry = new Cherry("Cherry", "red");
    $cherry->message();
    $cherry->intro();

?>

</body>
</html>