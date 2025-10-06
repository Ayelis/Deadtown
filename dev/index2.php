<?php
//-----------------------------------------------------
// require is similar to include, only better. require_once prevents duplicate inclusion for sensitive libraries.
// Keep track of session variables (Must be called before data is sent)
require_once('facebook.php'); // Initialize Facebook API functions and variables
require('system_sessionstart.php');
require_once('facebook_config.php'); // Initialize API keys, require remote login

// More Initializations
require('system_init.php'); // Initialize SQL access
$mapxsize=3;
$mapysize=3;
require('system_globals.php'); // Include global variables (permissions, delimiters, etc)
require('system_functions.php'); // Include functions used within the game
require('system_newuser.php'); // Handle New Users

//========================
// Webpage Start
//========================

//Header
echo "<!DOCTYPE HTML PUBLIC -//W3C//DTD HTML 4.01 Transitional//EN><html>";
echo "<head><title>DeadTown - The City</title><link rel=stylesheet href=zombie.css>";
echo '<meta property="og:title" content="DeadTown"/><meta property="og:site_name" content="DeadTown"/><meta property="og:image" content="http://photos-h.ak.fbcdn.net/photos-ak-sf2p/v27562/47/392475342215/app_1_392475342215_9148.gif"/>';

//Format
echo '</head><body bgcolor=#3b5998>';

if ($cookie && strlen($_SESSION['fid'])<1) {
    $_SESSION['fid']=$cookie['uid'];
} ?>

    <div id="fb-root"></div>
    <script src="http://connect.facebook.net/en_US/all.js"></script>
<?
require('system_session.php'); // Update Session Vars

if($_GET['friends']!=1){

if(is_numeric($_SESSION['fid']) && $_SESSION['fid']>0 && $_SESSION['hp']>-1){

require('system_skills.php'); // Function to acquire skill list
getSkills($_SESSION['fid']); // Acquire user skills

	require('system_weapons.php'); // Acquire weapon status for attacks
	require('system_stand.php'); // Handle standing
if($_SESSION['hp']==0){
	require('system_sense.php'); // Handle others' actions
}else{
	require('system_actions.php'); // Handle form actions? (login, refresh, movement, chat, admin)
	require('system_inventory.php'); // Acquire item lists
}

//Format
echo "<table width=100%><tr><td class=cp>";

//Locale
echo "<div class='fm'><table class='c fxMap' cellspacing=0>";
echo "<tr><td colspan=3 class=sb><center><nobr>".nameSuburb($_SESSION['x'],$_SESSION['y'])."</nobr></center></td></tr>";

$_SESSION['btype']=$bldgtype[$_SESSION['x']][$_SESSION['y']];
if($_SESSION['btype']>7) $_SESSION['building']=1;

if(($_SESSION['ap']<1 || $_SESSION['ip']<1) && $_SESSION['class']>0){ //out of session points
  if($_SESSION['alive']==1) echo "<tr><td height=300>You are asleep.</td></tr>";
  else echo "<tr><td height=300>You cannot think any more.</td></tr>";

}else{ //If not tired
for($y=$_SESSION['y']-1;$y<$_SESSION['y']+2;$y++){ //Show map
  echo "<tr>";
  for($x=$_SESSION['x']-1;$x<$_SESSION['x']+2;$x++){
    if($bldgname[$x][$y]=="") $bldgname[$x][$y]="Border";
    echo "<td class='b c".$bldgtype[$x][$y].$bldgtile[$x][$y]."'>"; //building type 8
    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $_SESSION['inside']==1 && !($bldgtype[$x][$y]==$bldgtype[$_SESSION['x']][$_SESSION['y']] && $bldgtype[$x][$y]<13)){
      echo "<div class='fog'></div>";
    }
    echo "<div class='building'></div>";
    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $bldgname[$x][$y]!="Border"){
      echo "<form action=index.php method=post><input type=hidden name=fid value='".$_SESSION['fid']."'>"; //index.php?".$params."
      echo "<input type=hidden name=v value='".($x)."-".($y)."'>";
      echo "<input type=hidden name=btype value='".$_SESSION['btype']."'>";
    }
    if($bldgruin[$x][$y]==6){$ruin="mr";} //mr is ruins
    else if($bldggeny[$x][$y]>0){$ruin="ml";} //ml is lit
    else{$ruin="md";} //md is dark
    if($x==$_SESSION['x'] && $y==$_SESSION['y'] && $_SESSION['xp']==0)
      $urhere="\n[You Are Here]";
    else
      $urhere="";
    //if(hasitem(3))
      $coords=$x.",".$y.";\n"; //GPS for the map
    echo "<input type=submit class='".$ruin."' value='".$coords.$bldgname[$x][$y].$urhere."'>";
    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $bldgname[$x][$y]!="Border") echo "</form>";
    echo '<!--'.$x.'-'.$y.'-->';

    if ($_SESSION['cades']>0){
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

    if (($x!=$_SESSION['x'] || $y!=$_SESSION['y']) && $_SESSION['inside']==1 && !($bldgtype[$x][$y]==$bldgtype[$_SESSION['x']][$_SESSION['y']] && $bldgtype[$x][$y]<13)){
      //don't show people
    }else{

      if ($injs[$x][$y]>0){
        if ($injs[$x][$y]+$peds[$x][$y]>1) $surv="s";
        echo "<br><span class=f1>".($injs[$x][$y]+$peds[$x][$y])." survivor".$surv."</span>";
      }else if ($peds[$x][$y]>0){
        echo "<br><span class=f3>".($peds[$x][$y])." survivor".$surv."</span>";
      }
      if ($zeds[$x][$y]>0){
        if ($zeds[$x][$y]>1) $zomb="s";
        echo "<br><span class=fz>".$zeds[$x][$y]." zombie".$zomb."</span>";
        $peopleOpts.="<option value=z";
        if($_POST['target']=="z")$peopleOpts.=" SELECTED";
        $peopleOpts.="> a zombie";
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
echo "<p class=gt>You are <a href=profile.php?id=".$_SESSION['fid']."><b>".$_SESSION['name']."</b></a>";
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
//echo " <p><a href=skills.php class=y>Buy skills</a><a href=contacts.php class=y>Contacts</a><a href=profile.php?mode=edit&id=".$_SESSION['fid']." class=y>Settings</a></p>";
echo "<p>";
echo "<a href='http://www.facebook.com/apps/application.php?id=392475342215' class=y target=_top>News</a>";
// echo "<a href='http://apps.facebook.com/deadtown/?friends=1' class=y target=_top>Invite Friends</a>";

echo "<a href=faq.php class=y>FAQ</a>";
echo "<a href='https://www.paypal.com/cgi-bin/webscr?cmd=_s-xclick&hosted_button_id=KMNMDCZHGKMNU' class=y>Donate</a>";

echo "</p><p>";

//Fullscreen button
if(isset($_SERVER["HTTP_REFERER"]) && substr($_SERVER["HTTP_REFERER"], 0,25)=="http://apps.facebook.com/"){
    ?><a target="_top" href = 'http://www.cursedtower.com/zombie' class=y>FullScreen Mode</a><?php
}else{
    ?><a target="_top" href = 'http://apps.facebook.com/deadtown' class=y>Exit FullScreen</a><?php
}
echo "<a href='stats.php?stats=1' class=y>Game Stats</a>";
echo "<a href='bugs.php' class=y>Report Bug</a>";

//Admin buttons
if($_SESSION['class']==0){
  echo "</p><p><a href=suburb.php class=y>Map GM</a>";

//  echo "<a href=inventory.php class=y>Item GM</a><a href=accounts.php class=y>User GM</a>";
  echo "</p>";
}

echo "<p>";
  echo '<iframe src="http://www.facebook.com/plugins/like.php?href=http%3A%2F%2Fwww.facebook.com%2Fapps%2Fapplication.php%3Fid%3D392475342215&layout=button_count&show_faces=false&width=450&action=like&colorscheme=dark&height=21" scrolling="no" frameborder="0" style="border:none; overflow:hidden; width:450px; height:21px;" allowTransparency="true"></iframe>';
  echo "</p>";

echo "</div>";

//<a href= class=y>Wiki</a>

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
}else{
  echo "You are ".nameSide()." <b>".nameBuilding($_SESSION['x'],$_SESSION['y'])."</b>".nameBuildingExtra($_SESSION['genned']).".";
  if($_SESSION['btype']>7){
    echo nameRuins($ruinlevel,$_SESSION['btype'],$_SESSION['ruinedat']);
    echo nameBarricade($_SESSION['cades']);
    $generat=nameGenerator($_SESSION['gengas'],$_SESSION['genhp'],$_SESSION['radio'],$_SESSION['station']);
  }
  echo nameRoomies($listRoomies);
  echo $generat; //void if not near building
  echo nameSpray($spray);
  echo nameZeds($zedsin,$zedFriends);
  echo nameDeads($deadsin,$deadFriends);
}//countAP
echo "</div>";

//Response
if(strlen($_SESSION['action'])>0 && ($_SESSION['ap']<1 || $_SESSION['ip']<1) && $_SESSION['class']>0){
  echo readcache($_SESSION['last_access']); //Acquire and display recent events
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

  echo readcache($_SESSION['last_access']); //Acquire and display recent events
if(strlen($_SESSION['action'])>0) echo "<p class=gamemessage><b>".$_SESSION['action']."</b></p>";
  //encumbrance check;
  if($_SESSION['weight']>99) echo "<i>You are now fully encumbered - you cannot pick up anything else until you drop or use some of the items you're carrying.</i>";

//Inventory
echo "<p>Possible actions:</p>";

if($_SESSION['hp'] < 1){

echo "<div class=fl><form class=a method=post action='index.php?rise'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Stand up' class=m type=submit> (This costs 10 AP)</form></div>";

echo "<div class=fl><form class=a method=post action=index.php><input type=hidden name=fid value='".$_SESSION['fid']."'><input value=Refresh class=m type=submit></form></div>";

}else{ //if($_SESSION['hp'] < 1){

echo "<div class=fl><form class=a method=post action=index.php><input type=hidden name=fid value='".$_SESSION['fid']."'><input value=Refresh class=m type=submit></form></div>";

if($_SESSION['building']==1){
  $area=" the ".nameBuildingType($bldgtype[$_SESSION['x']][$_SESSION['y']]);
  echo "<div class=fl>";
  if($_SESSION['inside']==1)
    echo "<form action=index.php?out method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Leave".$area."'>";
  else
    echo "<form action=index.php?in method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Enter".$area."'>";
  echo "</form></div>";
}

if($_SESSION['alive']==1) echo "<div class=fl><form action=index.php?search method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit class=m value='Search the area'></form></div>";

if($_SESSION['alive']==1 && $_SESSION['inside']==1 && $_SESSION['construction']==1 && $_SESSION['ruin']==0)
echo "<div class=fl><form action=index.php?barricade method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value='Barricade'></form></div>";

if($_SESSION['inside']==1 && $deadsin>0)
echo "<div class=fl><form class=a method=post action='index.php?dump'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Dump a body outside' class=m type=submit></form></div>";

if(hasItem(24) && $_SESSION['inside']==1 && $_SESSION['ruin']==0 && ($_SESSION['cades']==0 || $_SESSION['cades']==255))
echo "<div class=fl><form class=a method=post action='index.php?pipe'><input type=hidden name=fid value='".$_SESSION['fid']."'><input value='Block the doors with a pipe' class=m type=submit></form></div>";

if(strlen($peopleOpts)>0){ //someone to talk to
  if($_SESSION['alive']==1 || ($_SESSION['alive']==0 && hasAbility(36))){
    echo "<div class=fl><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=text name=speech maxlength=255><input type=submit class=m name=talktype value=Speak></form></div>";
  } else if($_SESSION['alive']==0){
    echo "<form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><select name=speech><option value=zs1> Graagh.</option><option value=zs2> Graaaagh!</option><option value=zs3> Grrrh.</option><option value=zs4> Grh.</option><option value=zs5> Mrh?</option><option value=zs6> Brnhr.</option></select><input class=m value=Speak type=submit></form>";
  } //alive
} //peopleopts>0

/*
if($_SESSION['alive']==1 && hasItem(36)) echo "<div class=fl><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=text name=graffiti maxlength=50><input type=submit class=m name=talktype value=Graffiti></form></div>";

if($_SESSION['alive']==1 && strlen($radioOpts)>0) echo "<div class=fl><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input maxlength=60 name=broadcast type=text><input class=m value=Broadcast type=submit></form></div>";
*/

if(strlen($peopleOpts)+strlen($cadeOpts)+strlen($radioOpts)>0) echo "<div class=fl><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input type=submit value=Attack class=m>&nbsp;<select name=target>".$peopleOpts.$cadeOpts.$radioOpts."</select></div><div class=fl>with&nbsp;<select name=weapon>".$_SESSION['weaponOpts']."</select></form></div>";

echo $_SESSION['siteQueue'];

if(strlen($itemOpts)>0) echo "<p><form action=index.php method=post class=a><input type=hidden name=fid value='".$_SESSION['fid']."'><input class=m type=submit value=Drop><select name=num><option value=1>one<option value=50>all</select><select name=drop><option value=> -----".$itemOpts."</select> (0 AP)</form></p>";

} //end if($_SESSION['hp'] < 1)

} //end if($_SESSION['ap'] < 1)

//Format
echo "</td></tr></table>";

}else{ //isUser()

echo "<H2>Sign Up</H2>";
echo "<script language='JavaScript'>function checkUser(){  frames['checkframe'].location.href='checkname.php?name='+document.signup.newusername.value;}</script>";
echo "<P><FORM ACTION=index.php METHOD=POST target='iframe_canvas' name='signup'><input type=hidden name=fid value='".$_SESSION['fid']."'>";
//echo "<fb:serverfbml><script type='text/fbml'><fb:fbml><fb:friend-selector name='friend_selector' idname='friend_selector_id' /></fb:fbml></script></fb:serverfbml>";
echo "<input type='hidden' name='city' value='1'>";
if(strlen($error)>0)
    echo "<P><font color=red>".$error."</font></P>";
else
    echo "<p style='padding:0px 16px'><b>Welcome to <s>Portland</s> DeadTown!</b> To join the action, choose your character's name and job. You can either play as a survivor of the outbreak, or you can become one of undead horde.</p>";
echo "<div align=center><TABLE class='gp'><TR><TD CLASS='slim' colspan=2><b>Character&nbsp;Name:</b></td><td><INPUT TYPE=text NAME=newusername VALUE='".$_SESSION['name']."' SIZE=20 MAXLENGTH=20><br></TD></TR>";
echo "<TR><TD CLASS='slim' colspan=2 height=75><b>Availability:</b><br><br><a href='javascript:checkUser()' class='y'>Check&nbsp;username</a></TD><TD><iframe src='checkname.php?name=".$_SESSION['name']."' name='checkframe' style='width:450px;height:60px;float:right;border:0px;margin:0px 8px; padding:0px;' class='mutual' frameborder='0'></iframe></TD></TR>";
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
echo "<input type=radio name=class value=7><B>Buyer</B>. Starts with store knowledge, melee weapon and phone.<br>";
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
/*
if($_SESSION['alive']==1) $response="fight for survival in";
else $response="undead hordes of";
?>
  <fb:serverfbml style="width: 744px;">
  <script type="text/fbml">
    <fb:fbml>
        <fb:request-form
                action="http://www.cursedtower.com/accursed/zombie/"
                method="POST"
                invite="true"
                type="DeadTown"
                content="Join the <?php echo $response; ?> post-apocalyptic Portland today!
                        <fb:req-choice url='http://apps.facebook.com/deadtown/'
                        label='<?php echo htmlspecialchars("Accept",ENT_QUOTES); ?>'
                        />
                " >
                <fb:multi-friend-selector
                        showborder="false"
                        actiontext="Invite your friends to try DeadTown."
                        exclude_ids="<?php echo $excludeIds; ?>"
                        rows="3"
                />
        </fb:request-form>
    </fb:fbml>
  </script>
  </fb:serverfbml>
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
    FB_RequireFeatures(["XFBML"], function(){ FB.Facebook.init("ccfe87ae5147e49dc07f840dd3cd48a1", "./xd_receiver.html"); });
</script>

*/
}

//Format
echo "</body></html>";

?><font color="#3b5998">