<?php
//Unfinished: Feeding Drag
require('system_sessionstart.php');

//========================
// Movement Start
//========================

//Movement script
$_SESSION['moved']=0;
if(isset($_POST['v'])){
  $target=$_POST['v'];
  list($targetx, $targety) = explode("-", $target);
  if(is_numeric($targetx) && is_numeric($targety)){ //make sure we got two numbers out of the equation
    if(($_SESSION['class']==0 || (abs($targetx-$_SESSION['x'])<2 && abs($targety-$_SESSION['y'])<2)) && ($targetx>-1 && $targety>-1 && $targetx<100 && $targety<100)){ //make sure they're nearby coordinates(or the user is a mod), and inside the borders
      if(($targetx!=$_SESSION['x'] || $targety!=$_SESSION['y'])){ //make sure they're not the current coordinate
	$wasinfort=0; $enteringfort=0;
	switch($_SESSION['bldg']){
		case 35:
		case 36:
		case 37:
		case 38:
		case 39:
		case 40:
		case 41:
            $wasinfort=1;
	}
	$sql="SELECT BuildingType FROM zombies.Map WHERE X=".$targetx." AND Y=".$targety;
	$result=mysql_query($sql) or die("sql-1".mysql_error());
	while($row=mysql_fetch_array($result)){
	    $newbldg=$row['BuildingType'];
	}
	switch($newbldg){
		case 35:
		case 36:
		case 37:
		case 38:
		case 39:
		case 40:
		case 41:
            $enteringfort=1;
	}
	if($_SESSION['bldg']==34 && $enteringfort==1 && $_SESSION['inside']==0){
	$_SESSION['action']="You must enter the gatehouse to reach the rest of the military compound.";
	}else if($wasinfort==0 && $enteringfort==1 && $_SESSION['inside']==0){
	$_SESSION['action']="The heavy walls of the fort complex are impassable, from here.";
	}else if($wasinfort==0 && $_SESSION['inside']==1 && $newbldg==34){
	$_SESSION['action']="The gatehouse only has a single, low entrance - you cannot use Parkour to enter.";
	}else if($wasinfort==0 && $_SESSION['bldg']!=34 && $enteringfort==1 && $_SESSION['inside']==1){
	$_SESSION['action']="The fort complex has been designed to be inaccessible from nearby buildings.";
	}else if($_SESSION['bldg']==34 && $enteringfort==0 && $_SESSION['cades']>10){
	$_SESSION['action']="There is only one way through the walls of the military base, and it's been heavily barricaded.";
	}else if($wasinfort==1 && $enteringfort==0 && $newbldg!=34){
	$_SESSION['action']="The fort has no accessible exits or windows overlooking its exterior wall.";
        }else{ //successful move!

	if($_SESSION['bldg']==34 && $enteringfort==1 && $_SESSION['inside']==1){
	  $_SESSION['action']="Leaving the Gatehouse, you find yourself outside the buildings of the military compound.";
	  $_SESSION['inside']=0;
	}
	if(($_SESSION['bldg']==36 || $_SESSION['bldg']==40) && $_SESSION['inside']==1){
          //exercise yard and training ground
	  $_SESSION['inside']=0;
	}
	if($wasinfort==1 && $newbldg==34){
          //inside fort means inside gatehouse
          $_SESSION['inside']=1;
        }

          $sql="UPDATE zombies.Users SET bldg=".$newbldg.",inside=".$_SESSION['inside'].", X=".$targetx.", Y=".$targety." WHERE fid=".$_SESSION['fid'];
          $result=mysql_query($sql) or die(mysql_error()); //put them in the database
          $_SESSION['x']=$targetx;
          $_SESSION['y']=$targety; //update the session values
          $_SESSION['moved']=1;
		  if( $_SESSION['alive']==0 && $_SESSION['gait']==0 ) ap(-2);
		  else ap(-1);
        } //fort?
      } //not this coordinate?
    } //nearby coordinate inside borders?
  } //numbers?
} //post movement?

if(substr($_SERVER['QUERY_STRING'],0,4)=='jump' && $_SESSION['inside']==1 && ($_SESSION['bldg']==17 || $_SESSION['bldg']==23 || $_SESSION['bldg']==(26) || $_SESSION['bldg']==(30)))
  $_SESSION['action']="Are you sure you want to jump from the roof? This will turn you into a zombie.";

if(substr($_SERVER['QUERY_STRING'],0,10)=='reallyjump' && $_SESSION['inside']==1 && $_POST['jump']==1 && ($_SESSION['bldg']==17 || $_SESSION['bldg']==23 || $_SESSION['bldg']==(26) || $_SESSION['bldg']==(30))){
  $_SESSION['action']="You fall heavily onto the pavement, a few stories below.<br><br>You are dead.";
  $_SESSION['inside']=0;
  $_SESSION['hp']=0;
  $_SESSION['alive']=0;
	$sql2="UPDATE zombies.Users SET alive=0,hp=0,inside=0 WHERE fid=".$_SESSION['fid'];
	$result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
	ap(-1);
}

//-----------------------------------------------
//Get Cades for Entrance Mechanics :(
//-----------------------------------------------

$sql="SELECT Barricade FROM zombies.Map WHERE X=".$_SESSION['x']." AND Y=".$_SESSION['y'];
$result=mysql_query($sql) or die("sql0".mysql_error());
while($row=mysql_fetch_array($result)){
    $_SESSION['cades']=$row['Barricade'];
}
//-----------------------------------------------
//Entrance, Exit
//-----------------------------------------------
    if(substr($_SERVER['QUERY_STRING'],0,2)=='in' && $_SESSION['inside']==0 && checkIn() && !notNearBuilding()){
      $sql2="UPDATE zombies.Users SET inside=1 WHERE fid=".$_SESSION['fid'];
      $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
      $_SESSION['inside']=1;
      $_SESSION['action']="You enter the building.";
		  	ap(-1);
    }else if(substr($_SERVER['QUERY_STRING'],0,2)=='in' && $_SESSION['inside']==0){
      if(notNearBuilding())
      $_SESSION['action']="There's nowhere interesting to enter here.";
      else if($_SESSION['alive']==1) $_SESSION['action']="The building has been heavily barricaded from the inside; you can see no way in.";
      else $_SESSION['action']="The building has been barricaded from the inside.";
    }
    if(substr($_SERVER['QUERY_STRING'],0,3)=='out' && $_SESSION['inside']==1 && checkOut()){
      $sql2="UPDATE zombies.Users SET inside=0 WHERE fid=".$_SESSION['fid'];
      $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
      $_SESSION['inside']=0;
      $_SESSION['action']="You leave the building.";
		  	ap(-1);
    }else if(substr($_SERVER['QUERY_STRING'],0,3)=='out' && $_SESSION['inside']==1){
      $_SESSION['action']="The building has been so heavily barricaded that you cannot leave by the main doors.";
    }


//-----------------------------------------------
//--------------------Map------------------------
//Get SQL stuff.
//-----------------------------------------------
$sql="SELECT Map.*,time_to_sec(timediff(now(),GassedAt)) as Gassed,time_to_sec(timediff(now(),treed)) as treedat,time_to_sec(timediff(now(),RuinedAt)) as RuinedSecs FROM zombies.Map WHERE X BETWEEN ".($_SESSION['x']-(FLOOR($mapxsize/2)))." AND ".($_SESSION['x']+(FLOOR($mapxsize/2)))." AND Y BETWEEN ".($_SESSION['y']-(FLOOR($mapysize/2)))." AND ".($_SESSION['y']+(FLOOR($mapysize/2)));
$result=mysql_query($sql) or die("sql1".mysql_error());
while($row=mysql_fetch_array($result)){
  $x=$row['X'];
  $y=$row['Y'];

//-----------------------------------------------
//Local Area Information
//-----------------------------------------------
  $bldgtype[$x][$y]=$row['BuildingType'];
  $bldgname[$x][$y]=$row['Name'];
  $bldgtile[$x][$y]=$row['TilePiece'];
  $bldgruin[$x][$y]=$row['Ruined'];
  $gengas=$row['Gassed'];
  $bldggeny[$x][$y]=5-($gengas/86400);
  $bldggen[$x][$y]=$row['GenLevel'];
  $bldgdec[$x][$y]=$row['decor']; //for christmas lights decorations

//-----------------------------------------------
//Local Map Square Information
//-----------------------------------------------
  if($x==$_SESSION['x'] && $y==$_SESSION['y']){
	$_SESSION['decor']=$bldgdec[$x][$y];
	$_SESSION['treed']=($row['treedat']/86400);
    $_SESSION['bldg']=$bldgtype[$x][$y];
    $_SESSION['cades']=$row['Barricade'];
    $_SESSION['ruin']=$bldgruin[$x][$y];
    $_SESSION['gengas']=$bldggeny[$x][$y]*ceil($row['GenLevel']/6);
    $_SESSION['ruinedfor']=floor($row['RuinedSecs']/86400);
    $_SESSION['genned']=$row['Genned'];
    $_SESSION['otype']=$_POST['btype']; //The building we came from, if any
    $_SESSION['btype']=$bldgtype[$x][$y]; //The building we are in now
    if(!notNearBuilding()) $_SESSION['building']=1; //There is a building here
    else{
      $_SESSION['building']=0; //There is not a building here
      $_SESSION['genned']=1; //Outside areas do not have 'out of use' messages
    }

//-----------------------------------------------
//Room Information
//-----------------------------------------------
    if($_SESSION['inside']==1){
      $_SESSION['spray']=$row['InSpray'];
      $_SESSION['sprayer']=$row['SprayerIn'];
      $_SESSION['blood']=$row['InsideBloodLevel'];
      $_SESSION['genhp']=$row['GenLevel'];
      $_SESSION['radio']=$row['RadioLevel'];
      $_SESSION['station']=$row['RadioStation'];
    }else{
      $_SESSION['spray']=$row['OutSpray'];
      $_SESSION['sprayer']=$row['SprayerOut'];
//      $_SESSION['blood']=$row['OutsideBloodLevel'];
    }
  }//local square
}

//-----------------------------------------------
//Parkour, Lateral Movement, Ruin Damage, Etc
//-----------------------------------------------

    if($_SESSION['inside']==1 && $_SESSION['building']==0){ //Moved from a building to street level
      $sql2="UPDATE zombies.Users SET inside=0 WHERE fid=".$_SESSION['fid'];
      $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
      $_SESSION['inside']=0;

    }else if($_SESSION['moved']==1 && $_SESSION['inside']==1 && $_SESSION['building']==1){ //Moved from a building to another building

      if($_SESSION['otype'] == $_SESSION['btype'] && $_SESSION['btype'] >7 && $_SESSION['btype']<13){ //Have you moved through a large building?
        $_SESSION['action']="You make your way through the building.";
      }else if($_SESSION['parkour']==1 && $_SESSION['alive']==1){ //has parkour skill?
        //do nothing to inside status, unless building is ruined or chained or fort
        if($bldgruin[$_SESSION['x']][$_SESSION['y']]==6){ // -ruined
          if(rollPercent(50)){ //some percentage of the time
            hurtNoKill(5); //damage up to 5hp when falling
            $sql2="UPDATE zombies.Users SET inside=0, hp=".$_SESSION['hp']." WHERE fid=".$_SESSION['fid'];
            $_SESSION['action']="You lose your footing on the ruined building, and fall to the street below, injuring yourself.";
          }else{
            $sql2="UPDATE zombies.Users SET inside=0 WHERE fid=".$_SESSION['fid'];
            $_SESSION['action']="You find your route blocked by a collapsed wall, and are forced to street level.";
          }
          $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
          $_SESSION['inside']=0;
        }else if($_SESSION['cades']==254){
          $_SESSION['inside']=0;
          $sql2="UPDATE zombies.Users SET inside=0 WHERE fid=".$_SESSION['fid'];
          $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
          $_SESSION['action']="You cannot yet make your way into this building.";
        }else if($_SESSION['bldg']==35){ // -fort armory
          $_SESSION['inside']=0;
          $sql2="UPDATE zombies.Users SET inside=0 WHERE fid=".$_SESSION['fid'];
          $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
          $_SESSION['action']="The defensive design of the armoury bunker prevents you from using Parkour to enter.";
/*
Outside Fort:
Can get outside gatehouse by walking
Cannot parkour into gatehouse - "The gatehouse only has a single, low entrance - you cannot free run into it."
Cannot move into fort - "The heavy walls of the fort complex are impassable, from here."
Cannot parkour into fort - "The fort complex has been designed to be inaccessible from nearby buildings."

Gatehouse:
Can parkour from gatehouse : You can free run from the Gatehouse to any building outside  the fort, as long as the barricades are not higher than "very strongly".
Cannot move/parkour from HB gatehouse - "There is only one way through the walls of the military base, and it's been heavily barricaded."
Cannot move from gatehouse into fort - "You must enter the gatehouse to reach the rest of the military compound."
Entering fort puts you outside - "Leaving the Gatehouse, you find yourself outside the buildings of the military compound."

In Fort:
Can get into gatehouse by lateral : Clicking on the Gatehouse while located inside the fort moves you inside the Gatehouse, even if you were outside. Therefore, zombies are able to exit a fort, even through a "very strongly" barricaded (or less) Gatehouse.
Body Dumping : dead bodies can be dumped outside of the Gatehouse at the cost of 5 AP. This also moves you into the Gatehouse.
Cannot move from fort - "The fort has no accessible exits or windows overlooking its exterior wall."

In Fort indoors:
Cannot parkour into armory - "The defensive design of the armoury bunker prevents you from free running into it."
Training Ground is empty
Exercise Yard is empty
*/
        } //not ruin, chained or fort? else: successful parkour; do nothing to inside-status!
      }else{ //different building without parkour
        $sql2="UPDATE zombies.Users SET inside=0 WHERE fid=".$_SESSION['fid'];
        $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
        $_SESSION['inside']=0;
      } //same building/parkour skill?
    } //inside?

//-----------------------------------------------
//Room Group Objects
//-----------------------------------------------
if($_SERVER['PHP_SELF'] == '/zombie/fbmlsuburb.php' && $_SESSION['inside']==1){ $size=3; $inside=0; }
else if($_SERVER['PHP_SELF'] == '/zombie/fbmlsuburb.php'){ $size=2; $inside=0; }
else{ $size=1; $inside=$_SESSION['inside']; }

//if($_SESSION['class']!=0)
$ins=" AND inside=".$inside;

  $sql2="SELECT fid,x,y,alive,hp,username,infected,scanned, class, diedtimes, lastdied, Color FROM zombies.Users LEFT JOIN Contacts ON (Toid=fid AND Adder=".$_SESSION['fid'].") LEFT JOIN Ability ON (PlayerID=fid AND SkillID=19) WHERE fid!=".$_SESSION['fid']." AND DATE_ADD(last_access,INTERVAL 30 DAY)>NOW()".$ins." AND x BETWEEN ".($_SESSION['x']-$size)." AND ".($_SESSION['x']+$size)." AND y BETWEEN ".($_SESSION['y']-$size)." AND ".($_SESSION['y']+$size)." ORDER BY scanned DESC,hp DESC,last_access ASC";
  $result2=mysql_query($sql2) or die("sql2".mysql_error()." - ".$sql2);

  $_SESSION['deadsin']=0;$_SESSION['zedsin']=0;$_SESSION['zedopts']='';

  while($row2=mysql_fetch_array($result2)){
    $color='';
    if($row2['x']==$_SESSION['x'] && $row2['y']==$_SESSION['y']){

      if($row2['fid']==$_POST['target'] || (substr($_SERVER['QUERY_STRING'],0,4)=='feed') || ($_POST['target']=='z' && $row2['alive']==0 && $row2['hp']>0)){ //targeted person
        $_SESSION['targetfid']=$row2['fid'];
        $_SESSION['targetname']=$row2['username'];
        $_SESSION['targetscanname']=$_SESSION['targetname'];
        if($_POST['target']=='z') $_SESSION['targetname']="the zombie";
        $_SESSION['targethp']=$row2['hp'];
        $_SESSION['targetgender']=$row2['gender'];
        $_SESSION['targetalive']=$row2['alive'];
        $_SESSION['targetinfected']=$row2['infected'];
        $_SESSION['targetscanned']=$row2['scanned'];
        $_SESSION['targetclass']=$row2['class'];
        $_SESSION['targetdiedtimes']=$row2['diedtimes'];
        $_SESSION['targetlastdied']=$row2['lastdied'];
        $_SESSION['targetcolor']=$row2['Color'];
        if($row2['SkillID']==19) $_SESSION['targetbody']=1;
      }
      if($row2['hp']==0 && !dark()){
        $deadsin+=1; //body count
        $_SESSION['deadsin']+=1; //body count
        if($row2['Color']!=''){
          if(strlen($listBodies)>0) $listBodies.=", ";
          if($row2['Color']>0) $color=" class='con".$row2['Color']."'";
          $listBodies.="<a".$color." href=fbmlprofile.php?id=".$row2['fid'].">".$row2['username']."</a>";
        }
      }else if($row2['alive']==0){
        $zedsin+=1; //zombie count
        $_SESSION['zedsin']+=1; //body count
        if($row2['Color']!=''){
          if(strlen($listZeds)>0) $listZeds.=", ";
          if($row2['Color']>0) $color=" class='con".$row2['Color']."'";
          $listZeds.="<a".$color." href=fbmlprofile.php?id=".$row2['fid'].">".$row2['username']."</a>";
          $peopleOpts.="<option value=".$row2['fid'];
          if($_POST['target']==$row2['fid']) $peopleOpts.=" SELECTED";
          $peopleOpts.=$color.'>'.$row2['username'];
          $_SESSION['zedopts'].="<option value=".$row2['fid'];
          if($_POST['target']==$row2['fid']) $_SESSION['zedopts'].=" SELECTED";
          $_SESSION['zedopts'].=$color.">".$row2['username'];
        }
      }else{ //everyone else
        if(strlen($listRoomies)>0) $listRoomies.=", ";
        if($row2['Color']!='') $color=" class='con".$row2['Color']."'";
        $listRoomies.="<a".$color." href=fbmlprofile.php?id=".$row2['fid'].">".$row2['username']."</a>";
        $peopleOpts.="<option value=".$row2['fid'];
        if($_POST['target']==$row2['fid']) $peopleOpts.=" SELECTED";
        $peopleOpts.=$color.">".$row2['username'];
        if($_SESSION['diagnosis']==1 && !dark()){
          $listRoomies.=" ";
          if(($row2['hp']!=50 && $row2['SkillID']=="") || ($row2['hp']!=60&&$row2['SkillID']==19)) $listRoomies.="<span class=trg>[".$row2['hp']."<sub>HP</sub>]</span>";
          else $listRoomies.="[".$row2['hp']."<sub>HP</sub>]";
        }
      }
    }
    if($row2['hp']>0){
      if($row2['alive']==0)
        $zeds[$row2['x']][$row2['y']]+=1; //zombies
      else if($row2['hp']<13)
        $dies[$row2['x']][$row2['y']]+=1; //dying
      else if($row2['hp']<25)
        $injs[$row2['x']][$row2['y']]+=1; //injured
      else
        $peds[$row2['x']][$row2['y']]+=1; //pedestrians
    }else{
      if($row2['alive']==0)
        $bods[$row2['x']][$row2['y']]+=1; //bodies
      else
        $revs[$row2['x']][$row2['y']]+=1; //reviving
    }
//-----------------------------------------------
//Room Friends
//-----------------------------------------------
    //if($row2['friend']==1 && $row2['hp']==0){
      $deadFriends="";
    //}else if($row2['friend']==1 && $row2['alive']==0){
      $zedFriends="";
    //}
  }

//    if($_SESSION['moved']==1)                          $_SESSION['action'].="<br>Moved "; else $_SESSION['action'].="<br>Stayed ";
//    if($_SESSION['inside']==1)                         $_SESSION['action'].="Inside "; else $_SESSION['action'].="Outside ";
//    if($_SESSION['otype'] == $_SESSION['btype'])       $_SESSION['action'].="Same "; else $_SESSION['action'].="Different ";
//    if($_SESSION['btype'] >7 && $_SESSION['btype']<13) $_SESSION['action'].="Large ";
//    if($_SESSION['building']==1)                       $_SESSION['action'].="Building."; else $_SESSION['action'].="Area.";

//-----------------------------------------------
//Body mechanics, Cleaning
//-----------------------------------------------

    if(substr($_SERVER['QUERY_STRING'],0,4)=='dump' && nearDeads($deadsin) && $_SESSION['alive']==1){
      $sql2="SELECT Fid FROM zombies.Users WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y']." AND inside=1 AND hp=0 ORDER BY last_access ASC LIMIT 1";
      $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
		while($row=mysql_fetch_array($result2)) $Fid=$row['Fid'];
      //Move self and body to nearest 34, if SESSION['bldg']>34 and SESSION['bldg']<42
      $sql2="UPDATE zombies.Users SET inside=0 WHERE Fid=".$Fid;
      $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
      $deadsin=$deadsin-1;
      apxp(-1,+1);
      $_SESSION['action']="You clear a body out of the building.";
	  qcache($_SESSION['fid'],-1,28,-1,$Fid,$_SESSION['x'],$_SESSION['y']);
    }else if(substr($_SERVER['QUERY_STRING'],0,4)=='dump' && $_SESSION['alive']==1){
      $_SESSION['action']="There are no bodies here.";
//Feeding Drag
    }else if(false && $_SESSION['alive']==0){
      $sql2="UPDATE zombies.Users SET inside=0 WHERE Fid=".$Fid;
      $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
      apxp(-1,+1);
      $_SESSION['action']="You drag ".showName($Fid)." out of the building.";
		qcache($_SESSION['fid'],-1,33,-1,$Fid,$_SESSION['x'],$_SESSION['y'],-1,2);
    }else if(substr($_SERVER['QUERY_STRING'],0,5)=='clean' && nearBlood()){
      ap(-1);
      $_SESSION['action']="You clean up the blood stains.";
    }else if(substr($_SERVER['QUERY_STRING'],0,5)=='clean'){
      ap(-1);
      $_SESSION['action']="There is no blood left to clear up.";
    }

?>