<?php

require_once('facebook.php'); // Initialize Facebook API functions and variables
require_once('facebook_config.php'); // Initialize API keys, require remote login
require('system_init.php'); // Initialize SQL access
require_once('system_skills.php'); // Function to get skill list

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
  $Alive=$row['alive'];
  $Group=$row['clan'];
  $Joined=$row['registration_date'];
  $UserClass=$row['class'];

  $Clothes=$row['wearing'];

  switch($row['alive']){
  case 1:
    $Descript=$row['livingdesc'];
  default:
    $Descript=$row['deaddesc'];
  }
  switch($UserClass){
  case 0:
    $Class="Moderator";
  break;
  case 1:
  case 2:
  case 8:
    $Class="Military";
  break;
  case 3:
  case 4:
  case 9:
    $Class="Scientist";
  break;
  default:
    $Class="Civilian";
  }
}

$costg[1]=0; //moderator //costs are recalculated below
$costc[1]=100; //civilian
$costs[1]=150; //scientist
$costm[1]=75; //military
$x[1]="Basic Firearms Training";
$y[1]=" (Player gets +25% to hit with all firearms attacks.)";
$z[1]="range";
$pre[1]=0;
	$x[2]="Pistol Training";
	$y[2]=" (An extra +25% to hit with a pistol.)";
	$z[2]="handgun";
	$pre[2]=1;
	$x[3]="Advanced Pistol Training";
	$y[3]=" (An extra +10% to hit.)";
	$z[3]="advhand";
	$pre[3]=2;
	$x[4]="Shotgun Training";
	$y[4]=" (An extra +25% to hit with a shotgun.)";
	$z[4]="shotgun";
	$pre[4]=1;
	$x[5]="Advanced Shotgun Training";
	$y[5]=" (An extra +10% to hit.)";
	$z[5]="advshot";
	$pre[5]=4;
$x[6]="Hand-to-Hand Combat";
$y[6]=" (+15% to melee attacks.)";
$z[6]="melee";
$pre[6]=0;
	$x[7]="Knife Proficiency";
	$y[7]=" (An extra +15% when attacking with a knife.)";
	$z[7]="knife";
	$pre[7]=6;
	$x[8]="Axe Proficiency";
	$y[8]=" (An extra +15% when attacking with an axe.)";
	$z[8]="axe";
	$pre[8]=6;
$x[9]="Parkour";
$y[9]=" (Can move between adjacent buildings without stepping outside.)";
$z[9]="parkour";
$pre[9]=0;

$costg[10]=0; //moderator //costs are recalculated below
$costc[10]=150; //civilian
$costs[10]=75; //scientist
$costm[10]=100; //military
$x[10]="ZomboCom Employment";
$y[10]=" (Player is able to operate DNA Extractors, and can identify ZomboCom offices from the street.)";
$z[10]="zombocom";
$pre[10]=0;
	$x[11]="Lab Experience";
	$y[11]=" (Can recognize and operate basic-level ZomboCom equipment.)";
	$z[11]="zombolab";
	$pre[11]=10;
		$x[12]="ZomboNet Access";
		$y[12]=" (Player can access terminals in powered ZC buildings, allowing map scans and syringe manufacture.)";
		$z[12]="zombonet";
		$pre[12]=11;
$x[13]="First Aid";
$y[13]=" (Player is able to heal an extra 5HP when using a first-aid kit.)";
$z[13]="firstaid";
$pre[13]=0;
	$x[14]="Surgery";
	$y[14]=" (Player can heal a further 5HP if working in a hospital with power.)";
	$z[14]="surgery";
	$pre[14]=13;
$x[15]="Diagnosis";
$y[15]=" (The HP values of nearby survivors are displayed next to their name.)";
$z[15]="diagnosis";
$pre[15]=0;

$costg[16]=0; //moderator //costs are recalculated below
$costc[16]=100; //civilian
$costs[16]=100; //scientist
$costm[16]=100; //military
$x[16]="Shopping";
$y[16]=" (Player may choose which stores to loot, when searching a mall.)";
$z[16]="shopping";
$pre[16]=0;
	$x[17]="Bargain Hunting";
	$y[17]=" (Player is 25% more likely to find something when searching a mall.)";
	$z[17]="bargains";
	$pre[17]=16;
$x[18]="Body Building";
$y[18]=" (Player has a maximum of 60 Hit Points instead of 50.)";
$z[18]="body";
$pre[18]=0;
$x[19]="Tagging";
$y[19]=" (Player's spraycans last longer. XP bonuses are awarded for tagging certain buildings.)";
$z[19]="tagging";
$pre[19]=0;
$x[20]="Construction";
$y[20]=" (Player is able to build barricades, repair machinery and restore ruined buildings.)";
$z[20]="construction";
$pre[20]=0;
$x[21]="Transceiver Operation";
$y[21]=" (Player is able to broadcast within the restricted 26.00-28.00 MHz range.)";
$z[21]="radios";
$pre[21]=0;

$costg[22]=0; //moderator //costs are recalculated below
$costc[22]=100; //civilian
$costs[22]=100; //scientist
$costm[22]=100; //military

$x[22]="Headshot";
$y[22]=" (If the player delivers a killing blow to a zombie, it must spend an extra 5AP to stand up.)";
$z[22]="headshots";
$pre[22]=999;
$prl[22]=10;

$costg[23]=0; //moderator //costs are recalculated below
$costc[23]=100; //civilian
$costs[23]=100; //scientist
$costm[23]=100; //military
$x[23]="Fear Scent";
$y[23]=" (Survivors with less than 25HP are shown as 'wounded', less than 13HP are 'dying'. Both are asterisked on the map.)";
$z[23]="fear";
$pre[23]=0;
	$x[24]="Blood Scent";
	$y[24]=" (The HP values and infection status of nearby survivors are displayed next to their name.)";
	$z[24]="blood";
	$pre[24]=23;
	$x[25]="Trail Scent";
	$y[25]=" (Zombie is able to sense the new positions of survivors it's had recent contact with.)";
	$z[25]="trail";
$hide[25]=1;
	$pre[25]=23;
	$x[26]="Death Scent";
	$y[26]=" (Zombie can sense nearby zombies and corpses, including members of its group, and distinguish revivifying bodies.)";
	$z[26]="death";
$hide[26]=1;
	$pre[26]=23;
$x[27]="Digestion";
$y[27]=" (The zombie gains HP equal to its bite damage, when biting a survivor or feeding on a fresh corpse.)";
$z[27]="digestion";
$pre[27]=0;
	$x[28]="Frothing Bite";
	$y[28]=" (Bitten survivors become infected and lose 1HP per action until cured.)";
	$z[28]="bite";
	$pre[28]=27;
$x[29]="Vigor Mortis";
$y[29]=" (Zombie gets +10% to hit with all non-weapon attacks.)";
$z[29]="mortis";
$pre[29]=0;
	$x[30]="Neck Lurch";
	$y[30]=" (Zombie gets an extra +10% to hit with bite attacks.)";
	$z[30]="lurch";
	$pre[30]=29;
	$x[31]="Claws";
	$y[31]=" (Zombie gets an extra +15% to hit with hand attacks.)";
	$z[31]="grip";
	$pre[31]=29;
	$x[32]="Rend Flesh";
	$y[32]=" (Hand attacks deal an extra 1 damage.)";
	$z[32]="rend";
	$pre[32]=29;
	$x[33]="Tangling Grasp";
	$y[33]=" (If the zombie hits with hands, its further attacks on that victim are at +10% to base attack until it loses its grip.)";
	$z[33]="grasp";
$hide[33]=1;
	$pre[33]=29;
	$x[34]="Feeding Drag";
	$y[34]=" (Zombie is able to drag dying survivors (those with 12HP or less) out into the street.)";
	$z[34]="drag";
$hide[34]=1;
	$pre[34]=29;
$x[35]="Memories of Life";
$y[35]=" (Zombie is able to open doors to buildings.)";
$z[35]="memories";
$pre[35]=0;
	$x[36]="Death Rattle";
	$y[36]=" (Zombie is able to communicate through a limited, groaned form of speech.)";
	$z[36]="rattle";
$hide[36]=1;
	$pre[36]=35;
	$x[37]="Ominous Groan";
	$y[37]=" (If faced with a survivor, the zombie can emit moans audible outside up to six blocks away.)";
	$z[37]="groan";
	$pre[37]=35;
	$x[38]="Ransack";
	$y[38]=" (Zombie is able to damage the interior of abandoned buildings, rendering them unbarricadable and harder to search, until repaired.)";
	$z[38]="ransack";
	$pre[38]=35;
	$x[39]="Flailing Gesture";
	$y[39]=" (Zombie is able to gesture towards people, objects, buildings and compass directions.)";
	$z[39]="gesture";
	$pre[39]=35;
$x[40]="Lurching Gait";
$y[40]=" (Zombie can walk as fast as the living.)";
$z[40]="gait";
$pre[40]=0;
	$x[41]="Ankle Grab";
	$y[41]=" (Zombie only spends 1AP standing up.)";
	$z[41]="anklegrab";
	$pre[41]=40;
$x[42]="Brain Rot";
$y[42]=" (Zombie is harder to DNA-scan, and can only be revivified in a powered NT building using ZomboNet Access.)";
$z[42]="brainrot";
$pre[42]=0;
	$x[43]="Flesh Rot";
	$y[43]=" (Zombie has a maximum of 60 Hit Points, and takes reduced damage from firearms.)";
	$z[43]="fleshrot";
	$pre[43]=42;

//----buy skills----
if(is_numeric($_POST['buy']) && $_POST['buy']>0 && $_POST['buy']<44){
    $w=$_POST['buy'];
	switch($Class){ //Too lazy to do a 2d array for this when macros work just as well. Maybe later
case ("Moderator"):
		if ($w>22) $cost=$costg[23];
		if ($w<23) $cost=$costg[22];
		if ($w<22) $cost=$costg[16];
		if ($w<16) $cost=$costg[10];
		if ($w<10) $cost=$costg[1];
break;
case ("Military"):
		if ($w>22)  $cost=$costm[23];
		if ($w<23)  $cost=$costm[22];
		if ($w<22)  $cost=$costm[16];
		if ($w<16)  $cost=$costm[10];
		if ($w<10)  $cost=$costm[1];
break;
case ("Scientist"):
		if ($w>22) $cost=$costs[23];
		if ($w<23) $cost=$costs[22];
		if ($w<22) $cost=$costs[16];
		if ($w<16) $cost=$costs[10];
		if ($w<10)  $cost=$costs[1];
break;
case ("Civilian"):
		if ($w>22)  $cost=$costc[23];
		if ($w<23)  $cost=$costc[22];
		if ($w<22)  $cost=$costc[16];
		if ($w<16)  $cost=$costc[10];
		if ($w<10) $cost=$costc[1];
break;
	}

        $buy=$w;

        if(($Class==0 && $cost==0) || $Xp>=$cost && $cost<=150 && $cost>=75 && ($pre[$buy]==0 || ($pre[$buy]==999 && $Level>=$prl[$buy]) || hasAbility($pre[$buy],$_SESSION['fid']))){
           //Successful Buy - Deduct Price
           $Xp=$Xp-$cost;
           $Level=$Level+1;
           //update xp
$sql="UPDATE Users SET Xp=".$Xp.", level=level+1 WHERE Fid=".$Fid;
$result=mysql_query($sql) or die("Database Error-buy1:".mysql_error());
           //add skill to db
$sql="INSERT INTO Ability (PlayerID,SkillID) VALUES (".$Fid.",".$buy.")";
$result=mysql_query($sql) or die("Database Error-buy2:".mysql_error());
        }else{
           //Unsuccessful Buy - Show Error
           $error="Purchase Error: ";
           if($Xp<$cost) $error.="Insufficient XP. (".$Xp."<".$cost.")";
           else if($cost>150 || $cost<75) $error.="XP Values Incorrect.";
           else $error.="Prerequisites not met.";
        }
}

//----page start----
include("zombiecss.php");
echo "<div class=gp>";
echo "<h1>Skills Tree</h1>";
echo "<p>You currently have $Xp Experience Points to spend, $Name.</p>";
if(strlen($error)>0) echo "<font color=red>".$error."</font>";

getSkills($Fid); // Reacquire user skills

//----page loop----
if($Alive!=1) $skilloffset=22;
else $skilloffset=0;

 //costs are recalculated here
for($w=1+$skilloffset;$w<23+$skilloffset;$w++){
	switch($Class){ //Too lazy to do a 2d array for this when macros work just as well. Maybe later
case ("Moderator"):
		if ($w>22) $cost=$costg[23];
		if ($w<23) $cost=$costg[22];
		if ($w<22) $cost=$costg[16];
		if ($w<16) $cost=$costg[10];
		if ($w<10) $cost=$costg[1];
break;
case ("Military"):
		if ($w>22)  $cost=$costm[23];
		if ($w<23)  $cost=$costm[22];
		if ($w<22)  $cost=$costm[16];
		if ($w<16)  $cost=$costm[10];
		if ($w<10)  $cost=$costm[1];
break;
case ("Scientist"):
		if ($w>22) $cost=$costs[23];
		if ($w<23) $cost=$costs[22];
		if ($w<22) $cost=$costs[16];
		if ($w<16) $cost=$costs[10];
		if ($w<10)  $cost=$costs[1];
break;
case ("Civilian"):
		if ($w>22)  $cost=$costc[23];
		if ($w<23)  $cost=$costc[22];
		if ($w<22)  $cost=$costc[16];
		if ($w<16)  $cost=$costc[10];
		if ($w<10) $cost=$costc[1];
break;
	}

	if($w==1)
		echo "<div class='gp'><h3>Military Skills ($cost XP)</h3>";
	if($w==10)
		echo "<div class='gp'><h3>Scientific Skills ($cost XP)</h3>";
	if($w==16)
		echo "<div class='gp'><h3>Miscellaneous Skills ($cost XP)</h3>";
	if($w==22 && $Level>=$prl[$w])
		echo "<div class='gp'><h3>Zombie Hunter Skills ($cost XP - must be Level 10 or higher)</h3>";
	if($w==23)
		echo "<div class='gp'><h3>Zombie Skills ($cost XP)</h3>";

	if($_SESSION[$z[$w]]==1){
		if(strlen($x[$w])>0) echo "<li> You have <b>".$x[$w]."</b>".$y[$w]."</li>";
	}else if($hide[$w]==1){
	}else if($Xp>=$cost && ($pre[$w]==0 || ($pre[$w]==999 && $Level>=$prl[$w]) || hasAbility($pre[$w],$_SESSION['fid']))){
		if(strlen($x[$w])>0) echo "<li class='buy'><b style='color:#efe'>".$x[$w]."</b> <form action='fbmlskills.php' method='post'><input type='hidden' name='buy' value='".$w."'><input type='submit' value='Buy' class='m'></form>".$y[$w]."</li>";
	}else if($pre[$w]==999){
	}else if($Xp>=$cost && $pre[$w]>0 && $_SESSION[$z[$pre[$w]]]==0){
		if(strlen($x[$w])>0) echo "<li class='buy'><b>...Purchase the skill above to unlock this skill...</b></li>";
                //show skills that exist
	}else if($pre[$w]>0 && $_SESSION[$z[$pre[$w]]]==0){
		if(strlen($x[$w])>0) echo "<li class='buy'><b>...Purchase the skill above to unlock this skill...</b></li>";
                //show skills that exist
	}else{
		if(strlen($x[$w])>0) echo "<li class='buy'><b>".$x[$w]."</b>".$y[$w]."</li>";
                //show skills that exist
        }

if($w==9 || $w==15 || $w==21 || ($w==22 && $Level>=$prl[$w]) || $w==43) echo "</ul></div>";
} //next w

echo "<p><a href='index.php' class='y'>Back to the City</p>";

?>