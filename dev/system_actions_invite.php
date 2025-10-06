<?php
if(is_array($_POST['ids'])){
  $arr=array_unique($_POST['ids']);
  foreach($arr as $a){
    if(is_numeric($a) && !isUser($a)) $i++;
  }
  $cpi=count($_POST['ids']);
  if($i!=1) $plura="s"; else $plura="";
  if(($cpi-$i)!=1) $plurb="s are players"; else $plurb=" is a player";
    $_SESSION['action']="You invite $i Facebook friend".$plura." and earn $i ZomboCom Coin".$plura.".";
  if($cpi>$i) $_SESSION['action'].="<br>".($cpi-$i)." invited Facebook friend".$plurb." already.";
  if($i>0){
    $sql="INSERT INTO zombies.Inventory VALUES (".$_SESSION['fid'].",200,".$i.",0,0) ON DUPLICATE KEY UPDATE number=number+".$i;
    $result = mysql_query($sql) or die("sai1:".mysql_error());
  }
}
?>