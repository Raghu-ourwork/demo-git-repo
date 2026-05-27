<DOCTYPE! html>
<html>
    <head><title>PHP exercise</title></head>
    <body>
        <?php
        $num1=23;
        $num2=12;
        echo var_dump(5);
       echo "Number is $num2";

    //    function adder(){
    //     echo "Result is $num2";
    //    }
    //    adder();

       function incrementer(){
        static $x=3;
        echo $x;
        $x++;
       }

       incrementer();
       incrementer();
       function add(){
        global $num1,$num2;
        echo $num1+$num2;
       }
       add();
       $num3=24;
       function substracter(){
        $GLOBALS['num3']=$GLOBALS['num1']+$GLOBALS['num2']-$GLOBALS['num3'];
       }
       substracter();
       echo $num3;
        ?>
    </body>
</html>    