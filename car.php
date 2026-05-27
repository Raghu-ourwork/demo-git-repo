<?php 
  class Car{

    public $color;
    public $model;

    public function __construct($color,$model){
        $this->color=$color;
        $this->model=$model;
    }
    public function message(){
        return "The car colour is ".$this->color." and model is".$this->model;
    }
  }
  $myCar=new Car("Indigo","Tata");
  echo var_dump($myCar);

  define("Name","Vijendra Poojary");
  echo Name;
  echo strlen(Name);
  echo str_replace("Vij","Raj",Name);
  function finName($name){
    $res=match($name){
        "Vijendra"=>"Your name is Vijendra",
        "Raj"=>"Your name is Raj",
        default=>"Idk your name"
    };
    echo $res;
  }
  finName("Vijendra");
  
?>