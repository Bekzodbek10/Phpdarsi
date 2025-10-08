
<!DOCTYPE html>
<html>
<body>

<?php
ECHO "Hello World!<br>";
echo "Hello World!<br>";
EcHo "Hello World!<br>";
?> 

</body>
</html>
<body>

<?php
$colr = " red ";
echo "my car is" .$colr."<br>";
echo "my hom is" .$colr."<br>";
echo "my cat is" .$colr."<br>";
?>
</body>
<html>

</html>
<!DOCTYPE html>
<html>
<body>

<?php
// Outputs a welcome message:
echo "Welcome Home!";
?>
 
</body>
</html>
<!DOCTYPE html>
<html>
<body>

<?php 
$x = "Hello world!";
$y = 'Hello world!';

var_dump($x);
echo "<br>"; 
var_dump($y);

$x = "Hello world!";
$y = 'Hello world!';

var_dump($x);
echo "<br>"; 
var_dump($y);

$x = "Hello World!";
echo strtoupper($x);

$x = "Hello";
$y = "World";
$z = $x . $y;
echo $z;


$a = 5;
$b = 5.34;
$c ="25";

var_dump($a) ;
var_dump($b);
echo "<br>";
var_dump($c);
echo(pi());
// case-sensitive constant name
define("GREETING", "Welcome to W3Schools.com!");
echo GREETING;
class Fruits {
  public function myValue(){
    return __CLASS__;
  }
}
$kiwi = new Fruits();
echo $kiwi->myValue();

echo __FILE__;
function myValue(){
  return __FUNCTION__;
}
echo myValue();
echo myValue();
$favcolor = "red";

switch ($favcolor) {
  case "red":
    echo "Your favorite color is red!";
    break;
  case "blue":
    echo "Your favorite color is blue!";
    break;
  case "green":
    echo "Your favorite color is green!";
    break;
  default:
    echo "Your favorite color is neither red, blue, nor green!";
  }
  $i = 1;

while ($i < 6) {
  echo $i;
  $i++;
} 
$i = 1;

do {
  echo $i;
  $i++;
} while ($i < 6);

echo "<br>Farangiz";
for ($x = 0; $x <= 10; $x++) {
  echo "The number is: $x <br>";
}
$colors = array("red", "green", "blue", "yellow"); 

foreach ($colors as $x) 
  echo "$x <br>";
  for ($x = 0; $x < 10; $x++) {
  if ($x == 4) {
    break;
  }
  echo "The number is: $x <br>";
}
for ($x = 0; $x < 10; $x++) {
  if ($x == 4) {
    continue;
  }
  echo "The number is: $x <br>";
}
function myMessage() {
  echo "Hello world!";
}

myMessage();
$cars = array("Volvo", "BMW", "Toyota"); 

var_dump($cars);