<?php
require('system_sessionstart.php');

echo "<!-- System Session -->";
//========================
// Other Vars Start
//========================

//User's Objects
    $_SESSION['ipnum']=$_SERVER['REMOTE_ADDR'];
    $_SESSION['ip']=160;

if(isset($_POST['fb_sig_logged_out_facebook'])){
        die("Please log into Facebook. If this message persists, please <a href='fbmlbugs.php'>contact customer service</a>.<font color='#3b5998'>");
}

if(!isset($_POST['fb_sig_user'])){
?>
<script type='text/javascript'>
function do_action(url) {
    document.setLocation(url);
}
</script>
<table cellpadding=0 cellspacing=0 background='http://www.cursedtower.com/zombie/title.jpg' align=center height=398 width=590><tr><td height=400 width=592 valign=top><center><img src='http://www.cursedtower.com/zombie/titlepx.gif' height=242 width=1><br clear=all>
<a href="https://www.facebook.com/dialog/oauth/?client_id=392475342215&redirect_uri=https%3A%2F%2Fapps.facebook.com%2Fdeadtown%2F&scope=publish_stream,share_item"><img src='http://www.cursedtower.com/zombie/title.gif' border=0></a>
<center></td></tr></table>
<?php
        die(" This app is being upgraded to OAuth2. If you have any suggestions, please <a href='fbmlbugs.php'>contact customer service</a>.<font color='#3b5998'>");
  //die(" If this message persists after you have granted authorization, please <a href='fbmlbugs.php'>contact customer service</a>.<font color='#3b5998'>");
}

//Char's Objects
  $sql="SELECT * FROM zombies.Users WHERE fid = ".$_SESSION['fid'];
  $result=mysql_query($sql) or die("Code SS, Error: ".mysql_error());
  while($row=mysql_fetch_array($result)){

    $_SESSION['name']=$row['username'];
    $_SESSION['last_access']=$row['last_access'];
    $_SESSION['x']=$row['x'];
    $_SESSION['y']=$row['y'];
    $_SESSION['hp']=$row['hp'];
    $_SESSION['xp']=$row['xp'];
    $_SESSION['ap']=$row['ap'];
    $_SESSION['bldg']=$row['bldg'];
    $_SESSION['ignorestring']=$row['lose'];
    $_SESSION['notice']=$row['notice'];
    $_SESSION['gender']=$row['gender'];
    $_SESSION['wearing']=$row['wearing'];
    $_SESSION['email']=$row['email'];
    $_SESSION['class']=$row['class'];
    $_SESSION['alive']=$row['alive'];
    $_SESSION['infected']=$row['infected'];
    $_SESSION['infectiondmg']="";
    $_SESSION['inside']=$row['inside'];
    $_SESSION['diedtimes']=$row['diedtimes'];
    $_SESSION['headshotted']=$row['headshot'];
    $_SESSION['timervalue']=$row['timervalue'];
}
$_SESSION['timervalue']=$_SESSION['timervalue']+floor(time()-strtotime($_SESSION['last_access']));
$newap=floor($_SESSION['timervalue']/$_SESSION['apseconds']);
if($_SESSION['class']>0 && $newap>0){
    if($_SESSION['ap']+$newap>$_SESSION['maxap'])
        $newap=$_SESSION['maxap']-$_SESSION['ap'];
    ap($newap);
}
$_SESSION['timervalue']=$_SESSION['timervalue']-($newap*$_SESSION['apseconds']);
if($_SESSION['ap']==50) $_SESSION['timervalue']=0;
if($_SESSION['timervalue']<0) $_SESSION['timervalue']=0;

//$_SESSION['weight'] is contained in system_weapons.php
?>