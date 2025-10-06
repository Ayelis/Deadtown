<?php
$_SESSION['weight']=0;

//if($_SESSION['alive']==1){ // && ($_POST['weapon'] || substr($_SERVER['QUERY_STRING'],0,5)=='use-k' || substr($_SERVER['QUERY_STRING'],0,5)=='use-r')

$sql="SELECT * FROM Inventory WHERE Number>0 AND PlayerID = ".$_SESSION['fid'];
$result=mysql_query($sql) or die(mysql_error());

while($row=mysql_fetch_array($result)){

$_SESSION['items'][$row['ObjectID']]=true;

//more complex calculations (used for searching/attacking!)
switch($row['ObjectID']){
case 11:
  $_SESSION['HandgunAmmo']=$row['Ammo'];
  $_SESSION['Handguns']=$row['Number'];
  if($row['Ammo']>0) $_SESSION['loadedrevolver']=1;
case 2: //binoculars
case 4: //radio
case 6: //tagger
case 17: //camcorder
case 20: //crowbar
case 24: //pipe
case 35: //wine
case 37: //wirecutters
case 22: //pole --sporting goods
case 23: //racket
case 25: //bat
case 26: //foil
case 27: //club
case 28: //stick
case 29: //cue
  $_SESSION['weight']+=(4*$row['Number']);
break;

case 12:
  $_SESSION['ShotgunAmmo']=$row['Ammo'];
  $_SESSION['Shotguns']=$row['Number'];
  if($row['Ammo']>0) $_SESSION['loadedshotgun']=1;
case 18: //fire axe
case 51: //skull
case 102: //shovel
  $_SESSION['weight']+=(6*$row['Number']);
break;

case 15: //gas can
  $_SESSION['weight']+=(10*$row['Number']);
break;

case 7: //genny
case 8: //transceiver
case 39: //Painting, 
case 40: //Glass Piece
case 41: //Sculpture, 
case 42: //Skeleton, 
case 43: //Statue, 
case 44: //Stuffed Animal, 
case 45: //Tapestry
case 51: //Dead Fir Tree
case 52: //Plastic Christmas Tree
case 53: //Pumpkin
  $_SESSION['weight']+=(20*$row['Number']);
break;

case 200: //coin
  $_SESSION['Coins']=$row['Number'];
case 50: //candy
  $_SESSION['weight']+=0;
break;

case 38: //toolbox
  $_SESSION['weight']+=(16*$row['Number']);
break;

case 36: //spraycan
$_SESSION['spraycans']+=$row['Number'];
$_SESSION['spraypaint']+=$row['Ammo'];
default: //everything else
  $_SESSION['weight']+=(2*$row['Number']);
break;

}//end switch

}//end while

//}//end if alive (Zombies need this too!)

?>