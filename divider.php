enter numbers(CSV):
<form method=POST><input type=text name=num><input type=submit value=divide!></form><hr>
<?php
//Originally coded: Sunday, 4-11-10

//This page was made to come up with those crazy 'percent of a percent' numbers in the "Search" section of System_Actions.
//How it works is this: You type in a sequence of comma-seperated numbers. Ex: 4,8,15,16,23,42
//The script takes those numbers and pretends they are from a pie-chart. It adds them all up, and then divides each in sequence.
//This determines the "procedural percentage" chance you will find that item. Basically, a coin is flipped for each item in a location.

if ($_POST['num']){

$nums=explode(",",$_POST['num']);

echo "<table><tr>";
for($x=0;$x<count($nums);$x++){
  echo "<td valign=bottom>";

  $z=0;
  for($y=$x+1;$y<=count($nums);$y++){
    $z=$z+$nums[$y];
  }
  $z=$z+$nums[$x];
  echo FLOOR(($nums[$x]/$z)*100);

echo "</td>";
}
echo "</tr></table>";
}
?>
