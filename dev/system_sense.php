<?php
//This File is for BODIES ONLY. To update Survivors or Zombies check out system_Actions(Move) and system_Inventory!!

//Map
//Get SQL stuff.
//if(strlen($row['OutSpray'])>0) die($row['OutSpray']." - ".$_SESSION['spray']);
$sql="SELECT Map.* FROM zombies.Map WHERE X BETWEEN ".($_SESSION['x']-(FLOOR($mapxsize/2)))." AND ".($_SESSION['x']+(FLOOR($mapxsize/2)))." AND Y BETWEEN ".($_SESSION['y']-(FLOOR($mapysize/2)))." AND ".($_SESSION['y']+(FLOOR($mapysize/2)));
$result=mysql_query($sql) or die("sql1".mysql_error());
while($row=mysql_fetch_array($result)){
  $x=$row['X'];
  $y=$row['Y'];
//if(strlen($row['OutSpray'])>0) die($row['OutSpray']." - ".$_SESSION['spray']);

//-----------------------------------------------
//Local Area Information
//-----------------------------------------------
  $bldgtype[$x][$y]=$row['BuildingType'];
  $bldgname[$x][$y]=$row['Name'];
  $bldgtile[$x][$y]=$row['TilePiece'];
  $bldgruin[$x][$y]=$row['Ruined'];
  $bldggeny[$x][$y]=$row['GasLevel'];

  $_SESSION['gen']=$bldggeny[$x][$y];
  $_SESSION['ruin']=$bldgruin[$x][$y];

//-----------------------------------------------
//Local Map Square Information
//-----------------------------------------------

  if($x==$_SESSION['x'] && $y==$_SESSION['y']){
    $_SESSION['cades']=$row['Barricade'];
    $_SESSION['ruinedat']=$row['RuinedAt'];
    $_SESSION['gengas']=$row['GasLevel'];
    $_SESSION['genned']=$row['Genned'];
    if($bldgtype[$x][$y]<8)$_SESSION['genned']=1; //Outside areas do not have 'out of use' messages
    $_SESSION['otype']=$_POST['btype']; //The building we came from, if any
    $_SESSION['btype']=$bldgtype[$x][$y]; //The building we are in now
    if($_SESSION['btype']>7) $_SESSION['building']=1; //There is a building here
    else $_SESSION['building']=0; //There is not a building here

//-----------------------------------------------
//Room Information
//-----------------------------------------------
//$_SESSION['action']=$_SESSION['inside'];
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
    //$bldgpeep[$x][$y]=$row[''];
  }//local square
  $listDecor="";
}//while

//-----------------------------------------------
//Room Group Objects
//-----------------------------------------------
if($_SERVER['PHP_SELF'] == '/zombie/fbmlsuburb.php' && $_SESSION['inside']==1){ $size=3; $inside=0; }
else if($_SERVER['PHP_SELF'] == '/zombie/fbmlsuburb.php'){ $size=2; $inside=0; }
else{ $size=1; $inside=$_SESSION['inside']; }

//if($_SESSION['class']!=0)
$ins=" AND inside=".$inside;

  $sql2="SELECT fid,x,y,alive,hp,username,infected,scanned, class, diedtimes, lastdied, Color FROM zombies.Users LEFT JOIN Contacts ON (Toid=fid AND Adder=".$_SESSION['fid'].") LEFT JOIN Ability ON (PlayerID=fid AND SkillID=19) WHERE fid!=".$_SESSION['fid']." AND DATE_ADD(last_access,INTERVAL 30 DAY)>NOW()".$ins." AND x BETWEEN ".($_SESSION['x']-$size)." AND ".($_SESSION['x']+$size)." AND y BETWEEN ".($_SESSION['y']-$size)." AND ".($_SESSION['y']+$size)." ORDER BY scanned DESC,hp DESC,last_access ASC";
  $result2=mysql_query($sql2) or die("sense2".mysql_error()." - ".$sql2);
  while($row2=mysql_fetch_array($result2)){
    if($row2['x']==$_SESSION['x'] && $row2['y']==$_SESSION['y']){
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
          $peopleOpts.=">".$row2['username'];
          $_SESSION['zedopts'].="<option value=".$row2['fid'];
          if($_POST['target']==$row2['fid']) $_SESSION['zedopts'].=" SELECTED";
          $_SESSION['zedopts'].=">".$row2['username'];
        }
      }else{ //everyone else
        if(strlen($listRoomies)>0) $listRoomies.=", ";
        if($row2['Color']!='') $color=" class='con".$row2['Color']."'";
        $listRoomies.="<a".$color." href=fbmlprofile.php?id=".$row2['fid'].">".$row2['username']."</a>";
        $peopleOpts.="<option value=".$row2['fid'];
        if($_POST['target']==$row2['fid']) $peopleOpts.=" SELECTED";
        $peopleOpts.=">".$row2['username'];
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
?>