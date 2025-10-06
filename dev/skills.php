<?php

require_once('facebook.php'); // Initialize Facebook API functions and variables
require_once('facebook_config.php'); // Initialize API keys, require remote login
require('system_init.php'); // Initialize SQL access
require('system_skills.php'); // Function to get skill list

if(!is_numeric($_SESSION['fid']))
  die("No such user.");

$Fid=$_SESSION['fid'];

getSkills($Fid); // Acquire user skills

$sql="SELECT * FROM Users WHERE Fid=".$Fid;
$result=mysql_query($sql) or die(mysql_error());
if(mysql_num_rows($result)<1) die("No such user.");

while($row=mysql_fetch_array($result)){
  $Name=$row['username'];
  $Realname=$row['name'];
  $Url=$row['url'];
  $Level=$row['level'];
  $Xp=$row['xp'];
  $Group=$row['clan'];
  $Joined=$row['registration_date'];

  $Clothes=$row['wearing'];

  switch($row['alive']){
  case 1:
    $Descript=$row['livingdesc'];
  default:
    $Descript=$row['deaddesc'];
  }
  switch($row['class']){
  case 0:
    $Class="Moderator";
  break;
  case 1:
  case 2:
  case 3:
    $Class="Military";
  break;
  case 4:
  case 5:
    $Class="Scientist";
  break;
  default:
    $Class="Civilian";
  }
}

echo "<!DOCTYPE HTML PUBLIC '-//W3C//DTD HTML 4.01 Transitional//EN'>";
echo "<html><head><title>DeadLand - Skills Tree</title><link rel=stylesheet href='zombie.css'>";
echo "</head><body bgcolor='#3b5998'>";
echo "<h1>Skills Tree</h1>";
if($Xp>0) echo "<p>You currently have $Xp Experience Points to spend, $Name.</p>";

$costg[1]=0; //moderator //costs are recalculated below
$costc[1]=100; //civilian
$costs[1]=150; //scientist
$costm[1]=75; //military
$x[1]="Basic Firearms Training";
$y[1]=" (Player gets +25% to hit with all firearms attacks.)";
$z[1]="range";
	$x[2]="Pistol Training";
	$y[2]=" (An extra +25% to hit with a pistol.)";
	$z[2]="handgun";
	$x[3]="Advanced Pistol Training";
	$y[3]=" (An extra +10% to hit.)";
	$z[3]="advhand";
	$x[4]="Shotgun Training";
	$y[4]=" (An extra +25% to hit with a shotgun.)";
	$z[4]="shotgun";
	$x[5]="Advanced Shotgun Training";
	$y[5]=" (An extra +10% to hit.)";
	$z[5]="advshot";
$x[6]="Hand-to-Hand Combat";
$y[6]=" (+15% to melee attacks.)";
$z[6]="melee";
	$x[7]="Knife Combat";
	$y[7]=" (An extra +15% when attacking with a knife.)</ul>";
	$z[7]="knife";
	$x[8]="Axe Proficiency";
	$y[8]=" (An extra +15% when attacking with an axe.)</ul>";
	$z[8]="axe";
$x[9]="Parkour";
$y[9]=" (Can move between adjacent buildings without stepping outside.)</ul>";
$z[9]="parkour";

$costg[10]=0; //moderator //costs are recalculated below
$costc[10]=150; //civilian
$costs[10]=75; //scientist
$costm[10]=100; //military
$x[10]="ZomboCom Employment";
$y[10]=" (Player is able to operate DNA Extractors, and can identify ZomboCom offices from the street.)";
$z[10]="zombocom";
	$x[11]="Lab Experience";
	$y[11]=" (Can recognize and operate basic-level ZomboCom equipment.)";
	$z[11]="zombolab";
		$x[12]="ZomboCom Access";
		$y[12]=" (Player can access terminals in powered ZC buildings, allowing map scans and syringe manufacture.)</ul>";
		$z[12]="zombonet";
$x[13]="First Aid";
$y[13]=" (Player is able to heal an extra 5HP when using a first-aid kit.)";
$z[13]="firstaid";
	$x[14]="Surgery";
	$y[14]=" (Player can heal a further 5HP if working in a hospital with power.)</ul>";
	$z[14]="surgery";
$x[15]="Diagnosis";
$y[15]=" (The HP values of nearby survivors are displayed next to their name.)</ul>";
$z[15]="diagnosis";

$costg[16]=100; //moderator //costs are recalculated below
$costc[16]=100; //civilian
$costs[16]=100; //scientist
$costm[16]=100; //military
$x[16]="Shopping";
$y[16]=" (Player may choose which stores to loot, when searching a mall.)";
$z[16]="shopping";
	$x[17]="Bargain Hunting";
	$y[17]=" (Player is 25% more likely to find something when searching a mall.)</ul>";
	$z[17]="bargains";
$x[18]="Body Building";
$y[18]=" (Player has a maximum of 60 Hit Points instead of 50.)</ul>";
$z[18]="body";
$x[19]="Tagging";
$y[19]=" (Player's spraycans last longer. XP bonuses are awarded for tagging certain buildings.)</ul>";
$z[19]="tagging";
$x[20]="Construction";
$y[20]=" (Player is able to build barricades, repair machinery and restore ruined buildings.)</ul>";
$z[20]="construction";
$x[21]="Radio Operation";
$y[21]=" (Player is able to broadcast within the restricted 26.00-28.00 MHz range.)";
$z[21]="radios";

$costg[22]=100; //moderator //costs are recalculated below
$costc[22]=100; //civilian
$costs[22]=100; //scientist
$costm[22]=100; //military

$x[22]="Headshot";
$y[22]=" (If the player delivers a killing blow to a zombie, it must spend an extra 5AP to stand up.)";
$z[22]="headshots";

$costg[23]=100; //moderator //costs are recalculated below
$costc[23]=100; //civilian
$costs[23]=100; //scientist
$costm[23]=100; //military
$x[23]="Scent Fear";
$y[23]=" (Survivors with less than 25HP are shown as 'wounded', less than 13HP are 'dying'. Both are asterisked on the map.)";
$z[23]="fear";
	$x[24]="Scent Blood";
	$y[24]=" (The HP values and infection status of nearby survivors are displayed next to their name.)";
	$z[24]="blood";
	$x[25]="Scent Trail";
	$y[25]=" (Zombie is able to sense the new positions of survivors it's had recent contact with.)";
	$z[25]="trail";
	$x[26]="Scent Death";
	$y[26]=" (Zombie can sense nearby zombies and corpses, including members of its group, and distinguish revivifying bodies.)";
	$z[26]="death";
$x[27]="Digestion";
$y[27]=" (The zombie gains HP equal to its bite damage, when biting a survivor or feeding on a fresh corpse.)";
$z[27]="digestion";
	$x[28]="Infectious Bite";
	$y[28]=" (Bitten survivors become infected and lose 1HP per action until cured.)";
	$z[28]="bite";
$x[29]="Vigor Mortis";
$y[29]=" (Zombie gets +10% to hit with all non-weapon attacks.)";
$z[29]="mortis";
	$x[30]="Neck Lurch";
	$y[30]=" (Zombie gets an extra +10% to hit with bite attacks.)";
	$z[30]="lurch";
	$x[31]="Death Grip";
	$y[31]=" (Zombie gets an extra +15% to hit with hand attacks.)";
	$z[31]="grip";
	$x[32]="Rend Flesh";
	$y[32]=" (Hand attacks deal an extra 1 damage.)";
	$z[32]="rend";
	$x[33]="Tangling Grasp";
	$y[33]=" (If the zombie hits with hands, its further attacks on that victim are at +10% to base attack until it loses its grip.)";
	$z[33]="grasp";
	$x[34]="Feeding Drag";
	$y[34]=" (Zombie is able to drag dying survivors (those with 12HP or less) out into the street.)";
	$z[34]="drag";
$x[35]="Memories of Life";
$y[35]=" (Zombie is able to open doors to buildings.)";
$z[35]="memories";
	$x[36]="Death Rattle";
	$y[36]=" (Zombie is able to communicate through a limited, groaned form of speech.)";
	$z[36]="rattle";
	$x[37]="Feeding Groan";
	$y[37]=" (If faced with a survivor, the zombie can emit moans audible outside up to six blocks away.)";
	$z[37]="groan";
	$x[38]="Ransack";
	$y[38]=" (Zombie is able to damage the interior of abandoned buildings, rendering them unbarricadable and harder to search, until repaired.)";
	$z[38]="ransack";
	$x[39]="Flailing Gesture";
	$y[39]=" (Zombie is able to gesture towards people, objects, buildings and compass directions.)";
	$z[39]="gesture";
$x[40]="Lurching Gait";
$y[40]=" (Zombie can walk as fast as the living.)";
$z[40]="gait";
	$x[41]="Ankle Grab";
	$y[41]=" (Zombie only spends 1AP standing up.)";
	$z[41]="anklegrab";
$x[42]="Brain Rot";
$y[42]=" (Zombie is harder to DNA-scan, and can only be revivified in a powered NT building using NecroNet access.)";
$z[42]="brainrot";
	$x[43]="Flesh Rot";
	$y[43]=" (Zombie has a maximum of 60 Hit Points, and takes reduced damage from firearms.)";
	$z[43]="fleshrot";

 //costs are recalculated here
for($w=1;$w<44;$w++){
	switch(true){ //Too lazy to do a 2d array for this when macros work just as well. Maybe later
		case $w>22 && $Class="Moderator": $cost=$costg[23];
		case $w>22 && $Class="Military":  $cost=$costm[23];
		case $w>22 && $Class="Scientist": $cost=$costs[23];
		case $w>22 && $Class="Civilian":  $cost=$costc[23];

		case $w<23 && $Class="Moderator": $cost=$costg[22];
		case $w<23 && $Class="Military":  $cost=$costm[22];
		case $w<23 && $Class="Scientist": $cost=$costs[22];
		case $w<23 && $Class="Civilian":  $cost=$costc[22];

		case $w<22 && $Class="Moderator": $cost=$costg[16];
		case $w<22 && $Class="Military":  $cost=$costm[16];
		case $w<22 && $Class="Scientist": $cost=$costs[16];
		case $w<22 && $Class="Civilian":  $cost=$costc[16];

		case $w<16 && $Class="Moderator": $cost=$costg[10];
		case $w<16 && $Class="Military":  $cost=$costm[10];
		case $w<16 && $Class="Scientist": $cost=$costs[10];
		case $w<16 && $Class="Civilian":  $cost=$costc[10];

		case $w<10 && $Class="Moderator": $cost=$costg[1];
		case $w<10 && $Class="Military":  $cost=$costm[1];
		case $w<10 && $Class="Scientist": $cost=$costs[1];
		case $w<10 && $Class="Civilian":  $cost=$costc[1];
	}

	if($w==1)
		echo "<div class='gp'><h3>Military Skills ($cost XP)</h3>";
	if($w==10)
		echo "<div class='gp'><h3>Scientific Skills ($cost XP)</h3>";
	if($w==16)
		echo "<div class='gp'><h3>Miscellaneous Skills ($cost XP)</h3>";
	if($w==22)
		echo "<div class='gp'><h3>Zombie Hunter Skills ($cost XP - must be Level 10 or higher)</h3>";
	if($w==23)
		echo "<div class='gp'><h3>Zombie Skills ($cost XP)</h3>";

	if($_SESSION[$z[$w]]==1)
		echo "<li> You have <b>".$x[$w]."</b>".$y[$w];
	else if($Xp>$cost)
		echo "<li class='buy'><b style='color:#efe'>".$x[$w]."</b> <form action='skills.php' method='post'><input type='hidden' name='buy' value='".$z[$w]."'><input type='submit' value='Buy' class='m'></form>".$y[$w];
	else
		echo "<li class='buy'><b>".$x[$w]."</b>".$y[$w];

if($w==9 || $w==15 || $w==21 || $w==22 || $w==43) echo "</div>";
}

echo "<p><a href='index.php' class='y'>Back to the City</p>
echo "</body></html>";

?>