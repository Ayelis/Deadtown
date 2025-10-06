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
include('zombiesnowcss.php');
else
include('zombiecss.php');
//echo  '<meta property="og:title" content="DeadTown"/><meta  property="og:site_name" content="DeadTown"/><meta  property="og:image"  content="http://photos-h.ak.fbcdn.net/photos-ak-sf2p/v27562/47/392475342215/app_1_392475342215_9148.gif"/>';

if($deadtown_status>$play)
echo "<center><table width=251 border=0><tr><td><p style='text-align:justify;'>Hello <fb:name uid='".$user."'  useyou='false' possessive='false' />! DeadTown is currently  undergoing post-ZombieWalk renovations! Please remain patient, and check  back tomorrow morning! Thank you for visiting! :)<br><img  src='http://www.cursedtower.com/zombie/melissa-bacelar.jpg'></p></td></tr></table></center><br><br>";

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
<?php
if(!strlen($_GET['senditem'])>0 || !is_numeric($_GET['sendto'])){

  echo "<!-- sse -->";
  require('system_session.php'); // Update Session Vars

}

if(strlen($_GET['senditem'])>0 && is_numeric($_GET['sendto'])){ //Facebook User is sending an item!

include('system_senditem.php');

}else if($_GET['friends']!=1){ //User information exists!

include('system_zombie_game_main.php');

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
echo "</body></html>";

?>