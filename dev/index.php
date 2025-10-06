<?php
//Header
//echo "<!DOCTYPE HTML PUBLIC -//W3C//DTD HTML 4.01 Transitional//EN><html>";

$play=0;
$wait=1;
$both=2;
$deadtown_status=$play;
$fbml="fbml";

//-----------------------------------------------------
// require is similar to include, only better. require_once prevents duplicate inclusion for sensitive libraries.
// Keep track of session variables (Must be called before data is sent)
require_once('facebook.php'); // Initialize Facebook API functions and variables
require('system_sessionstart.php');
require_once('facebook_config.php'); // Initialize API keys, require remote login

// More Initializations
echo "<!-- si -->";
require('system_init.php'); // Initialize SQL access
$mapxsize=3;
$mapysize=3;
echo "<!-- sg -->";
require('system_globals.php'); // Include global variables (permissions, delimiters, etc)
echo "<!-- sf -->";
require('system_functions.php'); // Include functions used within the game
echo "<!-- snu -->";
require('system_newuser.php'); // Handle New Users

//========================
// Webpage Start
//========================

//echo "<head><title>DeadTown - The City</title>";
//echo "<link rel=stylesheet href='zombie.css?v=1.0' type='text/css'/>";
echo "<!-- zc -->";
if($_SESSION['snow'])
include('zombiecss.php');
else
include('zombiecss.php');
//echo '<meta property="og:title" content="DeadTown"/><meta property="og:site_name" content="DeadTown"/><meta property="og:image" content="http://photos-h.ak.fbcdn.net/photos-ak-sf2p/v27562/47/392475342215/app_1_392475342215_9148.gif"/>';

if($deadtown_status>$play)
echo "<center><table width=251 border=0><tr><td><p style='text-align:justify;'>Hello <fb:name uid='".$user."' useyou='false' possessive='false' />! DeadTown is currently undergoing post-ZombieWalk renovations! Please remain patient, and check back tomorrow morning! Thank you for visiting! :)<br><img src='http://www.cursedtower.com/zombie/melissa-bacelar.jpg'></p></td></tr></table></center><br><br>";

echo "<font color=white>";

if($deadtown_status==$wait)
die();
//die("<br>".print_r($facebook));
//if($_SESSION['fid']==1008137126) echo print_r($_POST);

//Format
//echo '</head><body bgcolor=#3b5998>';
echo '<table border=0 bgcolor=#3b5998><tr><td>';

if ($cookie && strlen($_SESSION['fid'])<1) {
    $_SESSION['fid']=$cookie['uid'];
}

 ?>

    <div id="fb-root"></div>
    <script src="http://connect.facebook.net/en_US/all.js"></script>
<?
if(!strlen($_GET['senditem'])>0 || !is_numeric($_GET['sendto'])){

  echo "<!-- sse -->";
  require('system_session.php'); // Update Session Vars

}

if(strlen($_GET['senditem'])>0 && is_numeric($_GET['sendto'])){ //Facebook User is sending an item!

include('system_senditem.php');

}else if($_GET['friends']!=1){ //User information exists!

if(is_numeric($_SESSION['fid']) && $_SESSION['fid']>0 && $_SESSION['hp']>-1){
  echo "<!-- ssk -->";
  require('system_skills.php'); // Function to acquire skill list
  getSkills($_SESSION['fid']); // Acquire user skills
  echo "<!-- sw -->";
	require('system_weapons.php'); // Acquire weapon status for attacks
  echo "<!-- sst -->";
	require('system_stand.php'); // Handle standing
  if($_SESSION['hp']==0){
	echo "<!-- ssen -->";
	require('system_sense.php'); // Handle others' actions
  }else{
	echo "<!-- sa -->";
	require('system_actions.php'); // Handle form actions? (login, refresh, movement, chat, admin)
	echo "<!-- si -->";
	require('system_inventory.php'); // Acquire item lists
  }
  echo "<!-- i -->";

echo "<fb:mobile>Sorry folks! DeadTown is not yet mobile. Check back in a few weeks!</fb:mobile>";

//Format
echo "<table width=100%><tr><td class=cp>";

//Locale
echo "<div class='fm'><table class='c fxMap' cellspacing=0>";
echo "<tr><td colspan=3 class=sb><center>".nameSuburb($_SESSION['x'],$_SESSION['y'])."</center></td></tr>";

if(($_SESSION['ap']<1 || $_SESSION['ip']<1) && $_SESSION['class']>0){ //out of session points
  if($_SESSION['alive']==1) echo "<tr><td height=300>You are asleep.</td></tr>";
  else echo "<tr><td height=300>You cannot think any more.</td></tr>";

}else{ //If not tired
for($y=$_SESSION['y']-1;$y<$_SESSION['y']+2;$y++){ //Show map
  echo "<tr>";
  for($x=$_SESSION['x']-1;$x<$_SESSION['x']+2;$x++){
    if($bldgname[$x][$y]=="") $bldgname[$x][$y]="Border";
    if(!hasAbility(10,$_SESSION['fid']) && $bldgtype[$x][$y]==30) $bldgtype[$x][$y]=23; //Doesn't Recognize ZomboCom
    echo "<td class='b c".$bldgtype[$x][$y].$bldgtile[$x][$y]."'>"; //building type 8 - Cathedral?
    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $_SESSION['inside']==1 && !($bldgtype[$x][$y]==$_SESSION['bldg'] && $bldgtype[$x][$y]<13)){
      echo "<div class='fog'></div>";
    }
    echo "<div class='building'></div>";
    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $bldgname[$x][$y]!="Border" && $bldgtype[$x][$y]!=42){ //42=river
      echo "<form action=index.php method=post><input type=hidden name=fid value='".$_SESSION['fid']."'>"; //index.php?".$params."
      echo "<input type=hidden name=v value='".($x)."-".($y)."'>";
      echo "<input type=hidden name=btype value='".$_SESSION['btype']."'>";
    }
    if($bldgruin[$x][$y]==6){$ruin="mr";} //mr is ruins
    else if($bldggeny[$x][$y]>0 && $bldggen[$x][$y]>0){$ruin="ml";} //ml is lit
    else{$ruin="md";} //md is dark
    if($x==$_SESSION['x'] && $y==$_SESSION['y'] && $_SESSION['xp']==0)
      $urhere="\n[You Are Here]";
    else
      $urhere="";
    //if(hasitem(3))
      //$coords=$x.",".$y.";\n"; //GPS for the map
    echo '<input type=submit class="'.$ruin.'" value="'.$coords.$bldgname[$x][$y].$urhere.'">';
    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $bldgname[$x][$y]!="Border") echo "</form>";
    echo '<!--'.$x.'-'.$y.'-->';

    if ($_SESSION['cades']>0 && $_SESSION['cades']<50){
      $cadeOpts="<option value=b";
      if($_POST['target']=="b")$cadeOpts.=" SELECTED";
      $cadeOpts.="> the barricades";
    }
    if ($_SESSION['genhp']>0 && $x==$_SESSION['x'] && $y==$_SESSION['y'] && $_SESSION['inside']==1){
      $radioOpts.="<option value=g";
      if($_POST['target']=="g")$radioOpts.=" SELECTED";
      $radioOpts.="> the generator";
    }
    if ($_SESSION['radio']>0 && $_SESSION['inside']==1){
      $radioOpts.="<option value=r";
      if($_POST['target']=="r")$radioOpts.=" SELECTED";
      $radioOpts.="> the radio";
    }
    if ($_SESSION['tree']>0 && $_SESSION['inside']==1){
      $radioOpts.="<option value=h";
      if($_POST['target']=="h")$radioOpts.=" SELECTED";
      $radioOpts.="> the tree";
    }
    if ($_SESSION['lights']>0 && $_SESSION['inside']==1){
      $radioOpts.="<option value=i";
      if($_POST['target']=="i")$radioOpts.=" SELECTED";
      $radioOpts.="> the lights";
    }
    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $_SESSION['inside']==1 && !($bldgtype[$x][$y]==$_SESSION['bldg'] && $bldgtype[$x][$y]<13)){
      //don't show people
    }else{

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
    } //show peoples
    echo "</td>";
  }
  echo "</tr>";
}//loop x,y
}//out of session points

echo "</table>";

//Tutorial
if($_SESSION['xp']==0)
echo "<small>Click the name of a nearby block to travel there.</small>";

//Stats
echo "<p class=gt>You are <a href=".$fbml."profile.php?id=".$_SESSION['fid']."><b>".$_SESSION['name']."</b></a>";
if($_SESSION['alive']==0){echo ", and you are a <b>zombie</b>";}
echo ". You have <b>".$_SESSION['hp']."</b> Hit Points and <b>".$_SESSION['xp']."</b> Experience Points.";
if($_SESSION['class']==0){
    echo "<span class=ap> You are an Admin, and have unlimited AP.</span></p>";
}else if($_SESSION['donated']==1){
    echo "<span class=ap> You have been Upgraded, and have unlimited AP.</span></p>";
}else{
  if($_SESSION['ap']<10){
    echo "<span class=apw>";
  }else{
    echo "<span class=ap>";
  }
  echo " You have <b>".$_SESSION['ap']."</b> Action Points remaining.</span></p>";
  //echo "(0 hours to 50 AP)";
}

//Actions

echo "<p>";
  echo '<iframe src="http://www.facebook.com/plugins/like.php?href=http%3A%2F%2Fwww.facebook.com%2Fapps%2Fapplication.php%3Fid%3D392475342215&layout=button_count&show_faces=false&width=450&action=like&colorscheme=dark&height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:300px; height:21px;" allowTransparency="true"></iframe>';

echo "</p><p>";

echo "<a href=".$fbml."skills.php class=y>Buy Skills</a>";
echo "<a href=".$fbml."profile.php?mode=edit&id=".$_SESSION['fid']." class=y>Settings</a>";
echo "<a href=".$fbml."contacts.php class=y>Contacts</a>";
echo "<a href='http://apps.facebook.com/deadtown/?friends=1' class=y target=_top>Invite Friends</a>";

echo "</p><p>";

echo "<a href='".$fbml."stats.php?stats=1' class=y>Game Stats</a>";
echo "<a href='http://www.facebook.com/apps/application.php?id=392475342215' class=y target=_top>News</a>";
echo "<a href='".$fbml."bugs.php' class=y>Report Bug</a>";
echo "<a href='https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=KMNMDCZHGKMNU' class=y>Donate</a>";

echo "</p><p>";

echo "<a href='".$fbml."instructions.php' class=y>How to Play</a>";
echo "<a href=".$fbml."faq.php class=y>FAQ</a>";
echo "<a href='".$fbml."stats.php?map=1' class=y>Portland Map</a>";

//Fullscreen button
/*
if(isset($_SERVER["HTTP_REFERER"]) && substr($_SERVER["HTTP_REFERER"], 0,25)=="http://apps.facebook.com/"){
    ?><a target="_top" href = 'http://www.cursedtower.com/zombie' class=y>FullScreen Mode</a><?php
}else{
    ?><a target="_top" href = 'http://apps.facebook.com/deadtown' class=y>Exit FullScreen</a><?php
}
*/

//Admin buttons
if($_SESSION['class']==0){
  echo "</p><p><a href=".$fbml."suburb.php class=y>Map GM</a>";
  echo "<a href=".$fbml."requests.php class=y>Dailies</a>";

//  echo "<a href=".$fbml."inventory.php class=y>Item GM</a><a href=accounts.php class=y>User GM</a>";
  echo "</p>";
}

//<a href=".$fbml." class=y>Wiki</a>

echo "</div><div class='usables'></div>";

//Format
echo "</td><td class=gp2>";

//Description
echo "<div class=gt>";
if(($_SESSION['ap']<1||$_SESSION['ip']<1) && $_SESSION['class']>0){
  if($_SESSION['alive']==0 && $_SESSION['fid']!=1008137126){
    echo "The exertions of the day have numbed your clouded brain. You stand where you were, swaying slightly.";
  }else{
    echo "Exhausted, you can go no further.";
  }
}else{ //AP/IP considerations
  echo "You are ".nameSide()." <b>".nameBuilding($_SESSION['x'],$_SESSION['y'])."</b>".nameBuildingExtra($_SESSION['genned'],$_SESSION['bldg']).".";
  if($_SESSION['building']==1){
    echo nameRuins($ruinlevel,$_SESSION['btype'],$_SESSION['ruinedfor']);
    echo nameBarricade($_SESSION['cades']);
    $generat=nameGenerator($_SESSION['gengas'],$_SESSION['genhp'],$_SESSION['radio'],$_SESSION['station']);
  }
if(strlen($listRoomies)>0)
  echo nameRoomies($listRoomies);

if($_SESSION['inside']==1){
  echo $generat; //void if not near building
  echo nameDecor();
}else if($_SESSION['gengas']>0)
  echo "<br><br>Lights are on inside".nameOutsideDecor().".";

  echo nameSpray($_SESSION['spray']);

if($zedsin>0)
  echo nameZeds($zedsin,$listZeds);

if($deadsin>0)
  echo nameDeads($deadsin,$listBodies);

}//countAP
echo "</div>";

//Response
if(strlen($_SESSION['action'])>0 && ($_SESSION['ap']<1 || $_SESSION['ip']<1) && $_SESSION['class']>0){
$cache=readcache($_SESSION['last_access']);
if(strlen($cache)>0 || strlen($_SESSION['infectiondmg'])>0)
  echo "<p><b>Since your last turn:</b></p><ul>".$cache.$_SESSION['infectiondmg']."</ul>";
//Acquire and display recent events
  echo "<p class=gamemessage><b>".$_SESSION['action']."</b></p>";
}

//PingWarnings
if(($_SESSION['ip']<10 && $_SESSION['ip']>0)){

echo "<p><b>Warning: You only have ".$_SESSION['ip']." moves left today.</b></p><p style=''>In order to keep the server running smoothly and to prevent multi-character abuse, players are only allowed to hit the DeadTown site 160 times from a single machine (or IP address), per day. Either:- </p><ul><li> you've used your limit up yourself,</li><li> you're sharing a computer or a network with someone who's used up the IP address's limit, or </li><li> you're using an ISP (such as AOL) that reuses a very small range of IP addresses.</li></ul>See the <a href='faq.php#iplimit'>FAQ</a> for a fuller explanation of this, and some workarounds if it's your ISP's problem.<p></p><p class=gt>You might like to use your last few turns to get this character to safety.</p><br>";
}

if($_SESSION['ap']<1 && $_SESSION['class']>0){

  echo "<p><b>You have run out of Action Points.</b></p><p style=''>Action Points are restored at the rate of one every half hour, [assuming you don't refresh the page] - check back later in the day, or tomorrow, to continue.</p>";

}else if($_SESSION['ip']<1){

  echo "<p><b>Your IP address has accessed this server too many times today.</b></p><p style=''>In order to keep the server running smoothly and to prevent multi-character abuse, players are only allowed to hit the DeadTown site 160 times from a single machine (or IP address), per day. Either:- </p><ul><li> you've used your limit up yourself,</li><li> you're sharing a computer or a network with someone who's used up the IP address's limit, or </li><li> you're using an ISP (such as AOL) that reuses a very small range of IP addresses.</li></ul> See the <a href='faq.php#iplimit'>FAQ</a> for a fuller explanation of this, and some workarounds if it's your ISP's problem.<p></p> <p class=gt>If you donate $5 or more to support the server, you will have no IP restrictions.<br><br> Otherwise, check back tomorrow.</p>";

}else{ // Session AP / IP < 1
$cache=readcache($_SESSION['last_access']);
if(strlen($cache)>0 || strlen($_SESSION['infectiondmg'])>0)
  echo "<p><b>Since your last turn:</b></p><ul>".$cache.$_SESSION['infectiondmg']."</ul>";
//Acquire and display recent events
if(strlen($_SESSION['action'])>0) echo "<p class=gamemessage><b>".$_SESSION['action']."</b></p>";
  //encumbrance check;
  if($_SESSION['weight']>99) echo "<i>You are now fully encumbered - you cannot pick up anything else until you drop or use some of the items you're carrying.</i>";

//Inventory
echo "<p>Possible actions:</p>";

if($_SESSION['hp'] < 1){

echo "<div class=fl><form class=a method=post action='index.php?rise'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Stand up' class=m type=submit> (This costs ".(10-($_SESSION['anklegrab']*9)+($_SESSION['headshotted']*5))." AP)</form></div>";

echo "<div class=fl><form class=a method=post action=index.php><input type=hidden name=fid value='".$_SESSION['fid']."'><input value=Refresh class=m type=submit></form></div>";

}else{ //if($_SESSION['hp'] < 1){
//---------------------------------------------------------------------------------
if($_SESSION['class']==0 && $_SESSION['alive']==1)
echo "<div class=fl><form class=a method=post action=index.php?die><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Turn Undead' class=m type=submit></form></div>";
else if($_SESSION['class']==0)
echo "<div class=fl><form class=a method=post action=index.php?die><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Revive Self' class=m type=submit></form></div>";

//Enter, Leave, Jump---------------------------------------------------------------
if($_SESSION['building']==1){
  $area=" the ".nameBuildingType($_SESSION['bldg']);
  echo "<div class=fl>";
  if($_SESSION['inside']==1)
    echo "<form action=index.php?out method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Leave".$area."'>";
  else
    echo "<form action=index.php?in method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Enter".$area."'>";
  echo "</form></div>";
}

if($_SESSION['alive']==1 && $_SESSION['inside']==1 && ($_SESSION['bldg']==(17) || $_SESSION['bldg']==(23) || $_SESSION['bldg']==(26) || $_SESSION['bldg']==(30)) && substr($_SERVER['QUERY_STRING'],0,4)!='jump')
echo "<div class=fl><form action=index.php?jump method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m value='Jump from the roof'></form></div>"; //Jump from towers

if($_SESSION['alive']==1 && $_SESSION['inside']==1 && ($_SESSION['bldg']==(17) || $_SESSION['bldg']==(23) || $_SESSION['bldg']==(26) || $_SESSION['bldg']==(30)) && substr($_SERVER['QUERY_STRING'],0,4)=='jump')
echo "<div class=fl><form action=index.php?reallyjump method=post class=a><input type=hidden name=jump value=1><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m value='Really jump from the roof'></form></div>"; //Jump from towers

//Doors - Barricade----------------------------------------------------------------
if(($_SESSION['alive']==1 || ($_SESSION['alive']==0 && $_SESSION['memories']==1)) && $_SESSION['building']==1 && $_SESSION['ruin']==0 && $_SESSION['cades']==0)
echo "<div class=fl><form action=index.php?close method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Close the doors'></form></div>";

if($_SESSION['alive']==0 && $_SESSION['building']==1 && $_SESSION['cades']==255){
  if($_SESSION['memories']==1)
  echo "<div class=fl><form action=index.php?open method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Open the doors'></form></div>";
  else if($_SESSION['inside']==0)
  echo "<div class=fl><form action=index.php?smash method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Smash open the doors'> (10 AP)</form></div>";
}

if(hasItem(24) && $_SESSION['inside']==1 && $_SESSION['ruin']==0 && ($_SESSION['cades']==0 || $_SESSION['cades']==255))
echo "<div class=fl><form class=a method=post action='index.php?pipe'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Block the doors with a pipe' class=m type=submit></form></div>";

if($_SESSION['alive']==1 && $_SESSION['inside']==1 && $_SESSION['construction']==1 && $_SESSION['ruin']==0)
echo "<div class=fl><form action=index.php?barricade method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Barricade'></form></div>";

//Access ZomboCom - Manufacture Syringe--------------------------------------------
if($_SESSION['inside']==1 && $_SESSION['bldg']==30 && $_SESSION['Coins']>0 && $_SESSION['genned']>0){
$coins=$_SESSION['Coins'];
switch(true){
  case($coins>=100): $vend="<option value=9>Revival Needle [100]</option>";
  case($coins>=75): $vend="<option value=5>Cell Phone [75]</option>".$vend;
  case($coins>=50): $vend="<option value=103>Energy Drink [50]</option>".$vend;
  case($coins>=45): $vend="<option value=15>Can of Fuel [45]</option>".$vend;
  case($coins>=40): $vend="<option value=10>Flare Gun [40]</option>".$vend;
  case($coins>=35): $vend="<option value=3>GPS Unit [35]</option>".$vend;
  case($coins>=30): $vend="<option value=13>Revolver Clip [30]</option>".$vend;
  case($coins>=25): $vend="<option value=6>DNA Scanner [25]</option>".$vend;
  case($coins>=20): $vend="<option value=36>Spraypaint [20]</option>".$vend;
  case($coins>=15): $vend="<option value=1>First Aid Kit [15]</option>".$vend;
  case($coins>=10): $vend="<option value=14>Shotgun Shell [10]</option>".$vend;
  case($coins>=5): $vend="<option value=34>Portland Beer [5]</option>".$vend;
//  case(isHalloween() && $coins>0): $vend="<option value=50>Stale Candy [1]</option>".$vend;
}
if(strlen($vend)>0) echo "<div class=fl><form class=a method=post action='index.php?vend'><input type=submit class=m value='Use Vending Machine'> for <select name=vend>".$vend."</select></form></div>";
}

if($_SESSION['inside']==1 && $_SESSION['bldg']==30){
echo "<div class=fl><form class=a method=post action='index.php?zcmap'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Access ZomboNet' class=m type=submit></form></div>";

if($_SESSION['zombonet']==1)
echo "<div class=fl><form class=a method=post action='index.php?syringe'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Manufacture Syringe' class=m type=submit> (20 AP)</form></div>";
}

//Search---------------------------------------------------------------------------
if($_SESSION['alive']==1 && $_SESSION['weight']<100){
echo "<div class=fl><form action=index.php?search method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m value='Search";
if(hasAbility(16,$_SESSION['fid']) && $_SESSION['bldg']==9 && $_SESSION['inside']==1){
echo "'><select name=store>";
echo "<option value=b>the Book Store</option>";
echo "<option value=d";
 if($_POST['store']=='d') echo " SELECTED";
 echo ">the Drug Store</option>";
echo "<option value=g";
 if($_POST['store']=='g') echo " SELECTED";
 echo ">the Gun Store</option>";
echo "<option value=h";
 if($_POST['store']=='h') echo " SELECTED";
 echo ">the Hardware Store</option>";
echo "<option value=l";
 if($_POST['store']=='l') echo " SELECTED";
 echo ">the Liquor Store</option>";
echo "<option value=s";
 if($_POST['store']=='s') echo " SELECTED";
 echo ">the Sports Store</option>";
echo "<option value=t";
 if($_POST['store']=='t') echo " SELECTED";
 echo ">the Technology Store</option>";
if(isHalloween()){
 echo "<option value=c";
 if($_POST['store']=='c') echo " SELECTED";
 echo ">the Candy Store</option>";
}
echo "</select>";
}else echo " the area'>";
echo "<select name=times><option value=1>Once</option>";
if($_SESSION['ap']>=2){
echo "<option value=2";
if($_POST['times']==2) echo " SELECTED";
echo ">Twice</option>";
}
if($_SESSION['ap']>=3){
echo "<option value=3";
if($_POST['times']==3) echo " SELECTED";
echo ">Thrice</option>";
}
if($_SESSION['ap']>=4){
echo "<option value=4";
if($_POST['times']==4) echo " SELECTED";
echo ">4 Times</option>";
}
if($_SESSION['ap']>=5){
echo "<option value=5";
if($_POST['times']==5) echo " SELECTED";
echo ">5 Times</option>";
}
if($_SESSION['ap']>=10){
echo "<option value=10";
if($_POST['times']==10) echo " SELECTED";
echo ">10 Times</option>";
}
echo "</select></form></div>";
}
//Clean Bloodstains - Dump Body - Repairs -----------------------------------------
if($_SESSION['alive']==1 && $_SESSION['inside']==1 && $_SESSION['construction']==1){

if($_SESSION['genhp']>0 && $_SESSION['genhp']<5 && hasItem(38))
echo "<div class=fl><form action=index.php?fixgen method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Fix the Generator'></form></div>";

if($_SESSION['radio']>0 && $_SESSION['radio']<5)
echo "<div class=fl><form action=index.php?fixrad method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Fix the Transceiver'></form></div>";

if($_SESSION['ruin']>0 && $_SESSION['ruinedfor']>1) $repap=" (".$_SESSION['ruinedfor']." AP)";

if($_SESSION['ruin']==6)
echo "<div class=fl><form action=index.php?repair method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Repair building damage'>".$repap."</form></div>";
}else if($_SESSION['alive']==1 && $_SESSION['inside']==1 && $_SESSION['ruin']>0 && $_SESSION['ruin']<6){
echo "<div class=fl><form action=index.php?repair method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Repair building damage'></form></div>";
}

if($_SESSION['inside']==1 && $_SESSION['alive']==1 && $_SESSION['deadsin']>0){
echo "<div class=fl><form class=a method=post action='index.php?dump'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Dump a body outside' class=m type=submit>";
if($_SESSION['bldg']>34 && $_SESSION['bldg']<42) echo " (5 AP)";
echo "</form></div>";
}
//Speak - Graffiti - Broadcast - Retune--------------------------------------------
if(strlen($peopleOpts)>0){ //someone to talk to
  if($_SESSION['alive']==1 || ($_SESSION['alive']==0 && hasAbility(36,$_SESSION['fid']))){
    echo "<div class=fl><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=text name=speech maxlength=255><input type=submit class=m name=talktype value=Speak></form></div>";
  } else if($_SESSION['alive']==0){
    echo "<form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><select name=speech><option value=zs1> Graagh.</option><option value=zs2> Graaaagh!</option><option value=zs3> Grrrh.</option><option value=zs4> Grh.</option><option value=zs5> Mrh?</option><option value=zs6> Brnhr.</option></select><input class=m value=Speak type=submit></form>";
  } //alive
} //peopleopts>0

if($_SESSION['alive']==1 && hasItem(36)) echo "<div class=fl><form action=index.php?graffiti method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=text name=graffiti maxlength=50><input type=submit class=m name=talktype value=Graffiti></form></div>";

/*
if($_SESSION['alive']==1 && strlen($radioOpts)>0){
    echo "<div class=fl><form action='index.php?broadcast' method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input maxlength=60 name=broadcast type=text><input class=m value=Broadcast type=submit></form></div>";

    echo "<div class=fl><form action='index.php?retune' method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m value='Retune Transmitter' type=submit></form></div>";
}
*/

//Feed - Groan - Gesture-----------------------------------------------------------
if($_SESSION['alive']==0 && $deadsin>0 && $_SESSION['digestion']==1)
echo '<div class=fl><form action="index.php?feed" method=post class=a><input class=m value="Feed on a corpse" type=submit></form></div>';

if($_SESSION['alive']==0 && $_SESSION['ransack']==1 && $_SESSION['ruin']<1)
echo "<div class=fl><form action='index.php?ransack' method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m name=talktype value='Ransack building'></form></div>";
else if($_SESSION['alive']==0 && $_SESSION['ransack']==1 && $_SESSION['ruin']<6)
echo "<div class=fl><form action='index.php?ransack' method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m name=talktype value='Ruin building'> (5 AP)</form></div>";

/*
if($_SESSION['alive']==0 && $_SESSION['groan'])
echo "<div class=fl><form action='index.php?groan' method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m name=talktype value='Groan'></form></div>";

if($_SESSION['alive']==0 && $_SESSION['gesture'])
echo "<div class=fl><form action='index.php?gesture' method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m name=talktype value='Gesture'> to <select><option>yourself</option></select></form></div>";
*/

//Attack---------------------------------------------------------------------------
if(strlen($peopleOpts)+strlen($cadeOpts)+strlen($radioOpts)>0) echo "<div class=fl><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit value=Attack class=m>&nbsp;<select name=target>".$peopleOpts.$cadeOpts.$radioOpts."</select> with&nbsp;<select name=weapon>".$_SESSION['weaponOpts']."</select></form></div>";

echo $_SESSION['siteQueue']; //System_Inventory

if($_POST['num']>1) $dropopt=" SELECTED";

if(strlen($itemOpts)>0) echo "<p><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value=Drop><select name=num><option value=1>one<option value=50".$dropopt.">all</select><select name=drop><option> -----".$itemOpts."</select> (0 AP)</form></td></tr></table>";

} //end if($_SESSION['hp'] < 1)

} //end if($_SESSION['ap'] < 1)

//Format
echo "</td></tr></table>";

}else{ //isUser()

$username=$facebook->api_client->fql_query('SELECT concat(first_name," ",last_name) FROM user WHERE uid = ' . $user);
foreach($username AS $name){
    $_SESSION['name']=implode($name);
}

echo "<H2>Sign Up</H2>";
echo "<P><FORM ACTION=index.php METHOD=POST name='signup'><input type=hidden name=fid value='".$_SESSION['fid']."'>";
//echo "<fb:serverfbml><script type='text/fbml'><fb:fbml><fb:friend-selector name='friend_selector' idname='friend_selector_id' /></fb:fbml></script></fb:serverfbml>";
echo "<input type='hidden' name='city' value='1'>";
if(strlen($error)>0)
    echo "<P><font color=red>".$error."</font></P>";
else
    echo "<p style='padding:0px 16px'><b>Welcome to <s>Portland</s> DeadTown!</b> To join the action, choose your character's name and job. You can either play as a survivor of the outbreak, or you can become one of undead horde.</p>";
echo "<div align=center><TABLE class='gp'><TR><TD CLASS='slim' colspan=2><b>Character&nbsp;Name:</b></td><td><INPUT TYPE=text NAME=newusername VALUE='".$_SESSION['name']."' SIZE=20 MAXLENGTH=20><br></TD></TR>";

//echo "<script language='JavaScript'>function checkUser(){frames.['checkframe'].location.href='http://cursedtower.com/zombie/checkname.php?name='+document.signup.newusername.value;}</script>";
//echo "<TR><TD CLASS='slim' colspan=2 height=75><b>Availability:</b><br><br><a href='' onclick='javascript:checkUser();' target='checkframe' class='y'><font color=white>Check&nbsp;username</font></a></TD><TD><iframe src='http://cursedtower.com/zombie/checkname.php?name=".$_SESSION['name']."' name='checkframe' style='width:450px;height:60px;float:right;border:0px;margin:0px 8px; padding:0px;' class='mutual' frameborder='0'></iframe></TD></TR>";

echo "<tr><td class='slim' rowspan=4><b>Class:</b></td><td class='slim' style='background:#474'>Military:</td><td colspan=2>";
echo "<input type=radio name=class value=1><B>Private</B>. Starts with range training, revolver and spare ammo.<br>";
echo "<input type=radio name=class value=2><B>Medic</B>. Starts with first-aid training, revolver and a med-kit.<br>";
echo "<input type=radio name=class value=8><B>Scout</B>. Starts with parkour, flare gun and binoculars.<br>";
echo "</td></tr>";
echo "<tr><td class='slim' style='background:#447'>Science:</td><td colspan=2>";
echo "<input type=radio name=class value=3><B>Lab Tech</B>. Starts with a DNA Extractor, and Lab Recognition.<br>";
echo "<input type=radio name=class value=4><B>Doctor</B>. Can diagnose injuries. Starts with two med-kits.<br>";
echo "<input type=radio name=class value=9><B>Engineer</B>. Starts with Construction, Crowbar, and a GPS Unit.<br>";
echo "</td></tr>";
echo "<tr><td class='slim' style='background:#744'>Civilian:</td><td colspan=2>";
echo "<input type=radio name=class value=5><B>Officer</B>. Starts with range training, revolver, radio and kevlar.<br>";
echo "<input type=radio name=class value=6><B>Firefighter</B>. Starts with a fire axe, a radio and axe training.<br>";
echo "<input type=radio name=class value=7><B>Consumer</B>. Starts with store knowledge, melee weapon and phone.<br>";
echo "<input type=radio name=class value=10><B>Punk</B>. Starts with a baseball bat, spray can, and tagging.<br>";
echo "<input type=radio name=class value=11><B>Convict</B>. Starts with a lead pipe and body-building.<br>";
echo "</td></tr>";
echo "<tr><td class='slim' style='background:#444;'>Zombie:<br><br><br></td><td colspan=2>";
echo "<input type=radio name=class value=20><B>Corpse</B>. Rigor mortis has given you stronger attacks.<br>";
echo "<input type=radio name=class value=21><B>Fresh Meat</B>. Lurching Gait allows you to move twice as fast.<br>";
echo "<input type=radio name=class value=22><B>Scavenger</B>. Digestion allows you heal by eating your prey.<br>";
echo "<input type=radio name=class value=23><B>Rotter</B>. Brain Rot makes you difficult to revive.<br>";
echo "<input type=radio name=class value=24><B>Hunter</B>. Scent Fear allows you to single out the wounded.<br>";
echo "<input type=radio name=class value=25><B>Test Subject</B>. Memories of Life allows you to open doors easily.<br>";
echo "<input type=radio name=class value=26><B>Bitten Convict</B>. Starts with a lead pipe and body-building.<br>";
echo "</td></tr>";
echo "<tr><td colspan=3 style='background:#444;'>By starting the game as a zombie, you'll start off more effective in combat against the living than survivors who become zombies later in the game.</td></tr>";
echo "</table></div>";

//echo "<h3>Your Details (optional)</h3><p>We don't need to know who you are, but if you want your real name and web page URL to be shown when people look at your profile, you can give them here, or add them later on.</p><p>You can also tell us your email address - this won't be shown on your profile, and won't be passed on to anyone else; we'll just use it if we need to contact you about your character, if you forget your password, or if there's any confusion about the identity of its controller. <b>If we don't have an email address for you and you forget your password, then you will never get your password.</b></p>";
echo "<div align=center>";
//echo "<TABLE class='gp'><TR><TD CLASS='slim'>Real Name:</TD><TD colspan=2><INPUT TYPE=realname NAME=realname VALUE='' SIZE=20></TD></TR>";
//echo "<TR><TD CLASS='slim'>Email address:</TD><TD><INPUT TYPE=text NAME=email VALUE='' SIZE=20></td><td></TD></TR>	<TR><TD CLASS='slim'>URL of your web site:</TD><TD><INPUT TYPE=text NAME=url VALUE='' SIZE=20></TD></TR>	<TR><TD CLASS='slim'>Do you want to be emailed<br> about major updates to DeadTown?</TD><TD><INPUT TYPE=radio NAME=mailout VALUE='y'> Yes<INPUT TYPE=radio NAME=mailout VALUE='n' SELECTED> No</TD></TR></TABLE>";
echo "<INPUT TYPE=submit VALUE='Sign Up' CLASS='sum' STYLE='Margin:5px;'></div></FORM></P>";

}//isUser()

}//friends invite

if($_GET['friends']==1){
if($_SESSION['alive']==1) $response="fight for survival in";
else $response="undead hordes of";
$sql="select fid from Users order by fid";
$result=mysql_query($sql) or die(mysql_error);
while($row=mysql_fetch_array($result)){
  if(strlen($UserStr)>0) $UserStr.=",";
  $UserStr.=$row['fid'];
}
?>

<fb:request-form method="post" action="index.php" type="DeadTown" invite="true" content="Join the <?php echo $response; ?> post-apocalyptic Portland today!<fb:req-choice url='http://apps.facebook.com/deadtown/' ' label='Accept' />">
<fb:multi-friend-selector exclude_ids="<?php echo $UserStr; ?>" actiontext="Invite your friends to try DeadTown." rows="3" showborder="true" />
</fb:request-form>

<!-- ---------------------------------------------------- -->
<script src="http://static.ak.connect.facebook.com/js/api_lib/v0.4/FeatureLoader.js.php" type="text/javascript"></script>
<script type="text/javascript">
    FB_RequireFeatures(
        ["CanvasUtil"],
        function(){
                 FB.XdComm.Server.init('./xd_receiver.html');
                 FB.CanvasClient.startTimerToSizeToContent();
        }
    );
</script>

<script type="text/javascript">
    FB_RequireFeatures(["XFBML"], function(){ FB.Facebook.init("ccfe87ae5147e49dc07f840dd3cd48a1","./xd_receiver.html"); });
</script>
<?php
} //friends==1

//Format
//echo "</body></html>";

?><font color="#3b5998">