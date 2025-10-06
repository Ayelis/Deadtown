<?php

require('system_sessionstart.php');//retrieve user-specific variables

require_once('facebook.php'); // Initialize Facebook API functions and variables
require_once('facebook_config.php'); // Initialize API keys, require remote login
require('system_init.php'); // Initialize SQL access
require('system_globals.php'); // Include global variables (permissions, delimiters, etc)

function buildString(){
if($_POST['ignore3']=='on') $items.='1'; else $items.='0';
if($_POST['ignore11']=='on') $items.='1'; else $items.='0';
if($_POST['ignore10']=='on') $items.='1'; else $items.='0';
if($_POST['ignore20']=='on') $items.='1'; else $items.='0';
if($_POST['ignore21']=='on') $items.='1'; else $items.='0';
if($_POST['ignore16']=='on') $items.='1'; else $items.='0';
if($_POST['ignore19']=='on') $items.='1'; else $items.='0';
if($_POST['ignore1']=='on') $items.='1'; else $items.='0';
if($_POST['ignore15']=='on') $items.='1'; else $items.='0';
if($_POST['ignore5']=='on') $items.='1'; else $items.='0';
if($_POST['ignore13']=='on') $items.='1'; else $items.='0';
if($_POST['ignore31']=='on') $items.='1'; else $items.='0';
if($_POST['ignore30']=='on') $items.='1'; else $items.='0';
if($_POST['ignore33']=='on') $items.='1'; else $items.='0';
if($_POST['ignore18']=='on') $items.='1'; else $items.='0';
if($_POST['ignore24']=='on') $items.='1'; else $items.='0';
if($_POST['ignore37']=='on') $items.='1'; else $items.='0';
if($_POST['ignore14']=='on') $items.='1'; else $items.='0';
if($_POST['ignore12']=='on') $items.='1'; else $items.='0';
if($_POST['ignore34']=='on') $items.='1'; else $items.='0';
if($_POST['ignore35']=='on') $items.='1'; else $items.='0';
if($_POST['ignore17']=='on') $items.='1'; else $items.='0';
if($_POST['ignore6']=='on') $items.='1'; else $items.='0';
if($_POST['ignore36']=='on') $items.='1'; else $items.='0';
if($_POST['ignore32']=='on') $items.='1'; else $items.='0';
if($_POST['ignore9']=='on') $items.='1'; else $items.='0';
if($_POST['ignore7']=='on') $items.='1'; else $items.='0';
if($_POST['ignore4']=='on') $items.='1'; else $items.='0';
if($_POST['ignore8']=='on') $items.='1'; else $items.='0';
if($_POST['ignore29']=='on') $items.='1'; else $items.='0';
if($_POST['ignore25']=='on') $items.='1'; else $items.='0';
if($_POST['ignore26']=='on') $items.='1'; else $items.='0';
if($_POST['ignore22']=='on') $items.='1'; else $items.='0';
if($_POST['ignore23']=='on') $items.='1'; else $items.='0';
if($_POST['ignore28']=='on') $items.='1'; else $items.='0';
if($_POST['ignore27']=='on') $items.='1'; else $items.='0';
if($_POST['ignore2']=='on') $items.='1'; else $items.='0';
if($_POST['ignore38']=='on') $items.='1'; else $items.='0';
if($_POST['ignore39']=='on') $items.='1'; else $items.='0';
if($_POST['ignore40']=='on') $items.='1'; else $items.='0';
  return $items;
}

function needsItem($item){ //not listed as 'discard' on profile
  $pos=$item;
  switch($item){
    case 39:
    case 40:
    case 41:
    case 42:
    case 43:
    case 44:
    case 45: $pos=39; break; //Museum Decor I
    case 46:
    case 47:
    case 48:
    case 49:
    case 38: $pos=40; //Holiday Decor
  }
  if(substr($_SESSION['ignorestring'],($pos-1),1)==1) return true;
  return false;
}

if($_POST['mode'] && $_POST['id']==$_SESSION['fid']){

$ld=mysql_real_escape_string($_POST['livedesc']);
$dd=mysql_real_escape_string($_POST['deaddesc']);
$cl=mysql_real_escape_string($_POST['group']);
$rn=mysql_real_escape_string($_POST['realname']);
$ur=mysql_real_escape_string($_POST['playerurl']);
$bs=buildstring();
$sqls="update Users set lose='.$bs.', livingdesc='".$ld."', deaddesc='".$dd."', clan='".$cl."', name='".$rn."', url='".$ur."' WHERE fid=".$_SESSION['fid'];
$result=mysql_query($sqls) or die("profile error:".mysql_error()."<br><br>using: [".$sqls."]");

}

//----------------------------------------------
if($_GET['mode']=='edit' && $_SESSION['fid']==$_GET['id']){
//----------------------------------------------

$Fid=$_GET['id'];

$sql="SELECT * FROM Users WHERE Fid=".$Fid;
$result=mysql_query($sql) or die(mysql_error());
if(mysql_num_rows($result)<1) die("No such user.");

while($row=mysql_fetch_array($result)){
  $Name=$row['username'];
  $Realname=$row['name'];
  $Url=$row['url'];
  $Email=$row['email'];
  //$Cell=$row['cell'];
  $Level=$row['level'];
  $Xp=$row['xp'];
  $Group=$row['clan'];
  $LiveDesc=$row['livingdesc'];
  $DeadDesc=$row['deaddesc'];
  $Gender=$row['gender'];
  $Joined=$row['registration_date'];
  $Diedtimes=$row['diedtimes'];
  $Firstdied=$row['firstdied'];
  if($Firstdied="0000-00-00 00:00:00") $Firstdied='unknown';

  $Clothes=$row['wearing'];

  switch($row['class']){
  case 0:
    $Class="Moderator";
    if($alive==0) $Class.=" Zombie";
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

include("zombiecss.php");
echo '<form action="fbmlprofile.php?id='.$_SESSION['fid'].'" method="post"><input type="hidden" name="mode" value="edited"><input type="hidden" name="id" value="'.$_SESSION['fid'].'">';

echo "<div class=gp>";
echo "<h1><span class=ptt>Editing ".$Name."'s settings</span> <span style='font-weight:normal; color:#9a9'></span></h1>";
?>

<table class="prtab">
<tr><td colspan=2><h2>Character description</h2></td></tr>
<tr>
  <td class="prfield">Survivor appearance:</td>
  <td class="prbox"><textarea name="livedesc" rows=3 cols=60><?php echo $LiveDesc; ?></textarea>
  <div class="prsum">This is the description that other players see of you when you are alive. (255 characters maximum.)</div></td>
</tr>
<tr>
  <td class="prfield">Zombie appearance:</td>
  <td class="prbox"><textarea name="deaddesc" rows=3 cols=60><?php echo $DeadDesc; ?></textarea>
  <div class="prsum">This is the description you have when you are a zombie. (255 characters maximum.)</div></td>
</tr>
<tr>
  <td class="prfield">Group:</td>
  <td class="prbox"><input type="text" name="group" value="<?php echo $Group; ?>" maxlength=50>
  <div class="prsum">If you want to join or create a group in-game, enter its name here.<br>(If anyone would like to create an impartial index or Wiki listing recruiting groups, I'd be glad to list it here.)
</div></td>
</tr>
<?php /*
<tr>
  <td class="prfield">Wearing:</td>
  <td class="prbox">
<select name="wear" disabled="disabled"><option value="-">--------</select><!--select name="wearfc"><option value="-">--------</select> <select name="wearhd"><option value="-">--------</select>  <select name="wearst"><option value="-">--------</select> <select name="wearjt"><option value="-">--------</select> <select name="wearct"><option value="-">--------</select> <select name="wearts"><option value="-">--------</select> <select name="wearft"><option value="-">--------</select-->  <div class="prsum">Some buildings will allow to you change your clothes, if you edit your settings whilst inside them.</div></td>
</tr>
*/ ?>
<tr><td colspan=2><a name="user"></a><h2>User details</h2></td></tr>
<?php /*
<tr>
  <td class="prfield">Character&nbsp;name:</td>
  <td class="prbox"><input type="text" name="realname" value="<?php echo $Name; ?>" maxlength=50 length=50></td>
</tr>
*/ ?>
<tr>
  <td class="prfield">Real name:</td>
  <td class="prbox"><input type="text" name="realname" value="<?php echo $Realname; ?>" maxlength=50 length=50></td>
</tr>
<tr>
  <td class="prfield">Web page:</td>
  <td class="prbox"><input type="text" name="playerurl" value="<?php echo $Url ?>" maxlength=50 length=50></td>
</tr>
<?php /*
<tr><td colspan=2><a name="user"></a><h2>Notifications</h2></td></tr>
<tr>
  <td class="prfield">Email/SMS Notifications:</td>
  <td class="prbox">
<input type="checkbox" name="notice_a"> Once flare is observed
<input type="checkbox" name="notice_b"> Once groan is observed
<input type="checkbox" name="notice_c"> Once broadcast is observed
<input type="checkbox" name="notice_d"> Once speech is observed<br>
<input type="checkbox" name="notice_e"> Once texted in-game
<input type="checkbox" name="notice_f"> Once barricade fails
<input type="checkbox" name="notice_g"> Once attacked
<input type="checkbox" name="notice_h"> Whenever killed<br>
<input type="checkbox" name="notice_i"> Whenever revived
<input type="checkbox" name="notice_j"> Whenever hidden
</td>
</tr>
<tr>
  <td class="prfield">Email address:</td>
  <td class="prbox"><input type="text" name="playeremail" value="<?php echo $Email ?>" maxlength=50>
  <div class="prsum">Your email address will not be visible to other players. Having a valid email address ensures that you can be notified via email in case of important events.</div>
</tr>
<tr>
  <td class="prfield">Cell Number:</td>
  <td class="prbox"><input type="text" name="playeremail" value="<?php echo $Cell ?>" maxlength=50>
  <div class="prsum">Your cell number will not be visible to other players. Having a valid cell number ensures that you will receive SMS Notifications in case of important events.</div></td>
</tr>
*/ ?>
<tr><td colspan=2><h2>Game preferences</h2></td></tr>
<tr>
  <td class="prfield">Searching for:</td>
  <td class="prbox"><?php

$sql="SELECT ItemType, ItemName from Objects ORDER BY ItemName ASC";
$result=mysql_query($sql) or die('Error in Objects');
while($row=mysql_fetch_array($result)){
if(needsItem($row['ItemType'])) $ignore=' checked';
else $ignore='';
  echo '<span class="spref" style="float:left;"><input type="checkbox" name="ignore_'.$row['ItemType'].'"'.$ignore.'> '.$row['ItemName'].'</span>';
}

?><br clear=all><div class="prsum">These are the items your character is currently in need of. If you untick a box, your character will automatically discard that item if they find one while searching a building.</div></td>
</tr>
<?php /*
<tr>
  <td class="prfield">Feeding groans:</td>
  <td class="prbox"><select name="groans" disabled="disabled"><option value="0" selected> Listen to all feeding groans
<option value="1"> Ignore groans more than an hour old
<option value="3"> Ignore groans from zombies outside your group
<option value="4"> Ignore groans from zombies outside your group, or more than an hour old
<option value="2"> Ignore all feeding groans
</select></td>
</tr>
<tr>
  <td class="prfield">Radio:</td>
  <td class="prbox"><select name="radio" disabled="disabled"><option value="0" selected> Listen to all radio broadcasts
<option value="1"> Only listen to broadcasts from your handheld radios
<option value="2"> Ignore all radio broadcasts
</select></td>
</tr>
<tr>
  <td class="prfield">Flares:</td>
  <td class="prbox"><select name="flares" disabled="disabled"><option value="0" selected> Observe all flares
<option value="2"> Ignore flares more than five blocks away
<option value="1"> Ignore all flares
</select></td>
</tr><tr>
  <td class="prfield">Barricades:</td>
  <td class="prbox"><select name="barricades" disabled="disabled"><option value="0" selected> Observe demolition and rebuilding of loose barricades
<option value="1"> Ignore all barricade messages
</select></td>
</tr><tr>
  <td class="prfield">Directions:</td>
  <td class="prbox"><select name="directions" disabled="disabled"><option value="0"> Show directions for safehouses and zombie instincts
<option value="1" selected> Don't show directions
</select></td>
*/ ?>
</tr>
</table>

<?php
  echo "<div align=right>";
  echo '<input type="submit" value="Make changes" class="m">';
  echo "<a class=y href='?id=".$_GET['id']."'>Cancel</a>";
  echo "</div>";
echo "</div>";

//----------------------------------------------
}else{ //mode==view
//----------------------------------------------
require('system_skills.php'); // Function to get skill list

$Fid=$_GET['id'];

if(!is_numeric($Fid))
  $Fid=$_SESSION['fid'];

if(!is_numeric($Fid))
  die("No such user.");

getSkills($Fid); // Acquire user skills

$sql="SELECT * FROM Users WHERE Fid=".$Fid;
$result=mysql_query($sql) or die(mysql_error());
if(mysql_num_rows($result)<1) die("No such user.");

while($row=mysql_fetch_array($result)){
  $alive=$row['alive'];
  $Name=$row['username'];
  $Realname=$row['name'];
  $Url=$row['url'];
  $Level=$row['level'];
  $Xp=$row['xp'];
  $Group=$row['clan'];
  $Joined=$row['registration_date'];
  $Diedtimes=$row['diedtimes'];
  $Firstdied=$row['firstdied'];
  if($Firstdied="0000-00-00 00:00:00") $Firstdied=unknown;

  $Clothes=$row['wearing'];

  if($alive==1 && $row['hp']>0) $Descript=$row['livingdesc'];
  else $Descript=$row['deaddesc'];

  switch($row['class']){
  case 0:
    $Class="Moderator";
    if($alive==0) $Class.=" Zombie";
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

$sql="SELECT * FROM Ability WHERE PlayerID=".$Fid;
$result=mysql_query($sql) or die(mysql_error());
while($row=mysql_fetch_array($result)){
	if($row['SkillID']==1) $range=1;
	if($row['SkillID']==2) $handgun=1;
	if($row['SkillID']==3) $advhand=1;
	if($row['SkillID']==4) $shotgun=1;
	if($row['SkillID']==5) $advshot=1;
	if($row['SkillID']==6) $melee=1;
	if($row['SkillID']==7) $knife=1;
	if($row['SkillID']==8) $axe=1;
	if($row['SkillID']==9) $parkour=1;
	if($row['SkillID']==10) $zombocom=1;
	if($row['SkillID']==11) $zombolab=1;
	if($row['SkillID']==12) $zombonet=1;
	if($row['SkillID']==13) $firstaid=1;
	if($row['SkillID']==14) $surgery=1;
	if($row['SkillID']==15) $diagnosis=1;
	if($row['SkillID']==16) $shopping=1;
	if($row['SkillID']==17) $bargains=1;
	if($row['SkillID']==18) $body=1;
	if($row['SkillID']==19) $tagging=1;
	if($row['SkillID']==20) $construction=1;
	if($row['SkillID']==21) $radios=1;
	if($row['SkillID']==22) $headshots=1;
	if($row['SkillID']==23) $fear=1;
	if($row['SkillID']==24) $blood=1;
	if($row['SkillID']==25) $trail=1;
	if($row['SkillID']==26) $death=1;
	if($row['SkillID']==27) $digestion=1;
	if($row['SkillID']==28) $bite=1;
	if($row['SkillID']==29) $mortis=1;
	if($row['SkillID']==30) $lurch=1;
	if($row['SkillID']==31) $grip=1;
	if($row['SkillID']==32) $rend=1;
	if($row['SkillID']==33) $grasp=1;
	if($row['SkillID']==34) $drag=1;
	if($row['SkillID']==35) $memories=1;
	if($row['SkillID']==36) $rattle=1;
	if($row['SkillID']==37) $groan=1;
	if($row['SkillID']==38) $ransack=1;
	if($row['SkillID']==39) $gesture=1;
	if($row['SkillID']==40) $gait=1;
	if($row['SkillID']==41) $anklegrab=1;
	if($row['SkillID']==42) $brainrot=1;
}

$Level=$range+$handgun+$advhand+$shotgun+$advshot+$melee+$knife+$axe+$parkour+$zombocom+$zombolab+$zombonet+$firstaid+$surgery+$diagnosis+$shopping+$bargains+$body+$tagging+$construction+$radios+$headshots+$fear+$blood+$trail+$death+$digestion+$bite+$mortis+$lurch+$grip+$rend+$grasp+$drag+$memories+$rattle+$groan+$ransack+$gesture+$gait+$anklegrab+$brainrot;

include("zombiecss.php");
echo "<div class=gp>";
echo "<h1><span class=ptt>".$Name."</span> <span style='font-weight:normal; color:#9a9'>- Level ".$Level." ".$Class."</span></h1>";
echo "<table class=prof border=0><tr><td class=slim width=120>Class:</td><td class=slam width=200>".$Class."</td>";
echo "<td class=gp>";
if(strlen($Descript)>0) echo "<b>".$Descript."</b>";
if(strlen($Clothes)>0) echo "<p><b>Wearing:</b> ".$Clothes."</p>";
echo "</td></tr>";
echo "<tr><td class=slim>Level:</td><td class=slam>".$Level."</td></tr>";
echo "<tr><td class=slim>XP:</td><td class=slam>".$Xp."</td></tr>";
if(strlen($Group)>0) echo "<tr><td class=slim>Group:</td><td class=slam>".$Group."</td></tr>";
echo "<tr><td class=slim>Joined:</td><td class=slam>".$Joined."</td></tr>";
if($Diedtimes!=1) echo "<tr><td class=slim>Died:</td><td class=slam>".$Diedtimes." times</td></tr>";
else echo "<tr><td class=slim>Died:</td><td class=slam>1 time</td></tr>";
if($Diedtimes>0) echo "<tr><td class=slim>First Died:</td><td class=slam>".$Firstdied."</td></tr>";
if(strlen($Realname)>0) echo "<tr><td class=slim>Real name:</td><td>";
if(strlen($Url)>0) echo "<a target=_top class=plink href=".$Url.">";
if(strlen($Realname)>0) echo $Realname;
if(strlen($Url)>0) echo "</a>";
if(strlen($Realname)>0) echo "</td></tr>";
?>

<tr><td class=slim>Skills:</td><td colspan=2 class=slam>

<?php
if($range==1 || $handgun==1 || $advhand==1 || $shotgun==1 || $advshot==1){
	if($range==1) echo "<ul><li> <b>Range Training</b> (Player gets +25% to hit with all firearms attacks.)";
	else echo "<ul>";
	if($handgun==1) echo "<ul><li> <b>Handgun Training</b> (An extra +25% to hit with a pistol.)";
	  if($advhand==1) echo "<ul><li> <b>Advanced Handgun Training</b> (An extra +10% to hit.)</ul>";
	  echo "</ul>";
	if($shotgun==1) echo "<ul><li> <b>Shotgun Training</b> (An extra +25% to hit with a shotgun.)";
	  if($advshot==1) echo "<ul><li> <b>Advanced Shotgun Training</b> (An extra +10% to hit.)</ul>";
	echo "</ul>";
	echo "</ul>";
}

if($melee==1 || $knife==1 || $axe==1){
	  if($melee==1) echo "<ul><li> <b>Melee Combat</b> (+15% to melee attacks.)";
	  else echo "<ul>";
	    if($knife==1) echo "<ul><li> <b>Perforate and Sever</b> (An extra +15% when attacking with a knife.)</ul>";
	    if($axe==1) echo "<ul><li> <b>Axe Proficiency</b> (An extra +15% when attacking with an axe.)</ul>";
	  echo "</ul>";
}

if ($parkour==1) echo "<ul><li> <b>Parkour</b> (Can move between adjacent buildings without stepping outside.)</ul>";

if($zombocom==1) echo "<ul><li> <b>ZomboCom Employment</b> (Player is able to operate DNA Extractors, and can identify ZomboCom offices from the street.)";
else echo "<ul>";
    if($zombolab==1) echo "<ul><li> <b>Lab Experience</b> (Can recognise and operate basic-level ZomboCom equipment.)";
    else echo "<ul>";
        if($zombonet==1) echo "<ul><li> <b>ZomboNet Access</b> (Player can access terminals in powered ZC buildings, allowing map scans and syringe manufacture.)</ul>";
echo "</ul>";
echo "</ul>";

if($firstaid==1) echo "<ul><li> <b>First Aid</b> (Player is able to heal an extra 5HP when using a first-aid kit.)";
else echo "<ul>";
    if($surgery==1) echo "<ul><li> <b>Surgery</b> (Player can heal a further 5HP if working in a hospital with power.)</ul>";
echo "</ul>";

if($diagnosis==1) echo "<ul><li> <b>Diagnosis</b> (The HP values of nearby survivors are displayed next to their name.)</ul>";

if($shopping==1) echo "<ul><li> <b>Shopping</b> (Player may choose which stores to loot, when searching a mall.)";
else echo "<ul>";
    if($bargains==1) echo "<ul><li> <b>Bargain Hunting</b> (Player is 25% more likely to find something when searching a mall.)</ul>";
echo "</ul>";

if($body==1) echo "<ul><li> <b>Body Building</b> (Player has a maximum of 60 Hit Points instead of 50.)</ul>";
if($tagging==1) echo "<ul><li> <b>Tagging</b> (Player's spraycans last longer. XP bonuses are awarded for tagging certain buildings.)</ul>";
if($construction==1) echo "<ul><li> <b>Construction</b> (Player is able to build barricades, repair machinery and restore ruined buildings.)</ul>";
if($radios==1) echo "<ul><li> <b>Transceiver Operation</b> (Player is able to broadcast within the restricted 26.00-28.00 MHz range.)</ul>";
if($headshots==1) echo "<ul><li> <b>Headshot</b> (If the player delivers a killing blow to a zombie, it must spend an extra 5AP to stand up.)</ul>";

echo "<hr>";

if($fear==1) echo "<ul><li><b>Fear Scent</b> (Survivors with less than 25HP are shown as 'wounded', less than 13HP are 'dying'. Both are asterisked on the map.)";
else echo "<ul>";
    if($blood==1) echo "<ul><li> <b>Blood Scent</b> (The HP values and infection status of nearby survivors are displayed next to their name.)</ul>";
    if($trail==1) echo "<ul><li> <b>Trail Scent</b> (Zombie is able to sense the new positions of survivors it's had recent contact with.)</ul>";
    if($death==1) echo "<ul><li> <b>Death Scent</b> (Zombie can sense nearby zombies and corpses, including members of its group, and distinguish revivifying bodies.)</ul>";
echo "</ul>";

if($digestion==1) echo "<ul><li> <b>Digestion</b> (The zombie gains HP equal to its bite damage, when biting a survivor or feeding on a fresh corpse.)";
else echo "<ul>";
    if($bite==1) echo "<ul><li> <b>Frothing Bite</b> (Bitten survivors become infected and lose 1HP per action until cured.)</ul>";
echo "</ul>";

if($mortis==1) echo "<ul><li> <b>Vigour Mortis</b> (Zombie gets +10% to hit with all non-weapon attacks.)";
else echo "<ul>";
    if($lurch==1) echo "<ul><li> <b>Neck Lurch</b> (Zombie gets an extra +10% to hit with bite attacks.)</ul>";
    if($grip==1) echo "<ul><li> <b>Claws</b> (Zombie gets an extra +15% to hit with hand attacks.)</ul>";
    if($rend==1) echo "<ul><li> <b>Rend Flesh</b> (Hand attacks deal an extra 1 damage.)</ul>";
    if($grasp==1) echo "<ul><li> <b>Tangling Grasp</b> (If the zombie hits with hands, its further attacks on that victim are at +10% to base attack until it loses its grip.)</ul>";
    if($drag==1) echo "<ul><li> <b>Feeding Drag</b> (Zombie is able to drag dying survivors (those with 12HP or less) out into the street.)</ul>";
echo "</ul>";

if($memories==1) echo "<ul><li> <b>Memories of Life</b> (Zombie is able to open doors to buildings.)";
else echo "<ul>";
    if($rattle==1) echo "<ul><li> <b>Death Rattle</b> (Zombie is able to communicate through a limited, groaned form of speech.)</ul>";
    if($groan==1) echo "<ul><li> <b>Ominous Groan</b> (If faced with a survivor, the zombie can emit moans audible outside up to six blocks away.)</ul>";
    if($ransack==1) echo "<ul><li> <b>Ransack</b> (Zombie is able to damage the interior of abandoned buildings, rendering them unbarricadable and harder to search, until repaired.)</ul>";
    if($gesture==1) echo "<ul><li> <b>Flailing Gesture</b> (Zombie is able to gesture towards people, objects, buildings and compass directions.)</ul>";
echo "</ul>";

if($gait==1) echo "<ul><li> <b>Lurching Gait</b> (Zombie can walk as fast as the living.)";
else echo "<ul>";
    if($anklegrab==1) echo "<ul><li> <b>Ankle Grab</b> (Zombie only spends 1AP standing up.)</ul>";
echo "</ul>";

if($brainrot==1) echo "<ul><li> <b>Brain Rot</b> (Zombie is harder to scan, and can only be revivified in a powered ZC building using ZomboNet access.)";
else echo "<ul>";
    if($fleshrot==1) echo "<ul><li> <b>Flesh Rot</b> (Zombie has a maximum of 60 Hit Points, and takes reduced damage from firearms.)</ul>";
echo "</ul>";

echo "</td></tr><tr><td class=slam colspan=2>&nbsp;</td></tr><tr></tr>";
echo "</table></div><p>";

if(isset($_SESSION['fid'])){echo "<a class=y href=fbmlprofile.php?mode=edit&id=".$_SESSION['fid'].">Edit your profile and settings</a>";}
echo "<a class=y href=index.php>Back to the City</a>";

//----------------------------------------------
} //mode==edit/view
//----------------------------------------------


?></p>
