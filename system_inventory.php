<?php
//Make sure to update weights here AND in system_weapons AND system_functions(getWeight)!!
//All weights are set to 2 by default, even if not set here!

//Unarmed Melee Options
  if($_SESSION['alive']==0){
    if($_SESSION['rend']==1) $dmg=3;
    else $dmg=2;
    if($_SESSION['mortis']==1) $_SESSION['weaponOpts'].="<option value=hands> claw (35%, ".$dmg." dam)</option>";
    else $_SESSION['weaponOpts'].="<option value=hands> claw (25%, ".$dmg." dam)</option>";
    if(wearingMask()){
      $_SESSION['weaponOpts'].="<option value=headbutt";
      if($_POST['weapon']=='headbutt') $_SESSION['weaponOpts'].=" SELECTED";
      if($_SESSION['mortis']==1) $_SESSION['weaponOpts'].="> headbutt (20%, 3 dam)</option>";
      else $_SESSION['weaponOpts'].="> headbutt (10%, 3 dam)</option>";
    }else{
      $_SESSION['weaponOpts'].="<option value=bite";
      if($_POST['weapon']=='bite') $_SESSION['weaponOpts'].=" SELECTED";
      if($_SESSION['mortis']==1) $_SESSION['weaponOpts'].="> bite (20%, 4 dam)</option>";
      else $_SESSION['weaponOpts'].="> bite (10%, 4 dam)</option>";
    //feeding drag?
    }
  }else{ //alive==1
    if($_SESSION['melee']==1) $_SESSION['weaponOpts'].="<option value=punch> punch (25%, 1 dam)</option>";
    else $_SESSION['weaponOpts'].="<option value=punch> punch (10%, 1 dam)</option>";
  }

//Items and weaponry
$sql="SELECT * FROM Inventory WHERE Number>0 AND PlayerID = ".$_SESSION['fid'];
$result=mysql_query($sql) or die(mysql_error());
if(mysql_num_rows($result)==0){
  $_SESSION['siteQueue'].="<div class=cl><p>You are carrying nothing.</p></div>";
}else{

while($row=mysql_fetch_array($result)){

$_SESSION['items'][$row['ObjectID']]=true;

switch($row['ObjectID']){
case 1:
$usables.="<div class='usables'><form action=index.php?use-h method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
$usables.="<input type=submit value='first-aid kit' class=m>";
if ($row['Number']>1) $usables.="(".$row['Number'].")";
if (strlen($peopleOpts)>0||$zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="&nbsp;on&nbsp;<select name=target><option>self";
if (strlen($peopleOpts)>0) $usables.=$peopleOpts;
if ($zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="<option value=z>a zombie</option>";
if (strlen($peopleOpts)>0||$zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="</select>";
$usables.="</form></div>";
$itemOpts.="<option value=1> first-aid kit";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 2:
$usables.="<div class='usables'><form action=fbmlsuburb.php method=get class=a>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." binoculars' class=m>";
else $usables.="<input type=submit value='binoculars' class=m>";
//$usables.="&nbsp;direction&nbsp;<select name=target>";
//$usables.="<option value=nw>NW</option>";
//$usables.="<option value=n>N</option>";
//$usables.="<option value=ne>NE</option>";
//$usables.="<option value=w>W</option>";
//$usables.="<option value=e>E</option>";
//$usables.="<option value=sw>SW</option>";
//$usables.="<option value=s>S</option>";
//$usables.="<option value=se>SE</option>";
//$usables.="</select>";
$usables.="</form></div>";
$itemOpts.="<option value=2> binoculars";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);
break;

case 3:
$usables.="<div class='usables'><form action=index.php?use-a method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." GPS units' class=m>&nbsp;[".$_SESSION['x'].",".$_SESSION['y']."]</form></div>";
else $usables.="<input type=submit value='GPS unit' class=m>&nbsp;[".$_SESSION['x'].",".$_SESSION['y']."]</form></div>";
$itemOpts.="<option value=3> GPS unit";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 4:
for($x=0;$x<=$row['number'];$x++){
$usables.="<div class='usables'><form action=index.php?use-B method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." radios' class=m> (".($row['Channel']/100)." MHz)<input type=hidden name=freq value=".$row['Channel']."></form></div>";
else $usables.="<input type=submit value=radio class=m> (".($row['Channel']/100)." MHz)<input type=hidden name=freq value=".$row['Channel']."></form></div>";
}
$itemOpts.="<option value='4-".$row['Channel']."'> radio (".($row['Channel']/100)." MHz)";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);
break;

case 5:
$usables.="<div class='usables'><form action=index.php?use-j method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input value='".$row['Number']." cellphones' class=m type=submit></form></div>";
else $usables.="<input value='cellphone' class=m type=submit></form></div>";
$itemOpts.="<option value=5> cellphone";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 6:
$usables.="<div class='usables'><form action=index.php?use-w method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." DNA scanners' class=m>";
else $usables.="<input type=submit value='DNA scanner' class=m>";
if(strlen($_SESSION['zedopts'])>0||$zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="&nbsp;on&nbsp;<select name=target>";
if(strlen($_SESSION['zedopts'])>0) $usables.=$_SESSION['zedopts'];
if ($zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="<option value=z>a zombie</option>";
if(strlen($_SESSION['zedopts'])>0||$zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="</select>";
$usables.="</form></div>";
$itemOpts.="<option value=6> DNA scanner";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);
break;

case 7:
$usables.="<div class='usables'><form action=index.php?use-A method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input value='".$row['Number']." portable generators' class=m type=submit></form></div>";
else $usables.="<input value='portable generator' class=m type=submit></form></div>";
$itemOpts.="<option value=7> portable generator";
$_SESSION['weight']=$_SESSION['weight']+(20*$row['Number']);
break;

case 8:
$usables.="<div class='usables'><form action=index.php?use-C method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input value='".$row['Number']." radio transceivers' class=m type=submit></form></div>";
else $usables.="<input value='radio transceiver' class=m type=submit></form></div>";
$itemOpts.="<option value=8> radio transceiver";
$_SESSION['weight']=$_SESSION['weight']+(20*$row['Number']);
break;

case 9:
$usables.="<div class='usables'><form action=index.php?use-z method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input value='".$row['Number']." ZomboCom syringes' class=m type=submit>";
else $usables.="<input value='ZomboCom syringe' class=m type=submit>";
if (strlen($_SESSION['zedopts'])>0||$zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.=" on <select name=target>";
if(strlen($_SESSION['zedopts'])>0) $usables.=$_SESSION['zedopts'];
if ($zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="<option value=z>a zombie</option>";
if(strlen($_SESSION['zedopts'])>0||$zeds[$_SESSION['x']][$_SESSION['y']]>0) $usables.="</select> (10 AP)";
$usables.="</form></div>";
$itemOpts.="<option value=9> ZomboCom syringe";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 10:
$usables.="<div class='usables'><form action=index.php?use-c method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input value='".$row['Number']." flare guns' class=m type=submit></form></div>";
else $usables.="<input value='flare gun' class=m type=submit></form></div>";
$itemOpts.="<option value=10> flare gun";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);

if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value='flare gun'";
  if($_POST['weapon']=='flare gun') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['range']) $_SESSION['weaponOpts'].="> flaregun (15%, 15 dam)</option>";
  else $_SESSION['weaponOpts'].="> flaregun (2.5%, 15 dam)</option>";
}
break;

case 11:
$usables.="<div class='usables'><form action=index.php?use-b method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." revolvers' class=m>";
else $usables.="<input type=submit value=revolver class=m> ";
if($row['Ammo']>0) $_SESSION['loadedrevolver']=1;
else $_SESSION['loadedrevolver']=0;
for($x=0;$x<$row['Ammo'];$x=$x+6){
  if($row['Ammo']-$x>6) $usables.="(6)";
  else $usables.="(".($row['Ammo']-$x).")";
}
for($x=0;$x<floor((($row['Number']*6)-$row['Ammo'])/6);$x++){
  $usables.="(0)";
}
$usables.="</form></div>";
$itemOpts.="<option value=11> revolver (".$row['Ammo'].")";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

if($_SESSION['alive']==1){
  if($row['Ammo']>0) $_SESSION['weaponOpts'].="<option value=revolver";
  if($_POST['weapon']=='revolver') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['advhand']) $_SESSION['weaponOpts'].="> revolver (65%, 5 dam)</option>";
  else if($_SESSION['handgun']) $_SESSION['weaponOpts'].="> revolver (55%, 5 dam)</option>";
  else if($_SESSION['range']) $_SESSION['weaponOpts'].="> revolver (30%, 5 dam)</option>";
  else $_SESSION['weaponOpts'].="> revolver (5%, 5 dam)</option>";
}
break;

case 12:
$usables.="<div class='usables'><form action=index.php?use-s method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." shotguns' class=m>";
else $usables.="<input type=submit value=shotgun class=m> ";
if($row['Ammo']>0) $_SESSION['loadedshotgun']=1;
else $_SESSION['loadedshotgun']=0;
for($x=0;$x<$row['Ammo'];$x=$x+2){
  if($row['Ammo']-$x>2) $usables.="(2)";
  else $usables.="(".($row['Ammo']-$x).")";
}
for($x=0;$x<floor((($row['Number']*2)-$row['Ammo'])/2);$x++){
  $usables.="(0)";
}
$usables.="</form></div>";
$itemOpts.="<option value=12> shotgun (".$row['Ammo'].")";
$_SESSION['weight']=$_SESSION['weight']+(6*$row['Number']);

if($_SESSION['alive']==1){
  if($row['Ammo']>0) $_SESSION['weaponOpts'].="<option value=shotgun";
  if($_POST['weapon']=='shotgun') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['advshot']) $_SESSION['weaponOpts'].="> shotgun (65%, 10 dam)</option>";
  else if($_SESSION['shotgun']) $_SESSION['weaponOpts'].="> shotgun (55%, 10 dam)</option>";
  else if($_SESSION['range']) $_SESSION['weaponOpts'].="> shotgun (30%, 10 dam)</option>";
  else $_SESSION['weaponOpts'].="> shotgun (5%, 10 dam)</option>";
}
break;

case 13:
$usables.="<div class='usables'><form action=index.php?use-k method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." revolver clips' class=m></form></div>";
else $usables.="<input type=submit value='revolver clip' class=m></form></div>";
$itemOpts.="<option value=13> revolver clip";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 14:
$usables.="<div class='usables'><form action=index.php?use-r method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." shotgun shells' class=m></form></div>";
else $usables.="<input type=submit value='shotgun shell' class=m></form></div>";
$itemOpts.="<option value=14> shotgun shell";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 15:
if(nearGenerator() && $_SESSION['gengas']<5){
  $usables.="<div class='usables'><form action=index.php?use-i method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." gas cans' class=m></form></div>";
  else $usables.="<input type=submit value='gas can' class=m></form></div>";
}else{
  $usables.="<div class='usables'><form action=index.php?use-i method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." gas cans' class=m></form></div>";
  else $usables.="<input type=submit value='gas can' class=m></form></div>";
}
$itemOpts.="<option value=15> gas can";
$_SESSION['weight']=$_SESSION['weight']+(10*$row['Number']);

if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value='gas can'";
  if($_POST['weapon']=='gas can') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['melee']) $_SESSION['weaponOpts'].="> gas can (25%, 1 dam)</option>";
  else $_SESSION['weaponOpts'].="> gas can (10%, 1 dam)</option>";
}
break;

case 16:
$usables.="<div class='usables'><form action=index.php?use-f method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." Kevlar vests' class=m></form></div>";
else $usables.="<input type=submit value='Kevlar vest' class=m></form></div>";
$itemOpts.="<option value=16> Kevlar vest";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 17:
$usables.="<div class='usables'><form action=index.php?use-J2 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." camcorders' class=m></form></div>";
else $usables.="<input type=submit value='camcorder' class=m></form></div>";
$itemOpts.="<option value=17> camcorder";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 18:
$usables.="<div class='usables'><form action=index.php?use-o method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." fire axes' class=m></form></div>";
else $usables.="<input type=submit value='fire axe' class=m></form></div>";
$itemOpts.="<option value=18> fire axe";
$_SESSION['weight']=$_SESSION['weight']+(6*$row['Number']);

if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value='fire axe'";
  if($_POST['weapon']=='fire axe') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['axe']) $_SESSION['weaponOpts'].="> fire axe (40%, 3 dam)</option>";
  else if($_SESSION['melee']) $_SESSION['weaponOpts'].="> fire axe (25%, 3 dam)</option>";
  else $_SESSION['weaponOpts'].="> fire axe (10%, 3 dam)</option>";
}
break;

case 19:
$usables.="<div class='usables'><form action=index.php?use-g method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." knives' class=m></form></div>";
else $usables.="<input type=submit value='knife' class=m></form></div>";
$itemOpts.="<option value=19> kitchen knife";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);

if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value=knife";
  if($_POST['weapon']=='knife') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['knife']) $_SESSION['weaponOpts'].="> knife (50%, 2 dam)</option>";
  else if($_SESSION['melee']) $_SESSION['weaponOpts'].="> knife (35%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> knife (20%, 2 dam)</option>";
}
break;

case 20:
if(nearCrate()){
  $usables.="<div class='usables'><form action=index.php?use-d method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." crowbars' class=m></form></div>";
  else $usables.="<input type=submit value='crowbar' class=m></form></div>";
}else{
  $usables.="<div class='usables'><form action=index.php?use-d method=post class=a>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." crowbars' class=m></form></div>";
  else $usables.="<input type=submit value='crowbar' class=m></form></div>";
}
$itemOpts.="<option value=20> crowbar";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value=crowbar";
if($_POST['weapon']=='crowbar') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> crowbar (15%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> crowbar (5%, 2 dam)</option>";
break;

case 21:
$usables.="<div class='usables'><form action=index.php?use-e method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." baseball bats' class=m></form></div>";
else $usables.="<input type=submit value='baseball bat' class=m></form></div>";
$itemOpts.="<option value=21> baseball bat";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);

$_SESSION['weaponOpts'].="<option value='baseball bat'";
if($_POST['weapon']=='baseball bat') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> baseball bat (25%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> baseball bat (10%, 2 dam)</option>";
break;

case 22:
$usables.="<div class='usables'><form action=index.php?use-D4 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." ski poles' class=m></form></div>";
else $usables.="<input type=submit value='ski pole' class=m></form></div>";
$itemOpts.="<option value=22> ski pole";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='ski pole'";
if($_POST['weapon']=='ski pole') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> ski pole (25%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> ski pole (10%, 2 dam)</option>";
break;

case 23:
$usables.="<div class='usables'><form action=index.php?use-D5 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." tennis rackets' class=m></form></div>";
else $usables.="<input type=submit value='tennis racket' class=m></form></div>";
$itemOpts.="<option value=23> tennis racket";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='tennis racket'";
if($_POST['weapon']=='tennis racket') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> tennis racket (25%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> tennis racket (10%, 2 dam)</option>";
break;

case 24:
if(cadeLevelUnder(1) && $_SESSION['inside']==1){
  $usables.="<div class='usables'><form action=index.php?use-p method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." lead pipes' class=m></form></div>";
  else $usables.="<input type=submit value='lead pipe' class=m></form></div>";
}else{
  $usables.="<div class='usables'><form action=index.php?use-p method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." lead pipes' class=m></form></div>";
  else $usables.="<input type=submit value='lead pipe' class=m></form></div>";
}
$itemOpts.="<option value=24> lead pipe";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='lead pipe'";
if($_POST['weapon']=='lead pipe') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> lead pipe (25%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> lead pipe (10%, 2 dam)</option>";
break;

case 25:
$usables.="<div class='usables'><form action=index.php?use-D2 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." cricket bats' class=m></form></div>";
else $usables.="<input type=submit value='cricket bat' class=m></form></div>";
$itemOpts.="<option value=25> cricket bat";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='cricket bat'";
if($_POST['weapon']=='cricket bat') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> cricket bat (25%, 3 dam)</option>";
  else $_SESSION['weaponOpts'].="> cricket bat (10%, 3 dam)</option>";
break;

case 26:
$usables.="<div class='usables'><form action=index.php?use-D3 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." fencing foils' class=m></form></div>";
else $usables.="<input type=submit value='fencing foil' class=m></form></div>";
$itemOpts.="<option value=26> fencing foil";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='fencing foil'";
if($_POST['weapon']=='fencing foil') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> fencing foil (25%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].=">fencing foil (10%, 2 dam)</option>";
break;

case 27:
$usables.="<div class='usables'><form action=index.php?use-D7 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." golf clubs' class=m></form></div>";
else $usables.="<input type=submit value='golf club' class=m></form></div>";
$itemOpts.="<option value=27> golf club";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='golf club'";
if($_POST['weapon']=='golf club') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> golf club (25%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> golf club (10%, 2 dam)</option>";
break;

case 28:
$usables.="<div class='usables'><form action=index.php?use-D6 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." hockey sticks' class=m></form></div>";
else $usables.="<input type=submit value='hockey stick' class=m></form></div>";
$itemOpts.="<option value=28> hockey stick";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='hockey stick'";
if($_POST['weapon']=='hockey stick') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> hockey stick (25%, 3 dam)</option>";
  else $_SESSION['weaponOpts'].="> hockey stick (10%, 3 dam)</option>";
break;

case 29:
$usables.="<div class='usables'><form action=index.php?use-D1 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." pool cues' class=m></form></div>";
else $usables.="<input type=submit value='pool cue' class=m></form></div>";
$itemOpts.="<option value=29> pool cue";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);

$_SESSION['weaponOpts'].="<option value='pool cue'";
if($_POST['weapon']=='pool cue') $_SESSION['weaponOpts'].=" SELECTED";
if($_SESSION['melee']) $_SESSION['weaponOpts'].="> pool cue (40%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> pool cue (25%, 2 dam)</option>";
break;

case 30:
$usables.="<div class='usables'><form action=index.php?use-m method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." crucifixes' class=m></form></div>";
else $usables.="<input type=submit value='crucifix' class=m></form></div>";
$itemOpts.="<option value=30> crucifix";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 31:
$usables.="<div class='usables'><form action=index.php?use-l method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." books' class=m></form></div>";
else $usables.="<input type=submit value='book' class=m></form></div>";
$itemOpts.="<option value=31> book";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 32:
$usables.="<div class='usables'><form action=index.php?use-y method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." poetry books' class=m></form></div>";
else $usables.="<input type=submit value='poetry book' class=m></form></div>";
$itemOpts.="<option value=32> poetry book";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 33:
$usables.="<div class='usables'><form action=index.php?use-n method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." newspapers' class=m></form></div>";
else $usables.="<input type=submit value='newspaper' class=m></form></div>";
$itemOpts.="<option value=33> newspaper";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);

$_SESSION['weaponOpts'].="<option value='newspaper'";
if($_POST['weapon']=='newspaper') $_SESSION['weaponOpts'].=" SELECTED";
$_SESSION['weaponOpts'].="> newspaper (100%, 0 dam)</option>";
break;

case 34:
$usables.="<div class='usables'><form action=index.php?use-t method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." bottles of beer' class=m></form></div>";
else $usables.="<input type=submit value='bottle of beer' class=m></form></div>";
$itemOpts.="<option value=34> bottle of beer";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);

if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value='beer bottle'";
  if($_POST['weapon']=='beer bottle') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['melee']) $_SESSION['weaponOpts'].="> beer bottle (25%, 3 dam)</option>";
  else $_SESSION['weaponOpts'].="> beer bottle (10%, 3 dam)</option>";
}
break;

case 35:
$usables.="<div class='usables'><form action=index.php?use-u method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." bottles of wine' class=m></form></div>";
else $usables.="<input type=submit value='bottle of wine' class=m></form></div>";
$itemOpts.="<option value=35> bottle of wine";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);

if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value='wine bottle'";
  if($_POST['weapon']=='wine bottle') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['melee']) $_SESSION['weaponOpts'].="> wine bottle (25%, 3 dam)</option>";
  else $_SESSION['weaponOpts'].="> wine bottle (10%, 3 dam)</option>";
}
break;

case 36:
$usables.="<div class='usables'><form action=index.php?use-x method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." spray cans' class=m> (".$row['Ammo'].")</form></div>";
else $usables.="<input type=submit value='spray can' class=m> (".$row['Ammo'].")</form></div>";
$itemOpts.="<option value=36> spray can";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
$_SESSION['spraycans']=$row['Number'];
$_SESSION['spraypaint']=$row['Ammo'];
break;

case 37:
if(nearChains()){
  $usables.="<div class='usables'><form action=index.php?use-q method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." wirecutters' class=m></form></div>";
  else $usables.="<input type=submit value='wirecutter' class=m></form></div>";
}else{
  $usables.="<div class='usables'><form action=index.php?use-q method=post class=a>";
  if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." wirecutters' class=m></form></div>";
  else $usables.="<input type=submit value='wirecutter' class=m></form></div>";
}
$itemOpts.="<option value=37> wirecutter";
$_SESSION['weight']=$_SESSION['weight']+(4*$row['Number']);
break;

case 38:
$usables.="<div class='usables'><form action=index.php?use-J1 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." toolboxes' class=m></form></div>";
else $usables.="<input type=submit value=toolbox class=m></form></div>";
$itemOpts.="<option value=38> toolbox";
$_SESSION['weight']=$_SESSION['weight']+(16*$row['Number']);
if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value=toolbox";
  if($_POST['weapon']=='toolbox') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['melee']) $_SESSION['weaponOpts'].="> toolbox (25%, 2 dam)</option>";
  else $_SESSION['weaponOpts'].="> toolbox (10%, 2 dam)</option>";
}
break;

case 39:
case 40:
case 41:
case 42:
case 43:
case 44:
case 45:
if($row['Number']>1) $name=nameItem($row['ObjectID'],$row['Channel'],1);
else $name=nameItem($row['ObjectID'],$row['Channel']);
$usables.="<div class='usables'><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." ".$name."' class=m></form></div>";
else $usables.="<input type=submit value='".$name."' class=m></form></div>";
$itemOpts.="<option value=".$row['ObjectID']."-".$row['Channel']."> ".$name;
$_SESSION['weight']=$_SESSION['weight']+(20*$row['Number']);
break;

case 46:
$usables.="<div class='usables'><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." skulls' class=m></form></div>";
else $usables.="<input type=submit value='skull' class=m></form></div>";
$itemOpts.="<option value=46> skull";
$_SESSION['weight']=$_SESSION['weight']+(6*$row['Number']);
break;

case 47:
$usables.="<div class='usables'><form action=index.php?use-G2 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." red Christmas lights' class=m></form></div>";
else $usables.="<input type=submit value='red Christmas light' class=m></form></div>";
$itemOpts.="<option value=47> red Christmas light";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 48:
$usables.="<div class='usables'><form action=index.php?use-G3 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." green Christmas lights' class=m></form></div>";
else $usables.="<input type=submit value='green Christmas light' class=m></form></div>";
$itemOpts.="<option value=48> red Christmas light";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 49:
$usables.="<div class='usables'><form action=index.php?use-G4 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." white Christmas lights' class=m></form></div>";
else $usables.="<input type=submit value='white Christmas light' class=m></form></div>";
$itemOpts.="<option value=49> red Christmas light";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 50:
$usables.="<div class='usables'><form action=index.php?use-G6 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." stale candies' class=m></form></div>";
else $usables.="<input type=submit value='stale candy' class=m></form></div>";
$itemOpts.="<option value=46> stale candy";
$_SESSION['weight']=$_SESSION['weight']+0;
break;

case 51:
$usables.="<div class='usables'><form action=index.php?use-G5 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." fir trees' class=m></form></div>";
else $usables.="<input type=submit value='fir tree' class=m></form></div>";
$itemOpts.="<option value=51> fir tree";
$_SESSION['weight']=$_SESSION['weight']+(20*$row['Number']);
break;

case 52:
$usables.="<div class='usables'><form action=index.php?use-G1 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." plastic trees' class=m></form></div>";
else $usables.="<input type=submit value='plastic tree' class=m></form></div>";
$itemOpts.="<option value=52> plastic tree";
$_SESSION['weight']=$_SESSION['weight']+(20*$row['Number']);
break;

case 53:
$usables.="<div class='usables'><form action=index.php?use-G8 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." pumpkins' class=m></form></div>";
else $usables.="<input type=submit value='pumpkin' class=m></form></div>";
$itemOpts.="<option value=53> pumpkin";
$_SESSION['weight']=$_SESSION['weight']+(20*$row['Number']);
break;


case 54:
$usables.="<div class='usables'><form action=index.php?use-G7 method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." tinsel strands' class=m></form></div>";
else $usables.="<input type=submit value='tinsel strand' class=m></form></div>";
$itemOpts.="<option value=53> tinsel strand";
$_SESSION['weight']=$_SESSION['weight']+(20*$row['Number']);
break;

case 101:
$usables.="<div class='usables'><form action=index.php?use-Z method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." brains' class=m></form></div>";
else $usables.="<input type=submit value=brain class=m></form></div>";

$zusables.="<div class='usables'><form action=index.php?use-Z method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $zusables.="<input type=submit value='".$row['Number']." brains' class=m></form></div>";
else $zusables.="<input type=submit value=brain class=m></form></div>";

$itemOpts.="<option value=101> brain";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 102:
$usables.="<div class='usables'><form action=index.php?use-S method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." shovels' class=m></form></div>";
else $usables.="<input type=submit value='shovel' class=m></form></div>";
$itemOpts.="<option value=102> shovel";
$_SESSION['weight']=$_SESSION['weight']+(6*$row['Number']);

if($_SESSION['alive']==1){
  $_SESSION['weaponOpts'].="<option value='wine bottle'";
  if($_POST['weapon']=='wine bottle') $_SESSION['weaponOpts'].=" SELECTED";
  if($_SESSION['melee']) $_SESSION['weaponOpts'].="> wine bottle (25%, 3 dam)</option>";
  else $_SESSION['weaponOpts'].="> wine bottle (10%, 3 dam)</option>";
}
break;

case 103:
$usables.="<div class='usables'><form action=index.php?use-E method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." energy drinks' class=m></form></div>";
else $usables.="<input type=submit value='energy drink' class=m></form></div>";
$itemOpts.="<option value=103> energy drink";
$_SESSION['weight']=$_SESSION['weight']+(2*$row['Number']);
break;

case 200:
$usables.="<div class='usables'><form action=index.php?use-K method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'>";
if($row['Number']>1) $usables.="<input type=submit value='".$row['Number']." coins' class=m></form></div>";
else $usables.="<input type=submit value=coin class=m></form></div>";
//$itemOpts.="<option value=200> coin"; //can't drop it - commented out 12/08/10
$_SESSION['Coins']=$row['Number'];
break;

}//end switch

/*
I	Museum Piece (in general) 	Decorative Items
IXX, XX is a number	Certain Museum Piece, (for example, I24 is a European Painting) 	Decorative Items 

  giveItem(39); //Painting, 
  giveItem(40); //Glass Piece
  giveItem(41); //Sculpture, 
  giveItem(42); //Skeleton, 
  giveItem(43); //Statue, 
  giveItem(44); //Stuffed Animal, 
  giveItem(45); //Tapestry, 

  giveItem(46); //Plastic Christmas Tree, G1
  giveItem(47); //Red Christmas Lights, G2
  giveItem(48); //Green Christmas Lights, G3
  giveItem(49); //White Christmas Lights, G4
  giveItem(50); //Dead Fir Tree, G5
  giveItem(51); //Stale Candy, G6 (one at a time)
$_SESSION['weight']=$_SESSION['weight']+0;
  giveItem(52); //Pumpkins 
$_SESSION['weight']=$_SESSION['weight']+20;

//"There's nothing to plug them into, out here."
//"There are already enough lights of that colour, here."
//"You drape the lights over the tree and plug them in."

//"A recently-cut fir tree has been propped up in a crude stand, decorated with red and white lights."
//Green Christmas lights decorate the room.
//Christmas lights decorate the room, but the building has no power

//"Lights are on inside, and [colour of lights] Christmas lights edge the windows".

//"You smash at the lights. A bulb pops."
//"You smash at the lights, destroying them".

*/

//if(substr($usables,-4)!="<br>")
$usables.="\n";

}//end while

if(strlen($usables)>0) $_SESSION['siteQueue'].="<div class=cl><p>Inventory (click to use):</p></div>".$usables;

//if(strlen($unusables)>0) $_SESSION['siteQueue'].="<div class=cl><p>Other Inventory:</p></div>".$unusables;

$_SESSION['siteQueue'].="<div class=cl><p>You are ".$_SESSION['weight']."% encumbered.</p></div>";

  if($_SESSION['alive']==0){
    $_SESSION['siteQueue']="<div class=cl><p>As a zombie, you are unable to use the objects you are carrying.</p></div>";
  } //alive==1
} //carrying anything?

//GM
  if($_SESSION['class']==0){
      $_SESSION['weaponOpts'].="<option value=pnw> push northwest</option>";
      $_SESSION['weaponOpts'].="<option value=pn> push north</option>";
      $_SESSION['weaponOpts'].="<option value=pne> push northeast</option>";
      $_SESSION['weaponOpts'].="<option value=pw> push west</option>";
      $_SESSION['weaponOpts'].="<option value=pe> push east</option>";
      $_SESSION['weaponOpts'].="<option value=psw> push southwest</option>";
      $_SESSION['weaponOpts'].="<option value=ps> push south</option>";
      $_SESSION['weaponOpts'].="<option value=pse> push southeast</option>";
      if($_SESSION['inside']==1) $_SESSION['weaponOpts'].="<option value=po> push outside</option>";
      else if(notNearBuilding()==false) $_SESSION['weaponOpts'].="<option value=pi> push inside</option>";
      $_SESSION['weaponOpts'].="<option value=p1> push to Burnside Bridge</option>";
      $_SESSION['weaponOpts'].="<option value=p2> push to limbo</option>";
  }

?>