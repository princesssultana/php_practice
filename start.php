<?php 
echo "<h1>
Start the php journey here..<h1>"
?>

<br>

<?php
$txt = "PHP";
echo "I love $txt!"
?>
<br><br>
<?php
echo phpversion();


?>
<br><br>

<html>
    <body>
        <h1>MyFirst PHP </h1>

        <?php
        echo "Helllo World!";
        ?>
        <br><br>
        <?php
        echo "<h1>Welcome To Mysite!<h1>";//Outputs message of Welcome
        echo"<hr>";
        echo"<p>This is Mysite<p>";
        ?>
         <br>
         <?php
          $characterName= "Sultana";
          $characterAge= "3";
        echo "There was a women named $characterName<br>";//variable practise
        echo "She loved herself so much!<br>";
        echo "She has $characterAge siblings.<br>";//eikhanev ami character siblings variable niyechilam kintu syntex error dekhacchilo;
        echo "She is a very kind person.<br>";
        $characterName="Afiya";
         echo "Her Sister's name is $characterName.<br>";
          echo "She is also very kind person.<br>";
          $characterName="Ariful Islam";
           echo "Her Brother's name is $characterName.<br>";
        ?>
        <br>
        <?php
           $phrase= "To be or not to be.<br>";//Data types
           $age = "She is 20 years old.<br>";
           $gpa ="G.P.A is 4.95.<br>";
           $isMale = false;
           echo $phrase;
           echo $age;
           echo $gpa;
           echo $isMale;

        ?>
       <br>
        <?php
        $phrase = "Insight Academy<br>";
          echo $phrase;
          echo strlen ($phrase)."<br>";//eikhane <br> tag ta kaj kortesena!!
          $phrase = "Insight Academy<br>";
          echo strtolower ($phrase);
          
          $phrase = "Insight Academy";
          echo strtoupper ($phrase);
          echo strtoupper ("<br>Student<br>");
          echo strtolower ("Student<br>");
          echo $phrase[0]. " ";
          echo $phrase[1]. " ";
          echo $phrase[2]. " ";
          echo $phrase[3]. " ";
          echo $phrase[4]. " ";
          echo $phrase[5]. " ";
          echo $phrase[6]. " ";
          echo $phrase[7]. " ";
          echo $phrase[8]. " ";
          echo $phrase[9]. " ";
          echo $phrase[10]. " ";
          echo $phrase[11]. " ";
          echo $phrase[12]. " ";
          echo $phrase[13]. " ";
          echo $phrase[14]. "<br>";
          echo "cat"[0]. "<br>";
          $phrase = "Cat Academy";
          $phrase[0]="B";
          echo $phrase. "<br>";
           $phrase = "Cat Academy";
           echo str_replace("Cat","Panda",$phrase)."<br>";
           echo substr($phrase, 4)."<br>" ;
           echo substr($phrase, 4,3) ;

        
          ?> 
          <br>
          <?php //Working With Numbers
          echo 20 . "<br>";

          echo 20.24 ."<br>";
          echo 20.987564 ."<br>";
          echo 5 + 5 ."<br>";
          echo 5 - 5 ."<br>";
          echo 5 / 5 ."<br>";
          echo 5 * 5 ."<br>";
          echo 5.75 + 5 ."<br>";
          echo 10 % 5 ."<br>";
          echo 10 % 3 ."<br>";
          echo 4 + 5 * 10 ."<br>";
          echo (4 + 5) * 10 ."<br>";
          $num = 10;
          $num++;
          echo $num."<br>";
          $num = 10;
          $num--;
          echo $num."<br>";
          $num = 10;
          $num = $num+25;
          echo $num."<br>";
          $num = 10;
          $num +=25;
          echo $num."<br>";
          $num =25;
          $num = $num-5;
          echo $num."<br>";
          $num =40;
          $num-=20;
          echo $num."<br>";
          $num =50;
          $num /=5;
          echo $num ."<br>";
         echo abs(-100)."<br>";
         echo pow(2,4)."<br>";
         echo sqrt(144)."<br>";
         echo min(2,4)."<br>";
         echo round(4.7)."<br>";
        echo ceil(3.7)."<br>";
        echo floor(3.7)."<br>";
         ?>
         <br> 
          <?php ?>
          <form action="start.php" method="get">
    Name: <input type="text" name="name"><br>
    Age: <input type="number" name="age">
    <input type="submit">
</form>
<?php
if (isset($_GET["name"])) {
    echo "<br>Your Name is " . htmlspecialchars($_GET["name"]);
}

if (isset($_GET["age"])) {
    echo "<br>Your age is " . htmlspecialchars($_GET["age"]);
}
?><br>

<form action ="start.php" method="get">
  <input type ="number" name="num1">
  <br>
  <input type="number" name="num2">
  <input type="submit">
</form>

Answer:

<?php ////Building a Basic Calculator
if (isset($_GET["num1"]) && isset($_GET["num2"])){
echo htmlspecialchars($_GET["num1"] + $_GET["num2"]);}
?><br>
<br>
<form action ="start.php" method="get">
Color: <input type ="text" name="color"><br>
Plural Noun: <input type ="text" name="pluralNoun"><br>
Black: <input type ="text" name="black"><br>
<input type ="submit">
</form>

<?php   //Building a Mad Libs Game
if(isset($_GET["color"]) && isset($_GET["pluralNoun"]) && isset($_GET["black"]))
  {
$color= htmlspecialchars($_GET["color"]);
$pluralNoun= htmlspecialchars($_GET["pluralNoun"]);
$black= htmlspecialchars($_GET["black"]);


 echo "Roses are $color<br>";
    echo "$pluralNoun are blue<br>";
    echo "I love $black<br>";
}
?>
Url Parameters
<form action="start.php" method="get">
  Name: <input type="text" name="name"><br>
  <input type="submit">
</form>
<br>
<?php
if (isset($_GET["name"])) {
    echo "<br>Your Name is " . htmlspecialchars($_GET["name"]);
}

if (isset($_GET["age"])) {
    echo "<br>Your age is " . htmlspecialchars($_GET["age"]);
}
?>
POST vs GET 

<form action ="start.php" method ="post">
  Password: <input type ="password" name="password"><br>
  <input type ="submit">
</form>
<br><br>

<?php 
if(isset($_POST["password"])){
echo htmlspecialchars($_POST["password"]);
}
?>
<br><br>
<?php //Array
$friends = array("Kavin","Karen","Oscar","Jim");
$friends[4]= "Angela";
echo $friends[4] ."<br>";
echo count($friends). "<br>";
print_r($friends) . "<br><br>";
foreach($friends as $friend){
  echo $friend . "<br>";
}
?><br><br>
Using Chechkbox
<form action = "start.php" method="post">
  Apples: <input type ="checkbox" name="fruits[]" value ="apples"><br>
  Oranges: <input type ="checkbox" name ="fruits[]" value ="oranges"><br>
  Lichi: <input type ="checkbox" name="fruits[]" value="lichi"><br>
  <input type="submit">
</form>

<?php
if (isset($_POST["fruits"])){
  $fruits =$_POST["fruits"];
  echo "You selected:<br>";
  foreach($fruits as $fruit){
echo $fruit."<br>";}}
else {
  echo "You didn't select any fruit.";
}
?><br>

<?php //Associative Array
$grades = array("Jim"=>"A+","Pam"=>"B-","Oscar"=>"C+");
echo $grades["Jim"]."<br><br>";
foreach($grades as $grade)
  {
echo $grade."<br>";}
?><br><br>
<form action="start.php" method="post">
<input type="text" name="student">
<input type ="submit">
  </form>
  <?php
  $grades = array("Jim"=>"A+","Pam"=>"B-","Oscar"=>"C+");
 if (isset($_POST["student"])) {
    $student = $_POST["student"];
       if (array_key_exists($student, $grades)) {
        echo $grades[$student];
    } else {
        echo "Student not found.";
    }
}
  ?><br>
<?php //function
function sayHi($name,$age){
  echo "Hello $name,you are $age <br>";
}
sayHi("Sultana",20);
sayHi("Tom",10);
sayHi("Jerry",5);
sayHi("Angela",15);
?>
<br>
<?php //Return Statements
function cube ($num){
return $num * $num * $num;

}

$cubeResult =cube(4);
echo $cubeResult;

?>
<br>
<?php
function cubewith($num){
  echo "Hello ";
return $num * $num * $num;
  echo "Hello ";//php cannot execute anything after return
}
echo cubewith(4);
?>
<br>
<?php //If statements

$isFemale = true;
$isTall = true;
if($isFemale && $isTall){
  echo "You are  a tall female";
} elseif ($isFemale && !$isTall){
  echo "You are short female";
}
elseif(!$isFemale && $isTall)
{
  echo "You are not female but are tall";
} 
else {
  echo "You are not female and not tall";
}
?>
<br><br>
<?php
echo max(3,5);
?>
<br><br>

<?php
function getMax($num1, $num2, $num3){
  if($num1 >= $num2 && $num1 >= $num3){
    return $num1;
} elseif($num2 >= $num1 && $num2 >= $num3){
  return $num2;
} else {
  return $num3;
}}
echo getMax(3000,400,500);
?>
<br><br>
Building a Better Calculator
<form action="start.php" method ="post">
  First Num:<input type="number" step = "0.01" name="num1"><br>
  OP: <input type ="text" name="op"><br>
  Second Num:<input type="number" step = "0.01" name="num2"><br>

<input type="submit">
</form>
<?php
$num1 = $_POST["num1"];
$num2 = $_POST["num2"];
$op = $_POST["op"];

if($op == "+"){
  echo $num1 + $num2;
} elseif($op == "-"){
  echo $num1 - $num2;
}elseif($op == "/"){
  echo $num1 / $num2;
}elseif($op == "*"){
  echo $num1 * $num2;
} else {
  echo "Invalid Operator";
}

?>
<?php
echo "<br>";

echo "PHP ArithmaticOperator";

$x=20;
$y=10;
echo "</br>";
echo $x + $y;
?>
<?php 

$x=20;
$y=10;
echo "</br>";
echo $x - $y;


?>

<?php 

$x=20;
$y=10;
echo "</br>";
echo $x * $y;


?>
<?php
$x = 50;  
$y =5;
echo "</br>";
echo $x / $y;
?> 
<?php 
$x=20;
$y=3;
echo "</br>";
echo $x % $y;
?>
<?php
$x=10;
$x=5;
echo $x ** $y;
?>
<?php
$x=20;
$x +=200;
echo "</br>";
echo $x;
?><br>
<?php
$x =200;
$y =200;
var_dump($x == $y);
?><br>


<?php
$x = 300;
$y = 300;

var_dump($x === $y);
?><br>

<?php
$x = 300;
$y = "300";

var_dump($x != $y);
?><br>
<br>
<?php 
$t = 5;

if ($t < 40){
  echo "Have a good day!";
}
?><br>
<?php 
$x = 200;
$y = 300;
var_dump($x <> $y);
?>
<form action ="start.php" method ="post">
  What was your grade? </br>
  <input type ="text" name ="grade">
  <input type ="submit">
</form>

<?php 
  $grade = $_POST["grade"]??'';
  echo "</br>";
switch ($grade){
case "A";
echo "You did amazing!";
break;
case "B";
echo "You did pretty good";
break;
case "C";
echo "You did poorly";
break;
case "D";
echo "You did very bad";
break;
case "F";
echo "YOU FAIL!";
break;
default:
echo "Invalid Grades";
}
?><br><br>
<?php
$index = 1;
while($index <= 10){
echo "$index <br>";
$index++;
}
?><br>
<?php 
$index =6;
do{
  echo "$index <br>";
  $index++;
}
while($index<=5);
?><br>
<?php
for($i = 1; $i <= 5; $i++){
  echo "$i <br>";
}
?><br>
<?php

$luckyNumbers = array(4,5,6,789,7435,757,6767);
for($i = 0; $i < count($luckyNumbers); $i++){
  echo "$luckyNumbers[$i] <br>";
}
?><br>
<?php
/*trfy
ytfygf
gvytf*/
//comment
echo "Comments are fun!";
?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title></title>
</head>
<body>
  <?php include "header.html"?>
  <p>Hello World</p>
   <?php include "footer.html"?>
  </body>
  </html>
  <!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <title></title>
</head>
<body>
  <?php
  $title = "My First Post";
  $author =  "Sultana";
  $wordCount = 450;
  include "article-header.php"?>

  

  <?php
 
  include "useful-tools.php";
  sayHello("Sultana");
  echo $feetInMile;
  ?><br><br>
  <?php //class 
  class Book {
    var $title;
    var $author;
    var $pages;

  }

$book1 = new Book;
$book1->title = "Harry Potter";
$book1->author = "JK";
$book1->pages = 300;

echo $book1->author;
?><br><br>
<?php //Constructor
 class Bookk {
    var $title;
    var $author;
    var $pages;
  function __construct($aTitle,$aAuthor,$aPages){
  $this->title =$aTitle;
  $this->author =$aAuthor;
  $this->pages =$aPages;
}
  }
$book1 = new Bookk("Harry Potter","JK Rowling", 300);
echo $book1->title;
?><br> <br>
<?php //object
class Student{
var $name;
var $major;
var $gpa;

function __construct($name, $major, $gpa) {
$this->name = $name;
$this->major = $major;
$this->gpa = $gpa;
}
function hasHonors(){
if($this->gpa>=3.7){
  return "true";
} 
return "false";

}
} $student1 = new Student("Jim","Business",3.5);
$student12 = new Student("Pam","Art",3.5);
echo $student->hasHonors();

?>

  </body>
  </html>














        


         
         
         
         


        


        

        </body>
        </html>




