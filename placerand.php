<?php
include ('system_init.php');
/*
  $sql="Select count(*) as cb from Map where BuildingType>7";
  $result=mysql_query($sql) or die("d:".mysql_error());
  while($row=mysql_fetch_array($result)){
    $num1=$row['cb'];
  }

  $sql="Select count(*) as cb from Map where BuildingType<8 and BuildingType!=0";
  $result=mysql_query($sql) or die("d:".mysql_error());
  while($row=mysql_fetch_array($result)){
    $num2=$row['cb'];
  }

$buildingtype=2;
$typename='Cemetary';

$sql1="SELECT P.X,P.Y,B.Name from Map P, Suburbs B WHERE P.BuildingType=0 AND B.Xoverten=FLOOR(P.X/10) AND B.Yoverten=FLOOR(P.Y/10) ORDER BY rand() LIMIT 130";

$sql2="UPDATE Map, (".$sql1.") as tally SET Map.name=CONCAT(tally.Name,' ".$typename."'), Map.buildingtype=".$buildingtype." WHERE Map.X=tally.X AND Map.Y=tally.Y AND Map.buildingtype=0";

$result=mysql_query($sql2) or die("2:".mysql_error());
$bnum=mysql_affected_rows();
?>

<html><body>

<b>Random Placement Script:</b><br>
<?php echo $num1; ?> Buildings on the map.<br>
<?php echo $num2; ?> Other Landmarks on the map.<br>
<?php echo $bnum." ".$typename; ?>s placed.<br>
</body></html>