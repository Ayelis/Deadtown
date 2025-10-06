<?php

require('system_sessionstart.php');

require_once('facebook_config.php'); // Initialize API keys, require remote login
require('system_init.php'); // Initialize SQL access
require('system_globals.php'); // Include global variables (permissions, delimiters, etc)
if ($cookie) {
$_SESSION['fid']=$cookie['uid'];
}

//========================
// Initialize Account
//========================
if(!is_numeric($_POST['class']) && strlen($_POST['newusername'])>0){
  $error="Error: You must choose a character class.";
}else if(is_numeric($_POST['class']) && strlen($_POST['newusername'])<1){
  $error="Error: Must specify a character name!";
}

/*
$field_array = array('uid','first_name','last_name','locale','sex','profile_url');
$target=$_SESSION['fid'];
$info = $facebook->api_client->users_getInfo($target,$field_array);
$_SESSION['locale']=$info[0]['locale'];
$_SESSION['gender']=$info[0]['sex'];
$_SESSION['url']=$info[0]['profile_url'];
*/

if(checkName($_POST['newusername'])) $error="Error: Sorry, but a player called '".$_POST['newusername']."' already exists.";

if($_POST['city']>0 && $error==""){ //create
  $username=mysql_real_escape_string($_POST['newusername']);
  $class=$_POST['class'];
  $alive=1;
  $inside=1;
    $diedtimes=0;
    $firstdied="''";
  switch($class){
  case 20: //zombies
  case 21:
  case 22:
  case 23:
  case 24:
  case 26:
    $alive=0; //indicator to start zombified
    $inside=0; //indicator to start outside
    $btype=((rand()%42)+8);
    $diedtimes=1;
    $firstdied="'0000-00-00 00:00:00'";
    break;
  case 25: //test subject
    $alive=0; //indicator to start zombified
    $inside=0; //indicator to start outside
    $btype=30; //start near own building
    break;
  case 3: //lab tech
  case 4: //doctor
  case 5: //law officer
  case 6: //firefighter
    $btype=27+$class; //start in own building
    break;
  case 7://consumer
    $btype=((rand()%19)+14); //start near/in something that's not big
  default://1 private, 2 medic, 8 scout, 10 punk, 11 convict
    $inside=0; //indicator to start outside
    $btype=((rand()%19)+14); //start near/in something that's not big
  }

//Survivors; repaired, <VSB++
//Powered: Medics, NT, Doctors, Police, Firemen, Consumers
  $sql="SELECT x,y FROM zombies.Map WHERE x BETWEEN 40 AND 59 AND y BETWEEN 40 AND 59 AND buildingType=".$btype." AND Barricade<11 ORDER BY Barricade, GenLevel DESC LIMIT 1";

  //While the app is very new;
  //$sql="SELECT x,y FROM zombies.Users WHERE alive=".$alive." AND inside=".$alive." ORDER BY rand() LIMIT 1";

  $result = mysql_query($sql) or die(mysql_error());
  while($row = mysql_fetch_array($result)){
    $x=$row['x'];
    $y=$row['y'];
  }
  if(!is_numeric($x)){ //no such buildings/users exist? start random location
    $inside=0;
//    $x=(rand()%99);
//    $y=(rand()%99);
    $random=1;
  }

//While the app is new;
    $x=(rand()%9)+40;
    $y=(rand()%9)+50;

  $sql="INSERT INTO zombies.Users (fid,class,username,registration_date,last_access,name,url,gender,inside,alive,diedtimes,firstdied, locale, livingdesc, deaddesc, x, y) VALUES (".$_SESSION['fid'].",".$class.",'".$username."',NOW(),NOW(),'".$_SESSION['name']."','".$_SESSION['url']."','".$_SESSION['gender']."', ".$inside.", ".$alive.", ".$diedtimes.", ".$firstdied.",'".$_SESSION['locale']."','A non-descript survivor.','A non-descript zombie.', ".$x.", ".$y.")";
  $result=mysql_query($sql) or die("newuser:".mysql_error()." - ".$sql);

$_SESSION['name']=$username;

$burb=nameSuburb($x,$y);
$bldg=nameBuilding($x,$y);
$wepn=nameWeapon($fid);

if($class>19){
	qcache(0,"Your eyes flick open, first one and then the other, staring blankly along the cold ground. Memories of sirens echo in your ears for a moment, and fade into strange and distant murmurs.<br>Unsteadily, and on awkwardly angled limbs, you rise to your feet.",1,-1,$_SESSION['fid']);
}
Switch ($class){
case 1: //Private - range training, a pistol and spare ammo.
  giveItem(11,6); //pistol
  giveItem(13); //pistol clip
  giveAbility(1); //range training
qcache(0,"As a soldier stationed at an army base when the quarantine laws came into effect, you've been sent in on a general reconnaissance and patrol mission. You've been airdropped into the ".$burb." area of Portland, with orders to cooperate with other military personnel to protect any surviving civilians in the area.",1,-1,$_SESSION['fid']);
  break;
case 2: //Medic - first-aid training, a FAK and a pistol.
  giveItem(1); //FAK
  giveItem(11,6); //pistol
  giveAbility(13); //first aid
qcache(0,"As a medic stationed at an army base when the quarantine laws came into effect, you've been airdropped into the deserted city to back up the military evacuation effort, and to assist civilian survivors. After walking through the empty streets of the ".$burb." area of Portland for a while, you come across a hospital whose lights seem to be on.",1,-1,$_SESSION['fid']);
  break;
case 8: //Scout - parkour, a flare gun and binoculars.
  giveItem(2); //binoculars
  giveItem(10); //flare gun
  giveAbility(9); //parkour
qcache(0,"As a soldier stationed at an army base when the quarantine laws came into effect, you've been airdropped into the deserted city of Portland to scout ahead of the other military units, and to check the abandoned buildings for survivors and salvageable equipment.",1,-1,$_SESSION['fid']);
  break;
case 3: //Lab Tech - DNA Extractor, and Lab Recognition.
  giveItem(6); //DNA Extractor
  giveAbility(10); //Lab Recognition
qcache(0,"You'd been working for ZomboCom for a few months, before the disturbances began and the government quarantined the city. Several ZomboCom labs were kept open under military guard during the evacuation, including the building you've been working in.<br>The decision was eventually made to relocate research operations to outside the quarantine zone. You remained in your building during the first weeks of evacuation, as part of the skeleton staff, but the military trucks eventually stopped coming to the ".$burb." area of Portland. The last memo from ZomboCom headquarters said that all remaining staff were expected to monitor the situation from the inside of the quarantine zone until further notice.",1,-1,$_SESSION['fid']);
  break;
case 4: //Doctor - Diagnosis, 2 FAKs
  giveItem(1); //FAK
  giveItem(1); //FAK
  giveAbility(15); //diagnosis
  if($random==1)
qcache(0,"You'd been working at a nearby hospital in the ".$burb." area of Portland during the quarantine, treating some of the victims of the recent spate of violent assaults, but dealing with the injuries of panic and hysteria as much as anything else.<br>The hospitals were closed down during the very final stages of the quarantine operation, and whether you missed the final evacuation truck or it simply didn't arrive, you ended up stuck here. You've been treating the survivors who've passed through, working with backup generators when the power went, but with the situation getting worse on the streets, you begin to wonder if you'd be better off elsewhere.",1,-1,$_SESSION['fid']);
  else
qcache(0,"You'd been working at ".$bldg." in the ".$burb." area of Portland during the quarantine, treating some of the victims of the recent spate of violent assaults, but dealing with the injuries of panic and hysteria as much as anything else.<br>The hospitals were closed down during the very final stages of the quarantine operation, and whether you missed the final evacuation truck or it simply didn't arrive, you ended up stuck here. You've been treating the survivors who've passed through, working with backup generators when the power went, but with the situation getting worse on the streets, you begin to wonder if you'd be better off elsewhere.",1,-1,$_SESSION['fid']);
  break;
case 9: //Engineer
  giveItem(20); //Crowbar
  giveItem(3); //GPS
  giveAbility(20); //construction
qcache(0,"You'd been working for the city and county of Portland before the disturbances began and the government quarantined the city. Since then it seems the repair work has never ended. Now, preparing for unforseen consequences, and armed with your faithful board-breaking crowbar, you take to the ventilation shafts and catwalks of the ".$burb." area of the city.",1,-1,$_SESSION['fid']);
  break;
case 5: //Law Officer - handgun training, a pistol, kevlar and a radio.
  giveItem(3); //kevlar
  giveItem(4); //Radio
  giveItem(11,6); //pistol
  giveAbility(1); //range training
  if($random==1) 
qcache(0,"You're a police officer from the Portland Police Bureau in the ".$burb." area of Portland, and were drafted in along with the rest of your unit to help with the military-led evacuation of the city. You've remained stationed here since the quarantine came into effect, helping defend the building from outside forces and patrolling the surrounding streets.",1,-1,$_SESSION['fid']);
  else
qcache(0,"You're a police officer from the from the ".$bldg." department in the ".$burb." area of Portland, and were drafted in along with the rest of your unit to help with the military-led evacuation of the city. You've remained stationed here since the quarantine came into effect, helping defend the building from outside forces and patrolling the surrounding streets.",1,-1,$_SESSION['fid']);
  break;
case 6: //Firefighter - fire axe, a radio and axe training.
  giveItem(4); //Radio (26.51 MHz)
  giveItem(20); //Fire Axe
  giveAbility(8); //axe training
qcache(0,"During the chaos of the quarantine, a number of fires had broken out in the city - you and the other members of your crew were working around the clock in the ".$burb." area of Portland to control the situation.<br>You were due to take one of the final evacuation trucks out of the city, but it never reached ".$bldg.", and you've been holed up here ever since.",1,-1,$_SESSION['fid']);
  break;
case 7: //Consumer - store recognition, a random weapon and phone.
  giveItem(5); //phone
  giveItem(); //random weapon
  giveAbility(16); //shopping
qcache(0,"You were among the last to be evacuated from the city. Following the government broadcasts to the letter, you sat through the first week of quarantine at home, your doors and windows locked and sealed with duct tape. You were eventually collected by a military troop transport, along with your neighbours.<br>But you didn't make it out of the city - the truck met gunfire in the ".$burb." area of Portland, and became trapped in the wreckage of the roads; your military escorts rushed you to the safety of a nearby building, but they haven't come back, and the gunfire died down a while ago. With only your phone and the ".$wepn." that you grabbed when you left your house, you prepare to take a look outside.",1,-1,$_SESSION['fid']);
  break;
case 10: //Punk
  giveItem(21); //bat
  giveItem(36,3); //spray
  giveAbility(18); //tagging
qcache(0,"Life on the streets ain't gettin' any easier. Nowadays, it seems the rival gangs in the ".$burb." area of Portland are gettin' uglier and uglier, and they all want a piece of your turf. No worries. You've got your trusty aluminum slugger at your side.",1,-1,$_SESSION['fid']);
  break;
case 11: //Convict
qcache(0,"This morning you awoke in your cell; the same cell you'd been waking up in for years. But unlike any other, this morning you awoke to hear sirens and gunfire coming from outside the building. Soon after you'd been so rudely awakened, but before you could get in your usual fifty reps on the quarter ton, the red emergency light went off and the doors to all the prison cells in your cell block sprung open. Keeping an eye out for the warden, you cautiously make your way out of the prison and onto the streets of the ".$burb." area of Portland. Grabbing a pipe from some nearby fencing, you ready yourself for what is to come.",1,-1,$_SESSION['fid']);
case 26: //Zombie Convict
  giveItem(24); //lead pipe
  giveAbility(19); //body-building
  break;
case 20: //Corpse - Rigor
  giveAbility(30); //vigour mortis
  break;
case 21: //Meat - Gait
  giveAbility(40); //lurching gait
  break;
case 22: //Scavenger - Digest
  giveAbility(27); //digestion
  break;
case 23: //Rotter - Rot
  giveAbility(42); //brain rot
  break;
case 24: //Hunter - Scent
  giveAbility(23); //scent fear
  break;
default: //Test Subject - Memories
qcache(0,"Your eyes flick open, first one and then the other, staring blankly along the cold ground. Memories of sirens echo in your ears for a moment, and you recall something about a quarantine on your hometown of Portland.<br>Unsteadily, and on awkwardly angled limbs, you rise to your feet in front of a familiar-looking building in the ".$burb." area.",1,-1,$_SESSION['fid']);
  giveAbility(35); //memories of life
  break;
} //End Switch

if($alive==1)
qcache(0,"&",1,-1,$_SESSION['fid']);
else
qcache(0,"%",1,-1,$_SESSION['fid']);

} //End Create

?>
