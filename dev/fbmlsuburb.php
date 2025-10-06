<?php
//-----------------------------------------------------
// Test for Sessions
//if(isset($_SESSION))
//  $bodytag="<body bgcolor=#3b5998>";
//else
//  $bodytag="<body bgcolor=#ff0000>";
// Less clean methods
//die(implode($_SESSION));
//if(isset($_COOKIE["PHPSESSID"]))
//echo SID
//session_destroy();

// require is similar to include, only better. require_once prevents duplicate inclusion for sensitive libraries.
// Keep track of session variables (Must be called before data is sent)
require_once('facebook.php'); // Initialize Facebook API functions and variables
require('system_sessionstart.php');
require_once('facebook_config.php'); // Initialize API keys, require remote login

// More Initializations
require('system_init.php'); // Initialize SQL access
//require('system_vars.php'); // Include global variables (strings, vars, etc)
require('system_globals.php'); // Include global variables (permissions, delimiters, etc)
require('system_functions.php'); // Include functions used within the game
require('system_newuser.php'); // Handle New Users
require('system_session.php'); // Update Session Vars
$class=$_SESSION['class'];

if($_SESSION['inside']==0 && $class>0){
  $mapxsize=5;
  $mapysize=5;
}else{
  $mapxsize=7;
  $mapysize=7;
}

$odd=1;

if(isset($_GET['widthgm'])) $mapxsize=$_GET['widthgm'];
if(isset($_GET['heightgm'])) $mapysize=$_GET['heightgm'];

if(isset($_GET['full'])){
 $mapxsize=102;
 $mapysize=102;
 $_SESSION['x']=50;
 $_SESSION['y']=50;
$odd=0;
}

//========================
// Webpage Start
//========================

//Header
//echo "<!DOCTYPE HTML PUBLIC -//W3C//DTD HTML 4.01 Transitional//EN><html>";
//echo "<head><title>Deadland - The City</title><link rel=stylesheet href=zombie.css></head>";
include ('zombiecss.php');
//Format
echo $bodytag;
if ($cookie) {
$_SESSION['fid']=$cookie['uid'];
}else{ ?>
    <?php } ?>

    <div id="fb-root"></div>
    <script src="http://connect.facebook.net/en_US/all.js"></script>
    <script>
      FB.init({appId: '<?= FACEBOOK_APP_ID ?>', status: true,
               cookie: true, xfbml: true});
      FB.Event.subscribe('auth.login', function(response) {
        window.location.reload();
      });
    </script>
<?
//require('system_session.php'); // Update Session Vars

//========================
// POST handler!
//========================
if($_POST['name']){
  $sql2=',TilePiece="'.$_POST['tile'].'"';
  $sql='UPDATE Map SET Name="'.$_POST['name'].'",BuildingType='.$_POST['type'].$sql2.' WHERE X='.$_SESSION['x'].' AND Y='.$_SESSION['y'];
  $result=mysql_query($sql) or die(mysql_error().": ".$sql);
}

if(is_numeric($_SESSION['fid']) && $_SESSION['fid']>0 && $_SESSION['hp']>-1){

require('system_skills.php'); // Function to acquire skill list
getSkills($_SESSION['fid']); // Acquire user skills

if($_SESSION['hp']>0){
	require('system_weapons.php'); // Acquire weapon status for attacks
	require('system_actions.php'); // Handle form actions? (login, refresh, movement, chat, admin)
	require('system_inventory.php'); // Acquire item lists
}

//Format
echo "<table width=100%><tr><td class=cp>";

if($class>0 && !hasItem(2)){
  echo "You don't have that item.";
}else if($class>0 && $_SESSION['ap']<1){
  echo "You don't have the energy.";
}else{
if($class>0) ap(-1);

//Locale
echo "<div><table class='c fxMap' cellspacing=0>";
echo "<tr><td colspan=".$mapxsize." class=sb>".nameSuburb($_SESSION['x'],$_SESSION['y'])."</td></tr>";

for($y=$_SESSION['y']-floor(($mapysize)/2);$y<$_SESSION['y']+floor(($mapysize)/2)+$odd;$y++){ //Show map
  echo "<tr>";
  for($x=$_SESSION['x']-floor(($mapxsize)/2);$x<$_SESSION['x']+floor(($mapxsize)/2)+$odd;$x++){
    if($bldgname[$x][$y]=="") $bldgname[$x][$y]="Border";
    if(!hasAbility(10,$_SESSION['fid']) && $bldgtype[$x][$y]==30) $bldgtype[$x][$y]=23; //Doesn't Recognize ZomboCom
    echo "<td class='b c".$bldgtype[$x][$y].$bldgtile[$x][$y]."'>"; //building type 8
    if ($_GET['lanes'] && ($bldgtype[$x][$y]<8 || $bldgtype[$x][$y]==42)){
      echo "<div class='fog'></div>";
    }
    echo "<div class='building'></div>";
    if ((($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && ABS($_SESSION['x']-$x)<2 && ABS($_SESSION['y']-$y)<2 && $bldgname[$x][$y]!="Border" && $bldgtype[$x][$y]!=42) || $class==0){
      echo "<form action=fbmlsuburb.php";
      if($_GET['lanes']==1 || $_GET['widthgm']>0) echo "?";
      if($_GET['lanes']==1) echo "lanes=1&";
      if($_GET['widthgm']>0) echo "widthgm=".$_GET['widthgm']."&heightgm=".$_GET['heightgm'];
      echo " method=post>"; //index.php?".$params."
      echo "<input type=hidden name=v value='".($x)."-".($y)."'>";
      $endform="</form>";
    }else{
      $_SESSION['btype']=$bldgtype[$x][$y];
      if($_SESSION['btype']>7) $_SESSION['building']=1;
      $endform="";
    }
    if($bldgruin[$x][$y]==6){$ruin="mr";} //mr is ruins
    else if($bldggeny[$x][$y]>0){$ruin="ml";} //ml is lit
    else{$ruin="md";} //md is dark
    echo '<input type=submit class="'.$ruin.'" value="';
    if($class==0) echo $x.",".$y.";\n";
    echo $bldgname[$x][$y].'">';
    echo $endform;
    echo '<!--'.$x.'-'.$y.'-->';

      if (($dies[$x][$y]+$injs[$x][$y])>0 && (hasAbility(15,$_SESSION['fid']) || hasAbility(23,$_SESSION['fid']))){
        if ($dies[$x][$y]+$injs[$x][$y]+$peds[$x][$y]>1) $surv="s";
        else $surv="";
        echo "<br><div class=f1>".($dies[$x][$y])."-".($injs[$x][$y])."-".($peds[$x][$y])." survivor".$surv." *</div>";
      }else if ($dies[$x][$y]+$injs[$x][$y]+$peds[$x][$y]>0){
        if ($dies[$x][$y]+$injs[$x][$y]+$peds[$x][$y]>1) $surv="s";
        else $surv="";
        echo "<br><div class=f3>".($dies[$x][$y]+$injs[$x][$y]+$peds[$x][$y])." survivor".$surv."</div>";
      }
      if ($zeds[$x][$y]>0){
        if ($zeds[$x][$y]>1) $zomb="s";
        else $zomb="";
        echo "<br><div class=fz>".$zeds[$x][$y]." zombie".$zomb."</div>";
        if($x==$_SESSION['x'] && $y==$_SESSION['y']){
          $peopleOpts.="<option value=z";
          if($_POST['target']=="z")$peopleOpts.=" SELECTED";
          $peopleOpts.="> a zombie";
        }
      }

    echo "</td>";
  }
  echo "</tr>";
}//loop x,y

echo "</table>";

//Mod Script
if($class==0){
  $addsstring=preg_replace('[<br />\s+]','\n',nl2br($bldgname[$_SESSION['x']][$_SESSION['y']]));
  echo "<p><form action=fbmlsuburb.php";
      if($_GET['lanes']==1) echo "?lanes=1";
      echo " method=post>"; //index.php?".$params."

  echo "X-Y:<input type=text size=4 name=v value='".$_SESSION['x']."-".$_SESSION['y']."'>";
  echo "<input type=submit value=Warp class=y></form>";
  echo "<form method=get>&nbsp;&nbsp;Map:<input type=text size=4 name=widthgm value='".$mapxsize."'>:<input type=text size=4 name=heightgm value='".$mapysize."'>";
  echo "<input type=submit value=Resize class=y></form></p>";

  echo "<p><form method=POST>";
  echo 'Name:<input type=text size=35 name=name value="'.$addsstring.'"> Type:<select name=type>';
  for($z=0;$z<=42;$z++){
    echo "<option value=".$z;
    if($_SESSION['btype']==$z) echo " SELECTED";
    echo ">".nameBuildingType($z)."</option>";
  }
  echo "</select> ";

  if($_SESSION['btype']>7 && $_SESSION['btype']<13) echo "Tile:<input name=tile type=text size=3 value=".$bldgtile[$_SESSION['x']][$_SESSION['y']].">(a-d)";
  if($_SESSION['btype']>33) echo "Tile:<input name=tile type=text size=3 value=".$bldgtile[$_SESSION['x']][$_SESSION['y']].">(a-i)";

  echo "<input type=submit value=Change class=y></form></p>";

  echo "<form><input type=submit value=Reflavor class=y></form>";
  if($_GET['lanes']==1){
    echo "<form><input type=hidden name='lanes' value=1><input type=submit value=Refresh class=y></form>";
    echo "<form action=fbmlsuburb.php><input type=submit value='Hide Lanes' class=y></form>";
  }else{
    echo "<form><input type=submit value=Refresh class=y></form>";
    echo "<form><input type=hidden name='lanes' value=1><input type=submit value='Show Lanes' class=y></form>";
  }
}

//Actions
//<!--a href=inventory.php class=y>Item Mod</a><a href=accounts.php class=y>User Mod</a--></p>";
//<a href= class=y>Wiki</a>

}

echo "<p><a href=index.php class=y>Return to normal view</a></div>";

//Format
echo "</td></tr></table>";

}else{ //isUser()

echo "<H1>Sign Up</H1>";
echo "<script language='JavaScript'>function checkUser(){  frames['checkframe'].location.href='checkname.php?name='+document.signup.newusername.value;}</script>";
echo "<P><font color=red>".$error."</font></P>";
echo "<P><FORM ACTION=index.php METHOD=POST target='iframe_canvas' name='signup'>";
echo "<fb:serverfbml><script type='text/fbml'><fb:fbml><fb:friend-selector name='friend_selector' idname='friend_selector_id' /></fb:fbml></script></fb:serverfbml>";
echo "<input type='hidden' name='city' value='1'>";
echo "<p style='padding:0px 16px'><b>Welcome to <s>Portland</s> DeadLand!</b> To join the action, choose your character's name and job. You can either play as a survivor of the outbreak, or you can become one of undead horde.</p>";
echo "<div align=center><TABLE class='gp'><TR><TD CLASS='slim' colspan=2><b>Character&nbsp;Name:</b></td><td><INPUT TYPE=text NAME=newusername VALUE='".$_SESSION['name']."' SIZE=20 MAXLENGTH=20><br></TD></TR>";
echo "<TR><TD CLASS='slim' colspan=2><b>Availability:</b></TD><TD><iframe src='checkname.php?name=".$_SESSION['name']."' name='checkframe' style='width:400px;height:60px;float:right;border:0px;margin:0px 8px; padding:0px;' class='mutual' frameborder='0'></iframe><a href='javascript:checkUser()' class='y'>Check&nbsp;username</a></TD></TR>";
echo "<tr><td class='slim' rowspan=4><b>Class:</b></td><td class='slim' style='background:#474'>Military:</td><td colspan=2><input type=radio name=class value=1><B>Private</B>. Starts with range training, a pistol and spare ammo.<br><input type=radio name=class value=2><B>Medic</B>. Starts with first-aid training, a medical kit and a pistol.<br><input type=radio name=class value=8><B>Scout</B>. Starts with parkour, a flare gun and binoculars.<br></td></tr>";
echo "<tr><td class='slim' style='background:#447'>Science:</td><td colspan=2>	<input type=radio name=class value=3><B>Lab Tech</B>. Starts with a DNA Extractor, and Lab Recognition.<br><input type=radio name=class value=4><B>Doctor</B>. Can diagnose others' injuries, and carries two first-aid kits.<br></td></tr>";
echo "<tr><td class='slim' style='background:#744'>Civilian:</td><td colspan=2>	<input type=radio name=class value=5><B>Law officer</B>. Starts with range training, a pistol, kevlar and a radio.<br><input type=radio name=class value=6><B>Firefighter</B>. Starts with a fire axe, a radio and axe training.<br><input type=radio name=class value=7><B>Consumer</B>. Starts with store recognition, a random weapon and phone.<br></td></tr>";
echo "<tr><td class='slim' style='background:#444;'>Zombie:<br><br><br></td>        <td colspan=2>        <input type=radio name=class value=9><B>Corpse</B>. Rigor mortis has given you stronger attacks. By starting the game as a zombie, you'll start off more effective in combat than survivors who become zombies later in the game.</td></tr></table></div>";
//echo "<h3>Your Details (optional)</h3><p>We don't need to know who you are, but if you want your real name and web page URL to be shown when people look at your profile, you can give them here, or add them later on.</p><p>You can also tell us your email address - this won't be shown on your profile, and won't be passed on to anyone else; we'll just use it if we need to contact you about your character, if you forget your password, or if there's any confusion about the identity of its controller. <b>If we don't have an email address for you and you forget your password, then you will never get your password.</b></p>";
echo "<div align=center>";
//echo "<TABLE class='gp'><TR><TD CLASS='slim'>Real Name:</TD><TD colspan=2><INPUT TYPE=realname NAME=realname VALUE='' SIZE=20></TD></TR>";
//echo "<TR><TD CLASS='slim'>Email address:</TD><TD><INPUT TYPE=text NAME=email VALUE='' SIZE=20></td><td></TD></TR>	<TR><TD CLASS='slim'>URL of your web site:</TD><TD><INPUT TYPE=text NAME=url VALUE='' SIZE=20></TD></TR>	<TR><TD CLASS='slim'>Do you want to be emailed<br> about major updates to DeadLand?</TD><TD><INPUT TYPE=radio NAME=mailout VALUE='y'> Yes<INPUT TYPE=radio NAME=mailout VALUE='n' SELECTED> No</TD></TR></TABLE>";
echo "<br><INPUT TYPE=submit VALUE='Sign Up' CLASS='sum'></div></FORM></P>";

}//isUser()

//Format
echo "<font color=3b5998>";
//echo "</body></html>";

?>