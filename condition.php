<!DOCTYPE html>
<html>
    <body>
        <?php 
        if(20>15){

            echo "Have a good day!";

        }
        ?><br><br>
        <?php 
        $t = 15;
        if($t <20){
            echo "Have a good day!";
        }?><br><br>
        <?php
        $t = 14;
        if ($t == 14){
            echo "Today is my day!";
        }
        
        ?><br><br>
        <?php
        //nested if else 
        //foreach
        $colors = array ("red","orange","blue","yellow","black");
        foreach ($colors as $x){
            echo "$x <br>";
        }
?>
<?php 
$members = array("Peter"=>"35","John"=>"40","Allay"=>"55","Angela"=>"60","Karen"=>"86");
foreach($members as $x => $y){
    echo "$x : $y <br>";
}

?>

        </body>
        </html>