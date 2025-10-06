<?php
if(isUser($_SESSION['fid'])) $User=$_SESSION['fid'];
if(!isset($User)) $User=-1;

//FAK 1 Syringe 9 Flare 10 Clip 13 Shell 14 Fuel 15 Spray 36 Candy 50
switch(strtolower($_GET['senditem'])){
  case 'shells': $item=14; $num=2; $imagename='shells'; $itemname='Shotgun shells'; break;
  case 'brain': $item=100; $num=1; $imagename='brain'; $itemname='Brains'; break;
  case 'clip': $item=13; $num=1; $imagename='loader'; $itemname='a Speed Loader'; break;
  case 'fak': $item=1; $num=1; $imagename='fak'; $itemname='a First Aid Kit'; break;
  case 'needle': $item=9; $num=1; $imagename='needle'; $itemname='a Syringe'; break;
  case 'can': $item=36; $num=1; $imagename='can'; $itemname='a Spraypaint can'; break;
  default: $item=200; $num=1; $imagename='coin'; $itemname='a ZomboCom Coin'; break;
}

if(!isUser($_GET['sendto'])){
    $msg="<b><font color=red>No such user.</font></b>";
    $noprize=1;
    $item=0;
}else{

$sql="DELETE FROM Begs WHERE DATE_SUB(NOW(),INTERVAL 1 DAY)>at";
$result=mysql_query($sql) or die(mysql_error());

$facebookid=$_GET['sendto'];
$sendr=1;

$sql="SELECT * FROM Begs B WHERE DATE_SUB(NOW(),INTERVAL 1 DAY)<at AND (item=".$item." OR item=200) AND (sender5=0) AND fid=".$facebookid." ORDER BY item ASC, at DESC";
$result=mysql_query($sql) or die(mysql_error());
if(mysql_num_rows($result)<1){ //No record of item request or coins sent
  if($User==$facebookid){
    $msg="You can't send things to yourself!";
    $noprize=1;
    $item=0; //Don't send an item
  }else{
    $msg="Your friend no longer needs ".$itemname." today.";
    if($item<200){
      $msg.="<br>You sent a ZomboCom Coin instead!";
      $item=200;
      $num=1;
      $itemname='Coins';
      $imagename="coin";
      $handleditem=1;
    }else{
      $item=0; //Don't send an item
      $noprize=1;
    }
  }
}
while($row=mysql_fetch_array($result)){
      switch(true){
        case ($row['sender4']!=0): $sendr=5; break;
        case ($row['sender3']!=0): $sendr=4; break;
        case ($row['sender2']!=0): $sendr=3; break;
        case ($row['sender1']!=0): $sendr=2; break;
       default: $sendr=1;
      }
//----------------------------------------------------------------------------------------
  if($User==$facebookid){
    //Don't send an item to yourself
    $msg="You can't send things to yourself!";
    $noprize=1; //Only give prizes for sending items
    $item=0; //Don't send an item
//----------------------------------------------------------------------------------------
  }else if($row['item']<200){
    $msg="You sent your friend ".$itemname.".";
    if($User>0 && ($row['sender1']==$User || $row['sender2']==$User || $row['sender3']==$User || $row['sender4']==$User)){
      //Don't send an item if the user's FID is available and they've already sent one
      $msg="You already sent one of those today!";
      $noprize=1; //Only give prizes for sending items
      $item=0; //Don't send an item
    }else if(getWeight($facebookid)>99){
      $msg="Your friend can't carry more ".$itemname.".<br>You sent a ZomboCom Coin instead!";
      $item=200;
      $imagename="coin";
    }
    $handleditem=1;
//----------------------------------------------------------------------------------------
  }else if($row['item']==200 && $handleditem!=1){
    $msg="You sent your friend ".$itemname.".";
    if(User>0 && ($row['sender1']==$User || $row['sender2']==$User || $row['sender3']==$User || $row['sender4']==$User)){
      //Don't send a Coin if the user's FID is available and they've already sent one
      if($item!=$row['item']) $msg="Your friend no longer needs ".$itemname.".<br>";
      $msg.="You already sent a ZomboCom Coin today!";
      $noprize=1; //Only give prizes for sending items
      $imagename="coin";
      $item=0; //Don't send an item
    }else if($item!=200){
      $msg="Your friend no longer needs ".$itemname." today.<br>You sent a ZomboCom Coin instead!";
      $imagename="coin";
      $item=200;
      $num=1;
    }
    $handleditem=1;
  }
//----------------------------------------------------------------------------------------
}//end while sql query
}//end if(isUser)

if($handleditem!=1){
      if(strlen($msg)==0) $msg="Your friend no longer needs ".$itemname." today.";
      $item=0; //Don't send an item
      $noprize=1; //Only give prizes for sending items
}
if($noprize!=1 && $User>0){
  $msg.="<br>You get a ZomboCom Coin for your efforts!";
  giveItem(200);
}
if($item>0){
  if($facebookid!=0){
    $sql="INSERT INTO zombies.Inventory VALUES (".$facebookid.",".$item.",".$num.",0,0) ON DUPLICATE KEY UPDATE number=number+".$num;
    $result = mysql_query($sql) or die("ssi1:".mysql_error()." on ".$sql);

    $sql="UPDATE zombies.Begs SET sender".$sendr."=".$User." WHERE sender".$sendr."='0' AND item=".$item." AND fid=".$facebookid;
    $result = mysql_query($sql) or die("ssi2:".mysql_error()." on ".$sql);
    if(mysql_affected_rows()==0){
      $sql="INSERT INTO zombies.Begs VALUES (".$facebookid.",".$item.",NOW(),".$User.",0,0,0,0)";
      $result = mysql_query($sql) or die("ssi3:".mysql_error()." on ".$sql);
    } //end if affected rows=0
  } //end if facebookid not 0
} //end if item>0
?>
<center><table background="http://cursedtower.com/zombie/title.jpg" cellpadding=3 cellspacing=0 height=400 width=592><tr><td valign=top><center>
<img src="http://cursedtower.com/zombie/titlepx.gif" height=132 width=1><br clear=all>
<table cellpadding=0 cellspacing=0 height=106 bgcolor=white><tr><td>
<img src="http://cursedtower.com/zombie/img/<?php echo $imagename; ?>" height=100 width=100 align='left'>
</td><td><font color=black size=+1>
<?php
if(strlen($msg)>0)
  echo $msg;
else
  echo "Please <a href='fbmlbugs.php'>contact customer service</a>.";
?>
</font></td></tr></table>
<?php
if($User>0)
  echo '<a href="http://apps.facebook.com/deadtown"><img src="http://cursedtower.com/zombie/titleplay.gif" height=72 width=280 border=0></a>';
else
  echo "<fb:prompt-permission perms='publish_stream,share_item' next_fbjs=\"do_action('http://apps.facebook.com/deadtown')\"><img src='http://www.cursedtower.com/zombie/title.gif' border=0></fb:prompt-permission>";
?>
</center></td></tr></table></center>