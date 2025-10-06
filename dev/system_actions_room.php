<?php

//The building has fallen into ruin - you must repair the damage before you can barricade it.
//You cannot repair a building while zombies are inside.
//You repair the damage to the building.

//-----------------------------------------------
//Feeding
//-----------------------------------------------
    if(substr($_SERVER['QUERY_STRING'],0,3)=='die' && $_SESSION['hp']>0 && $_SESSION['class']==0){
      if($_SESSION['alive']==1){
        $_SESSION['action'].="You fall over and become a zombie.";
        $sql="UPDATE Users SET alive=0,hp=0,scanned=0 WHERE fid=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['alive']=0;
        $_SESSION['hp']=0;
      }else{
        $_SESSION['action'].="You rid yourself of the virus.";
        $sql="UPDATE Users SET alive=1,hp=0,scanned=10 WHERE fid=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['alive']=1;
        $_SESSION['hp']=0;
      }
    }
    if(substr($_SERVER['QUERY_STRING'],0,4)=='feed' && $_SESSION['deadsin']>0 && hasAbility(38,$_SESSION['fid'])){
      if($_SESSION['body']==1 || $_SESSION['fleshrot']==1)$morehp=10;
      if($_SESSION['targethp']>0)
        $_SESSION['action'].="The body is no longer here.";
      else if($_SESSION['targetalive']==1)
        $_SESSION['action'].="The body is tainted with strange chemicals. The flesh fizzes against your tongue, and you spit it out.";
      else if($_SESSION['targetscanned']>9)
        $_SESSION['action'].="The body has already been picked over, and has grown cold and indigestible.";
      else if($_SESSION['hp']<50 || ($morehp == 10 && $_SESSION['hp']<60)){
        $_SESSION['action'].="You feed on the corpse.";
        $sql="UPDATE Users SET Scanned=Scanned+1 WHERE fid=".$_SESSION['targetfid'];
        $result=mysql_query($sql) or die(mysql_error());
        $hpneeds=ABS($_SESSION['hp']-50-$morehp);
        if($hpneeds>4) $hpneeds=4;
        $sql="UPDATE Users SET hp=hp+".$hpneeds.",ap=ap-1 WHERE fid=".$_SESSION['targetfid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['hp']+=$hpneeds;
        $_SESSION['ap']-=1;
      }else{
        $_SESSION['action'].="You are not hungry right now.";
      }
    }
//-----------------------------------------------
//Fixing
//-----------------------------------------------
    if(substr($_SERVER['QUERY_STRING'],0,6)=='fixgen' && $_SESSION['genhp']<5 && $_SESSION['genhp']>0 && hasItem(38) && $_SESSION['construction']==1){
      $sql="UPDATE Map SET GenLevel=5 WHERE X=".$_SESSION['x']." AND Y=".$_SESSION['y'];
      $result=mysql_query($sql) or die(mysql_error());
      $_SESSION['action']="You return the generator to full working order.";
      $_SESSION['genhp']=5;
      apxp(-1,+1);
		qcache($_SESSION['fid'],"the generator",17,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixgen' && $_SESSION['genhp']==0){
      $_SESSION['action']="There is no generator here to repair.";
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixgen' && hasItem(38) && $_SESSION['construction']==1){
      $_SESSION['action']="The generator is already running perfectly.";
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixgen' && $_SESSION['construction']==1){
	$_SESSION['action']="You do not have the tools required to repair the damage to the generator.";
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixgen'){
	$_SESSION['action']="The generator is damaged beyond your ability to repair it.";
    }
    if(substr($_SERVER['QUERY_STRING'],0,6)=='fixrad' && $_SESSION['radio']>0 && hasItem(38) && $_SESSION['construction']==1){
      $sql="UPDATE Map SET RadioLevel=5 WHERE X=".$_SESSION['x']." AND Y=".$_SESSION['y'];
      $result=mysql_query($sql) or die(mysql_error());
      $_SESSION['action']="You return the transceiver to full working order.";
      $_SESSION['genhp']=5;
      apxp(-1,+1);
		qcache($_SESSION['fid'],"the transceiver",17,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixrad' && $_SESSION['radio']==0){
      $_SESSION['action']="There is no transceiver here to repair.";
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixrad' && hasItem(38) && $_SESSION['construction']==1){
      $_SESSION['action']="The transceiver is already running perfectly.";
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixrad' && $_SESSION['construction']==1){
	$_SESSION['action']="You do not have the tools required to repair the damage to the transceiver.";
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='fixrad'){
	$_SESSION['action']="The transceiver is damaged beyond your ability to repair it.";
    }
    if(substr($_SERVER['QUERY_STRING'],0,6)=='repair' && $_SESSION['ruin']>0){
    	//unruin
	if(dark())
		$_SESSION['action']="The building is too dark for any repair work.";
	else if($_SESSION['zedsin']>0)
		$_SESSION['action']="You cannot repair a building while zombies are inside.";
	else if($_SESSION['ruin']<6 || ($_SESSION['ruin']==6 && hasItem(38) && $_SESSION['construction']==1)){
		$_SESSION['action']="You repair the damage to the building.";
                $ap=$_SESSION['ruinedfor']*-1;
		apxp($ap,1);
		qcache($_SESSION['fid'],-1,19,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
		$_SESSION['ruin']=0;
		$sql="UPDATE Map SET Ruined=0 WHERE X=".$_SESSION['x']." AND Y=".$_SESSION['y'];
		$result=mysql_query($sql) or die(mysql_error());
		$_SESSION['ruinedfor']=0;
		$bldgruin[$_SESSION['x']][$_SESSION['y']]=0;
	}else if($_SESSION['ruin']==6 && $_SESSION['construction']==1)
		$_SESSION['action']="You do not have the tools required to repair the damage to the building.";
	else if($_SESSION['ruin']==6)
		$_SESSION['action']="This building is damaged beyond your ability to repair it.";
	else
		$_SESSION['action']="The building does not require repair.";
    }
//-----------------------------------------------
//Ruin
//-----------------------------------------------
    if(substr($_SERVER['QUERY_STRING'],0,6)=='ransack' && $_SESSION['inside']==1 && $_SESSION['ruin']<6 && $_SESSION['alive']==0 && $_SESSION['ransack']==1 && ($_SESSION['bldg']!=13 && $_SESSION['bldg']!=27)){
	if($_SESSION['ruin']==0){
		$_SESSION['action']="You ransack the building.";
		$_SESSION['ruin']=1;
		apxp(-1,1);
	}else{
		$_SESSION['action']="You ransack further rooms of the building. The building is now ruined.";
		$_SESSION['ruin']=6;
		ap(-5);
		qcache($_SESSION['fid'],-1,38,-1,-1,$_SESSION['x'],$_SESSION['y']);
		$ruintime=",RuinedAt=now()";
		$bldgruin[$_SESSION['x']][$_SESSION['y']]=1;
	}
	$sql="UPDATE Map SET Ruined=".$_SESSION['ruin'].$ruintime." WHERE X=".$_SESSION['x']." AND Y=".$_SESSION['y'];
	$result=mysql_query($sql) or die(mysql_error());
    }else if(substr($_SERVER['QUERY_STRING'],0,6)=='ransack' && $_SESSION['inside']==1 && $_SESSION['alive']==0 && $_SESSION['ransack']==1){
	$_SESSION['action']="The building is already in disarray.";
    }
//-----------------------------------------------
//ZomboCom
//-----------------------------------------------
    if(substr($_SERVER['QUERY_STRING'],0,5)=='zcmap' && $_SESSION['zombonet']==1 && $_SESSION['inside']==1 && $_SESSION['bldg']==30){
      $_SESSION['action']="You log in, and bring up a view of DNA-scanned specimens in the surrounding area.";
      $_SESSION['action'].='</b><table border=1 class="nt">';

        $sql="SELECT count(fid) as scans,BuildingType,M.X as TheX,M.Y as TheY FROM Map M LEFT JOIN Users U ON (U.scanned=1 AND U.alive=0 AND U.hp>0 AND U.x=M.X AND U.y=M.Y) WHERE M.X between ".($_SESSION['x']-4)." AND ".($_SESSION['x']+4)." AND M.Y between ".($_SESSION['y']-4)." AND ".($_SESSION['y']+4)." GROUP BY M.X,M.Y ORDER BY M.Y,M.X";
        $result=mysql_query($sql) or die(mysql_error());
        while($row=mysql_fetch_array($result)){

          if($row['TheX']==$_SESSION['x']-4)
                $_SESSION['action'].='<tr>';

          if($row['TheX']==$_SESSION['x'] && $row['TheY']==$_SESSION['y'] && $row['scans']==0) $scans='*';
          else if($row['scans']==0) $scans='&nbsp;';
          else $scans=$row['scans'];

          $_SESSION['action'].='<td class="c'.$row['BuildingType'].'"><b><font color=white>'.$scans.'</font></b></td>';

          if($row['TheX']==$_SESSION['x']+4)
                $_SESSION['action'].='</tr>';

        }
      $_SESSION['action'].='</table><b>';
    }else if(substr($_SERVER['QUERY_STRING'],0,5)=='zcmap')
      $_SESSION['action']="You don't have clearance for ZomboNet access.";

    if(substr($_SERVER['QUERY_STRING'],0,7)=='syringe' && $_SESSION['zombonet']==1){
      $_SESSION['action']="Using a ZomboNet lab terminal and a spare needle casing, you manufacture a Mk II revivification syringe.";
      giveItem(9);
      ap(-20);
    }

//-----------------------------------------------
//Search for Stuff
//-----------------------------------------------

    if(substr($_SERVER['QUERY_STRING'],0,6)=='search'){

$rate=50;// /100 Powered Bargain Mall
if(($_SESSION['bargain']==1&&$_SESSION['btype']==9)&&$_SESSION['gengas']==0) $rate=$rate*0.67;//Not Powered Bargain Mall
else if(($_SESSION['bargain']!=1&&$_SESSION['btype']!=9)&&$_SESSION['gengas']>0) $rate=$rate*0.5;//Powered Not Bargain
else if(dark()) $rate=$rate*0.5;//Dark
else if($_SESSION['gengas']==0) $rate=$rate*0.4;//Not Powered
else if($_SESSION['ruin']==1) $rate=$rate*0.2;//Ruined
if($_SESSION['btype']==28) $rate=95;//In a library
if($_SESSION['inside']==0) $rate=3; //Not Inside

//Candy store on a holiday?!
if($_SESSION['btype']==9 && $_POST['store']=='c' && $_SESSION['inside']==1) $rate=100;

if($_SESSION['btype']==13||$_SESSION['btype']==17||$_SESSION['btype']==22||$_SESSION['btype']==23||$_SESSION['btype']==25) $rate=100;

$area=($_SESSION['inside']==1) ? $_SESSION['btype'] : 0; //Search outside if you are outside!
if($_SESSION['btype']==1||$_SESSION['btype']==6||$_SESSION['btype']==15||$_SESSION['btype']==150) $area=$_SESSION['btype']; //except here

if(is_numeric($_POST['times'])) $times=$_POST['times'];
else $times=1;

$_SESSION['action']="";
for($x=0;$x<$times;$x++){
if($x>0) $_SESSION['action'].="<br>";

$bonus=25-($dies[$_SESSION['x']][$_SESSION['y']]+$injs[$_SESSION['x']][$_SESSION['y']]+$peds[$_SESSION['x']][$_SESSION['y']]);
if($bonus<-25) $bonus=-25;
$rate+=$bonus;

if($_SESSION['class']==0) $rate=100;

//if($_SESSION['weight']>99){
//  $_SESSION['action'].="You can't carry any more.";
//}else 
if(!rollPercent($rate)){
  $_SESSION['action'].="You search and find nothing.";
  if($rate==3 && $_SESSION['xp']<10 && $x==0)
    $_SESSION['action'].=" You are outside right now! Search <u>inside</u> buildings to improve your odds of finding useful items! Some suggestions to get you started: Any Hospital, Any Police Station, any Fire Department.";
}else{ //You found something!

$num=0; //standard item
$var=0; //standard variety
$done=0; //description taken care of

switch($area){
  case 13: //zoo
  case 17: //tower
  case 22: //bank
  case 23: //building
  case 25: //cinema
    $_SESSION['action']="There is nothing of importance here.";
  break;

  case 8: //cathedral
  case 24: //church
    if(rollPercent(22))
      $num=(30); //Crucifix
    else if(rollPercent(43))
      $num=(1); //FAK
    else
      $num=(35); //Wine Bottle
  break;

  case 10: //mansion
    if(rollPercent(15))
      $num=(31); //Book
    else if(rollPercent(50))
      $num=(35); //Wine Bottle
    else
      $num=(19); //Knife
  break;

  case 11: //power
    if(rollPercent(10))
      $num=(31); //Book
  case 21: //factory
    if($num==0)
    if(rollPercent(10))
      $num=(7); //Generator
    else if(rollPercent(13))
      $num=(38); //Tool Box
  case 18: //warehouse
    if($num==0)
    if(rollPercent(8))
      $num=(18); //Fire Axe
    else if(rollPercent(21))
      $num=(24); //Length of Pipe
    else if(rollPercent(26))
      $num=(15); //Fuel Can
    else if(rollPercent(29) && $_SESSION['DisableWires']!=1)
      $num=(37); //Wire Cutters
    else
      $num=(20); //Crowbar
  break;

  case 12: //stadium
    if(rollPercent(50)){
      if(rollPercent(50)){
        if(rollPercent(33))
          $num=(23); //Tennis Racket
        else if(rollPercent(50))
          $num=(25); //Cricket Bat
        else
          $num=(26); //Fencing Foil
      }else if(rollPercent(50)){
        if(rollPercent(33))
          $num=(27); //Golf Club
        else if(rollPercent(50))
          $num=(28); //Hockey Stick
        else
          $num=(21); //Baseball Bat
      }
    }else if(rollPercent(60))
      $num=(34); //Beer Bottle
    else if(rollPercent(33))
      $num=(33); //Newspaper
    else if(rollPercent(50))
      $num=(2); //binoculars
    else
      $num=(10); //flare gun
  break;

  case 14: //bar
    if(rollPercent(7))
      $num=(12); //shotgun
    else if(rollPercent(10))
      $num=(21); //Baseball Bat
    else if(rollPercent(15))
      $num=(33); //Newspaper
  case 20: //club
    if($num==0)
    if(rollPercent(38))
      $num=(34); //Beer Bottle
    else if(rollPercent(80))
      $num=(35); //Wine Bottle
    else
      $num=(5); //phone
  break;

  case 16: //school
    if(rollPercent(4))
      $num=(19); //Knife
    else if(rollPercent(13))
      $num=(32); //Poetry Book
    else if(rollPercent(46))
      $num=(31); //Book
    else
      $num=(36); //Spray Can
  break;

  case 19: //mechanic
    if(rollPercent(4))
      $num=(38); //Tool Box
    else if(rollPercent(7))
      $num=(20); //Crowbar
    else if(rollPercent(9))
      $num=(18); //Fire Axe
    else if(rollPercent(10) && $_SESSION['DisableWires']!=1)
      $num=(37); //Wire Cutters
    else if(rollPercent(12))
      $num=(33); //Newspaper
    else if(rollPercent(13))
      $num=(34); //Beer Bottle
    else if(rollPercent(48))
      $num=(15); //Fuel Can
    else
      $num=(36); //Spray Can
  break;

  case 26: //hotel
    if(rollPercent(50))
      $num=(33); //Newspaper
    else
      $num=(35); //Wine Bottle
  break;

  case 28: //library
    if(rollPercent(8))
      $num=(32); //Poetry Book
    else
      $num=(31); //Book
  break;

  case 30: //zombocom
    if(rollPercent(25))
      $num=(9); //Syringe
    else if(rollPercent(26))
      $num=(31); //Book
    else if(rollPercent(50))
      $num=(3); //GPS Unit
    else
      $num=(6); //DNA Extractor
  break;

  case 31: //hospital
    if(rollPercent(31))
      $num=(33); //Newspaper
    else
      $num=(1); //FAK
  break;

  case 32: //pd
    if(rollPercent(6))
      $num=(12); //shotgun
    else if(rollPercent(7))
      $num=(4); //Radio
    else if(rollPercent(9))
      $num=(10); //flare gun
    else if(rollPercent(10))
      $num=(16); //kevlar
    else if(rollPercent(11))
      $num=(11); //pistol
    else if(rollPercent(46))
      $num=(14); //shotgun shell
    else
      $num=(13); //pistol clip
  break;

  case 33: //firestation
    if(rollPercent(21))
      $num=(10); //flare gun
    else if(rollPercent(26))
      $num=(4); //Radio
    else if(rollPercent(54) && $_SESSION['DisableWires']!=1)
      $num=(37); //Wire Cutters
    else
      $num=(18); //Fire Axe
  break;

  case 34: //fort - gatehouse
      $num=(33); //Newspaper
  break;

  case 35: //fort - armory
    if(rollPercent(7))
      $num=(12); //shotgun
    else if(rollPercent(7))
      $num=(16); //kevlar
    else if(rollPercent(8))
      $num=(2); //binoculars
    else if(rollPercent(11))
      $num=(10); //flare gun
    else if(rollPercent(26))
      $num=(11); //pistol
    else if(rollPercent(48))
      $num=(14); //shotgun shell
    else
      $num=(13); //pistol clip
  break;

  case 37: //fort - barracks
    if(rollPercent(55))
      $num=(31); //Book
    else if(rollPercent(48))
      $num=(34); //Beer Bottle
  break;

  case 38: //fort - infirmary
    if(rollPercent(55))
      $num=(1); //FAK
    else
      $num=(19); //Knife
  break;

  case 39: //fort - storehouse
    if(rollPercent(3))
      $num=(24); //Length of Pipe
    else if(rollPercent(3) && $_SESSION['DisableWires']!=1)
      $num=(37); //Wire Cutters
    else if(rollPercent(4))
      $num=(2); //binoculars
    else if(rollPercent(4))
      $num=(7); //Generator
    else if(rollPercent(13))
      $num=(20); //Crowbar
    else if(rollPercent(15))
      $num=(8); //Transmitter
    else if(rollPercent(23))
      $num=(15); //Fuel Can
    else if(rollPercent(30))
      $num=(10); //flare gun
    else if(rollPercent(44))
      $num=(36); //Spray Can
    else
      $num=(38); //Tool Box
  break;

  case 41: //fort - vehicle depot
    if(rollPercent(5) && $_SESSION['DisableWires']!=1)
      $num=(37); //Wire Cutters
    else if(rollPercent(18))
      $num=(20); //Crowbar
    else if(rollPercent(30))
      $num=(15); //Fuel Can
    else if(rollPercent(44))
      $num=(36); //Spray Can
    else
      $num=(38); //Tool Box
  break;

  case 9: //mall
//b=book,d=drug,g=guns,h=hardware,l=liquor,s=sports,t=tech,c=candy
      switch($_POST['store']){
          case 'b':
           if(rollPercent(33))
            $num=(33); //Newspaper
           else if(rollPercent(50))
            $num=(32); //Poetry Book
           else
            $num=(31); //Book
          break;
          case 'd':
            $num=(1); //FAK
          break;
          case 'g':
           if(rollPercent(12))
            $num=(11); //pistol
           else if(rollPercent(25))
            $num=(12); //shotgun
           else if(rollPercent(50))
            $num=(13); //pistol clip
           else
            $num=(14); //shotgun shell
          break;
          case 'h':
           if(rollPercent(4) && isChristmas())
            $num=(54); //tinsel
           else if(rollPercent(3) && isChristmas())
            $num=(52); //Plastic Christmas Tree
           else if(rollPercent(2) && isChristmas()){
            $num=(47); //r Christmas Lights
           }else if(rollPercent(2) && isChristmas()){
            $num=(48); //g Christmas Lights
           }else if(rollPercent(2) && isChristmas()){
            $num=(49); //w Christmas Lights
           }else if(rollPercent(3))
            $num=(20); //Crowbar
           else if(rollPercent(4) && $_SESSION['DisableWires']!=1)
            $num=(37); //Wire Cutters
           else if(rollPercent(4))
            $num=(36); //Spray Can
           else if(rollPercent(7))
            $num=(19); //Knife
           else if(rollPercent(12))
            $num=(18); //Fire Axe
           else if(rollPercent(25))
            $num=(10); //flare gun
           else if(rollPercent(50))
            $num=(7); //Generator
           else
            $num=(38); //Tool Box
          break;
          case 'l':
           if(rollPercent(50))
            $num=(34); //Beer Bottle
           else
            $num=(35); //Wine Bottle
          break;
          case 's':
           if(rollPercent(2))
            $num=(23); //Tennis Racket
           else if(rollPercent(3))
            $num=(2); //binoculars
           else if(rollPercent(3))
            $num=(25); //Cricket Bat
           else if(rollPercent(4))
            $num=(26); //Fencing Foil
           else if(rollPercent(4))
            $num=(27); //Golf Club
           else if(rollPercent(7))
            $num=(28); //Hockey Stick
           else if(rollPercent(12))
            $num=(22); //Ski Pole
           else if(rollPercent(25))
            $num=(29); //Pool Cue
           else if(rollPercent(50))
            $num=(19); //Knife
           else
            $num=(21); //Baseball Bat
          break;
          case 't':
           if(rollPercent(33))
            $num=(3); //GPS Unit
           else if(rollPercent(50))
            $num=(5); //phone
           else
            $num=(8); //Transmitter
          break;
          case 'c':
            if(isHalloween())
            $num=(50); //Stale Candy
          break;
          default: //No shopping skill
           if(rollPercent(2) && isChristmas())
            $num=(54); //tinsel
           else if(rollPercent(1) && isChristmas())
            $num=(52); //Plastic Christmas Tree
           else if(rollPercent(1) && isChristmas()){
            $num=(47); //r Christmas Lights
           }else if(rollPercent(1) && isChristmas()){
            $num=(48); //g Christmas Lights
           }else if(rollPercent(1) && isChristmas()){
            $num=(49); //w Christmas Lights
           }else if(rollPercent(1) && $_SESSION['DisableWires']!=1)
            $num=(37); //Wire Cutters
           else if(rollPercent(1) && isHalloween())
            $num=(50); //Stale Candy
           else if(rollPercent(1))
            $num=(1); //FAK
           else if(rollPercent(1))
            $num=(2); //binoculars
           else if(rollPercent(1))
            $num=(3); //GPS Unit
           else if(rollPercent(1))
            $num=(5); //phone
           else if(rollPercent(1))
            $num=(8); //Transmitter
           else if(rollPercent(1))
            $num=(7); //Generator
           else if(rollPercent(1))
            $num=(10); //flare gun
           else if(rollPercent(1))
            $num=(11); //pistol
           else if(rollPercent(1))
            $num=(12); //shotgun
           else if(rollPercent(1))
            $num=(13); //pistol clip
           else if(rollPercent(1))
            $num=(14); //shotgun shell
           else if(rollPercent(2))
            $num=(19); //Knife+
           else if(rollPercent(1))
            $num=(18); //Fire Axe
           else if(rollPercent(1))
            $num=(20); //Crowbar
           else if(rollPercent(1))
            $num=(21); //Baseball Bat
           else if(rollPercent(1))
            $num=(22); //Ski Pole
           else if(rollPercent(1))
            $num=(23); //Tennis Racket
           else if(rollPercent(1))
            $num=(25); //Cricket Bat
           else if(rollPercent(2))
            $num=(26); //Fencing Foil
           else if(rollPercent(2))
            $num=(27); //Golf Club
           else if(rollPercent(3))
            $num=(28); //Hockey Stick
           else if(rollPercent(3))
            $num=(29); //Pool Cue
           else if(rollPercent(4))
            $num=(31); //Book
           else if(rollPercent(4))
            $num=(32); //Poetry Book
           else if(rollPercent(7))
            $num=(33); //Newspaper
           else if(rollPercent(12))
            $num=(34); //Beer Bottle
           else if(rollPercent(25))
            $num=(35); //Wine Bottle
           else if(rollPercent(50))
            $num=(36); //Spray Can
           else
            $num=(38); //Tool Box
          break;
      }
  break;

  case 29: //museum
    if(rollPercent(4)){
      $num=(39); //Painting
      $var=rolldice(8)-1;
    }else if(rollPercent(4)){
      $num=(40); //Glass Piece
      $var=rolldice(7)-1;
    }else if(rollPercent(7)){
      $num=(41); //Sculpture
      $var=rolldice(7)-1;
    }else if(rollPercent(12)){
      if(rollpercent(20)) $num=(46); //Skull
      else{
        $num=(42); //Skeleton
        $var=rolldice(5)-1;
      }
    }else if(rollPercent(25)){
      $num=(43); //Statue
      $var=rolldice(7)-1;
    }else if(rollPercent(50)){
      $num=(44); //Stuffed Animal
      $var=rolldice(9)-1;
    }else{
      $num=(45); //Tapestry
      $var=rolldice(9)-1;
    }
  break;

  case 27: //junkyard
    if(rollPercent(2) && $_SESSION['DisableWires']!=1)
      $num=(37); //Wire Cutters
    else if(rollPercent(3))
      $num=(21); //Baseball Bat

    else if(rollPercent(5)){
      $num=(23); //Tennis Racket
      //$num=(25); //Cricket Bat
      //$num=(26); //Fencing Foil
      //$num=(27); //Golf Club
      //$num=(28); //Hockey Stick
      //$num=(22); //Ski Pole
      //$num=(29); //Pool Cue
    }else if(rollPercent(6))
      $num=(33); //Newspaper
    else if(rollPercent(6))
      $num=(16); //kevlar
    else if(rollPercent(7))
      $num=(5); //phone
    else if(rollPercent(8))
      $num=(36); //Spray Can
    else if(rollPercent(9))
      $num=(15); //Fuel Can
    else if(rollPercent(11))
      $num=(13); //pistol clip
    else if(rollPercent(12))
      $num=(14); //shotgun shell
    else if(rollPercent(15))
      $num=(20); //Crowbar
    else if(rollPercent(18))
      $num=(31); //Book
    else if(rollPercent(24))
      $num=(18); //Fire Axe
    else if(rollPercent(35))
      $num=(19); //Knife
    else
      $num=(24); //Length of Pipe
  break;

  case 1: //carpark
    if(rollPercent(10))
      $num=(5); //phone
    else if(rollPercent(50))
      $num=(15); //Fuel Can
    else
      $num=(33); //Newspaper
  break;

  case 6: //park
    if(rollPercent(33)){
    if(isHalloween()){
        if(hasItem(53)){
          $_SESSION['action'].="You find a pumpkin, but are already carrying one.";
        }else{
          $num=(53); //Pumpkins (knife-use)
          $_SESSION['action'].="Searching the park, you find a pumpkin.";
        }
        $done=1;
      break;
    }else if(isChristmas()){
      if(hasItem(51)){
        $_SESSION['action'].="You find a small fir tree, but are already carrying one.";
      }else if(hasItem(18)){
        $num=(51); //Dead Fir Tree (axe-get)
        $_SESSION['action'].="You find a small fir tree, and fell it with your fire axe.";
      }else{
        $_SESSION['action'].="You find a small fir tree, but have no way to cut it down...";
      }
        $done=1;
      break;
    }
    }

//Search Park, Search Mall
//[dead fir tree]

  case 150: //fort - training ground/exercise yard
  case 15: //rail
  default: //outside
    if(rollPercent(3))
      $num=(20); //Crowbar
    else if(rollPercent(3))
      $num=(31); //Book
    else if(rollPercent(3))
      $num=(16); //kevlar
    else if(rollPercent(7))
      $num=(24); //Length of Pipe
    else if(rollPercent(8))
      $num=(13); //pistol clip
    else if(rollPercent(9))
      $num=(19); //Knife
    else if(rollPercent(10))
      $num=(5); //phone
    else if(rollPercent(11))
      $num=(11); //pistol
    else if(rollPercent(12))
      $num=(10); //flare gun
    else if(rollPercent(21))
      $num=(14); //shotgun shell
    else if(rollPercent(27))
      $num=(36); //Spray Can
    else if(rollPercent(37))
      $num=(21); //Baseball Bat
    else
      $num=(33); //Newspaper
}//switch

      if($num>0){//findable items here?
        $name=nameItem($num,$var);
        if(needsItem($num)){ //needs
          if($_SESSION['weight']>99 && $done!=1) //encumbrance check
            $_SESSION['action'].="You find a ".$name.", but are carrying too much to pick it up.";
          else{
          if($num==1&&$_SESSION['btype']==31){ //FAK in a hospital
            $_SESSION['action'].="Searching the wards, you gather together enough supplies for a first aid kit.";
            giveItem($num);
          }else{//not fak
            if($_SESSION['inside']==1 && $done!=1)
              $_SESSION['action'].="Searching the building, you find a ".$name.".";
            else if($done!=1)
              $_SESSION['action'].="Searching the area, you find a ".$name.".";
            $ammo=0;
            if($num==11) $ammo=6;
            if($num==12) $ammo=2;
            giveItem($num,$ammo,$var);
          }//fak?
            switch($num){
              case 2:
              case 4:
              case 6:
              case 11:
              case 20:
              case 22:
              case 23:
              case 24:
              case 25:
              case 26:
              case 27:
              case 28:
              case 29:
              case 37:
                $_SESSION['weight']+=4; break;
              case 12:
              case 18:
              case 46:
              case 53:
              case 101:
                $_SESSION['weight']+=6; break;
              case 15:
                $_SESSION['weight']+=10; break;
              case 38:
                $_SESSION['weight']+=16; break;
              case 7:
              case 8:
              case 39:
              case 40:
              case 41:
              case 42:
              case 43:
              case 44:
              case 45:
              case 51:
              case 52:
                $_SESSION['weight']+=20; break;
              case 50: //stale candy
                $_SESSION['weight']+=0; break;
              default:
                $_SESSION['weight']+=2; break;
            }
          }//encumbered
        }else{ //doesn't need
          $_SESSION['action'].="You find a ".$name.", and discard it as useless.";
        }//needs
      }//no findable items here
    }//building type
        ap(-1);
    }//that many times
  }//find anything?

$_SESSION['weight']=0; //reset for last item picked up
//system_weapon checked it first
//system_inventory will check it again
//sloppy, but what can ya do!

?>