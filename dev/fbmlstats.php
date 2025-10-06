<?php include("zombiecss.php"); ?>
<div class="gp"><h1>Game Statistics</h1><hr>
<a href="fbmlstats.php?stats=1" class='y'>City Stats</a>
<a href="fbmlstats.php?class=1" class='y'>Class Stats</a>
<?php // <a href="fbmlstats.php?group=1" class='y'>Group Stats</a> ?>
<a href="fbmlstats.php?map=1" class='y'>Map Stats</a>
<a href="index.php" class='y'>Back to the Front Page</a>
<hr>
<?php require('system_init.php'); ?>
<blockquote>
<?php
if(substr($_SERVER['QUERY_STRING'],0,4)=='ctgm'){
?>
<h2>The City of Portland</h2>
<a href='fbmlstats.php?ctgmuserstats=1' class=y>User Stats</a>
<a href='fbmlstats.php?ctgmqstats=1' class=y>Queue Stats</a>
<a href='fbmlstats.php?ctgmburbstats=1' class=y>Suburb Stats</a>
<?php
}
if($_GET['map']==1){
//----------------------------------------------------------------------------------------------
echo "<br clear=all><table>";
echo "<tr><td colspan=10><h2>Danger Map of Portland Suburbs</h2></td></tr>";
$sql="SELECT S.*, (SELECT count(*) FROM Users WHERE alive=1 AND floor(x/10)=S.Xoverten AND floor(y/10)=S.Yoverten) as Usr, (SELECT count(*) FROM Users WHERE alive=0 AND floor(x/10)=S.Xoverten AND floor(y/10)=S.Yoverten) as Zed FROM Suburbs S WHERE S.Xoverten<5 ORDER BY Yoverten ASC, Xoverten ASC";
$result=mysql_query($sql) or die('bad map');
while($row=mysql_fetch_array($result)){
 switch(true){
    case($row['Usr']>40): $g="ff"; break;
    case($row['Usr']>30): $g="ee"; break;
    case($row['Usr']>20): $g="dd"; break;
    case($row['Usr']>10): $g="cc"; break;
    case($row['Usr']>0): $g="aa"; break;
    default: $g="99"; break;
 }
 switch(true){
    case($row['Zed']>40): $r="ff"; break;
    case($row['Zed']>30): $r="ee"; break;
    case($row['Zed']>20): $r="dd"; break;
    case($row['Zed']>10): $r="cc"; break;
    case($row['Zed']>0): $r="aa"; break;
    default: $r="99"; break;
 }
 if($row['Xoverten']==0) $Q.="<tr height=60>";
 $Q.="<td width=80 bgcolor='#".$r.$g."99' style='text-align:center'><font color=black>".$row['Name']."</font></td>";
 $number=$number+$row['Usr']+$row['Zed'];
 if($row['Xoverten']==4){
    $Q.="</tr>";
    if($number>0) echo $Q;
    $number=0;
    $Q="";
 }
}//while
echo "</table><br clear=all>";
echo "<table width='100%' border=1><tr><td>";
echo "<table width='100%' border=0><tr>";
echo '<td style="text-align:center" colspan="4"> <b>Suburb Danger Level Colors</b></td></tr><tr><td width="40px">';

echo '<table style="background:#CFC;border:solid 2px #0E0; width:38px; height:38px" align="left"><tr><td>&nbsp;</td></tr></table></td><td width="220"> <b>Safe</b><p><small>Break-ins rare, few zombies in suburb and no zombie groups above 10.</small></p></td><td width="40px">';

echo '<table style="background:#FFC;border:solid 2px #ED0; width:38px; height:38px" align="left"><tr><td>&nbsp;</td></tr></table></td><td width="220"> <b>Moderately Dangerous</b><p><small>Active zombies and break-ins</small></p></td></tr><tr><td width="40px">';

echo '<table style="background:#FD9;border:solid 2px #EA0; width:38px; height:38px" align="left"><tr><td>&nbsp;</td></tr></table></td><td width="220">  <b>Dangerous</b><p><small>Zombies inside many resource buildings; OR hostile mobs</small></p></td><td width="40px">';

echo '<table style="background:#F99;border:solid 2px #E00; width:38px; height:38px" align="left"><tr><td>&nbsp;</td></tr></table></td><td width="220">  <b>Very Dangerous</b><p><small>Most buildings wide open or zombie-infested; OR hostile zombie mobs</small></p></td></tr><tr><td width="40px">';

echo '<table style="background:#CCC;border:solid 2px #EEE; width:38px; height:38px" align="left"><tr><td>&nbsp;</td></tr></table></td><td colspan="3" width="440">  <b>A Ghost Town</b><p><small>Having no zombie mobs and few survivors</small></p></td></tr><tr><td colspan="4" style="text-align:center"><hr />';

echo '<p><small>Suburbs listed in boldface contain notable locations, groups, or events.<br />Factors beyond the scope of this map may affect the situation on the ground.</small></p>';
echo "</td></tr></table>";
echo "</td></tr>";
}//if
if($_GET['ctgmburbstats']==1){
//----------------------------------------------------------------------------------------------
$sql="SELECT S.*, (SELECT count(*) FROM Users WHERE alive=1 AND floor(x/10)=S.Xoverten AND floor(y/10)=S.Yoverten HAVING count(*)>1) as Usr, (SELECT fid FROM Users WHERE alive=1 AND floor(x/10)=S.Xoverten AND floor(y/10)=S.Yoverten HAVING count(*)=1) as fid, (SELECT count(*) FROM Users WHERE alive=0 AND floor(x/10)=S.Xoverten AND floor(y/10)=S.Yoverten HAVING count(*)>1) as Zed,(SELECT fid FROM Users WHERE alive=0 AND floor(x/10)=S.Xoverten AND floor(y/10)=S.Yoverten HAVING count(*)=1) as zid FROM Suburbs S ORDER BY Yoverten ASC, Xoverten ASC";
$result=mysql_query($sql) or die();
echo "<br clear=all><table>";
echo "<tr><td colspan=10><h2>Portland Layout</h2></td></tr>";
while($row=mysql_fetch_array($result)){
 if($row['Xoverten']==0) echo "<tr>";
 if(($row['Usr']==0 && $row['Zed']==0) && ($row['fid']==0 && $row['zid']==0)) $Burb="<td valign=top bgcolor=black><font color=black>".$row['Name']."</font>";
 else $Burb="<td valign=top><font color=black>".$row['Name']."</font>";
 if($row['fid']>0) $Usr="<a href='fbmlprofile?id=".$row['fid']."'><font color=black>1</font></a>";
 else $Usr="<font color=black>".(0+$row['Usr'])."</font>";
 if($row['zid']>0) $Zed="<a href='fbmlprofile?id=".$row['zid']."'><font color=green>1</font></a>";
 else if($row['Zed']==0) $Zed="<font color=black>0</font>";
 else $Zed=$row['Zed'];
 echo $Burb."<br>".$Usr."<br><font color=green>".$Zed."</font></td>";
 if($row['Xoverten']==9) echo "</tr>";
}

}else if($_GET['ctgmuserstats']==1){
//----------------------------------------------------------------------------------------------
$sql="SELECT U.*, time_to_sec(timediff(now(),last_access))/86400 as days, (SELECT count(*) FROM Inventory WHERE PlayerID=U.fid) as Inv, (SELECT count(*) FROM Ability WHERE PlayerID=U.fid) as Able, (SELECT Name FROM zombies.Map WHERE X = U.x AND Y = U.y LIMIT 1) as Bldg FROM Users U WHERE DATE_ADD(U.last_access,INTERVAL 5 DAY)>=NOW() ORDER BY last_access desc";
$result=mysql_query($sql) or die();
echo "<br clear=all><table>";
echo "<tr><td colspan=7><h2>Active Users</h2></td></tr>";
echo "<tr><td>Name:</td><td>Status:</td><td>At:</td><td>Items:</td><td>Level:</td><td>Days:</td><td>Class:</td></tr>";
while($row=mysql_fetch_array($result)){ $total++;
if($row['hp']==0) $alive="<font color=red>";
else if($row['alive']==0) $alive="<font color=green>";
else $alive="<font color=black>";
  echo "<tr><td><a href='http://apps.facebook.com/deadtown/fbmlprofile.php?id=".$row['fid']."'>".$row['username']."</a></td><td>".$alive."[".$row['hp']."HP]</font></td><td>".$row['Bldg']."</td><td>".$row['Inv']."</td><td>".$row['Able']."</td><td>".$row['days']."</td><td>";

switch($row['class']){
case 0: echo "Moderator";break;
case 1: echo "<font color=red>Private</font>";			break;
case 2: echo "<font color=red>Medic</font>";			break;
case 3: echo "<font color=yellow>Lab Tech</font>";		break;
case 4: echo "<font color=yellow>Doctor</font>";		break;
case 5: echo "<font color=white>Police</font>";			break;
case 6: echo "<font color=white>Fire</font>";			break;
case 7: echo "<font color=white>Consumer</font>";		break;
case 8: echo "<font color=red>Scout</font>";			break;
case 9: echo "<font color=yellow>Engineer</font>";		break;
case 10: echo "<font color=white>Punk</font>";			break;
case 11: echo "<font color=white>Convict</font>";		break;
case 20: echo "<font color=green>Zombie Corpse</font>";		break;
case 21: echo "<font color=green>Zombie Meat</font>";		break;
case 22: echo "<font color=green>Zombie Scavenger</font>";	break;
case 23: echo "<font color=green>Zombie Rotter</font>";		break;
case 24: echo "<font color=green>Zombie Hunter</font>";		break;
case 25: echo "<font color=green>Zombie Subject</font>";	break;
case 26: echo "<font color=green>Zombie Convict</font>";	break;
default: echo "<font color=green>Zombie</font>";
}
  echo "</td></tr>";
}
echo "<tr><td colspan=7>Total=".$total."</td></tr>"; $total=0;
//----------------------------------------------------------------------------------------------
$sql="SELECT U.*, time_to_sec(timediff(now(),last_access))/86400 as days, (SELECT count(*) FROM Inventory WHERE PlayerID=U.fid) as Inv, (SELECT count(*) FROM Ability WHERE PlayerID=U.fid) as Able, (SELECT Name FROM zombies.Map WHERE X = U.x AND Y = U.y LIMIT 1) as Bldg FROM Users U WHERE DATE_ADD(U.last_access,INTERVAL 5 DAY)<NOW() AND DATE_ADD(U.last_access,INTERVAL 30 DAY)>=NOW() ORDER BY last_access desc";
$result=mysql_query($sql) or die();
echo "<tr><td colspan=7><h2>5 Day Old Users</h2></td></tr>";
echo "<tr><td>Name:</td><td>Status:</td><td>At:</td><td>Items:</td><td>Level:</td><td>Days:</td><td>Class:</td></tr>";
while($row=mysql_fetch_array($result)){$total++;

if($row['hp']==0) $alive="<font color=red>";
else if($row['alive']==0) $alive="<font color=green>";
else $alive="<font color=black>";
  echo "<tr><td><a href='http://apps.facebook.com/deadtown/profile.php?id=".$row['fid']."'>".$row['username']."</a></td><td>".$alive."[".$row['hp']."HP]</font></td><td>".$row['Bldg']."</td><td>".$row['Inv']."</td><td>".$row['Able']."</td><td>".$row['days']."</td><td>";

switch($row['class']){
case 0: echo "Moderator";break;
case 1: echo "<font color=red>Private</font>";			break;
case 2: echo "<font color=red>Medic</font>";			break;
case 3: echo "<font color=yellow>Lab Tech</font>";		break;
case 4: echo "<font color=yellow>Doctor</font>";		break;
case 5: echo "<font color=white>Police</font>";			break;
case 6: echo "<font color=white>Fire</font>";			break;
case 7: echo "<font color=white>Consumer</font>";		break;
case 8: echo "<font color=red>Scout</font>";			break;
case 9: echo "<font color=yellow>Engineer</font>";		break;
case 10: echo "<font color=white>Punk</font>";			break;
case 11: echo "<font color=white>Convict</font>";		break;
case 20: echo "<font color=green>Zombie Corpse</font>";		break;
case 21: echo "<font color=green>Zombie Meat</font>";		break;
case 22: echo "<font color=green>Zombie Scavenger</font>";	break;
case 23: echo "<font color=green>Zombie Rotter</font>";		break;
case 24: echo "<font color=green>Zombie Hunter</font>";		break;
case 25: echo "<font color=green>Zombie Subject</font>";	break;
case 26: echo "<font color=green>Zombie Convict</font>";	break;
default: echo "<font color=green>Zombie</font>";
}
  echo "</td></tr>";
}
echo "<tr><td colspan=7>Total=".$total."</td></tr>"; $total=0;
//----------------------------------------------------------------------------------------------
$sql="SELECT U.*, time_to_sec(timediff(now(),last_access))/86400 as days, (SELECT count(*) FROM Inventory WHERE PlayerID=U.fid) as Inv, (SELECT count(*) FROM Ability WHERE PlayerID=U.fid) as Able, (SELECT Name FROM zombies.Map WHERE X = U.x AND Y = U.y LIMIT 1) as Bldg FROM Users U WHERE DATE_ADD(U.last_access,INTERVAL 30 DAY)<NOW() ORDER BY last_access desc";
$result=mysql_query($sql) or die();
echo "<tr><td colspan=7><h2>1 Month Old Users</h2></td></tr>";
echo "<tr><td>Name:</td><td>Status:</td><td>At:</td><td>Items:</td><td>Level:</td><td>Days:</td><td>Class:</td></tr>";
while($row=mysql_fetch_array($result)){$total++;

if($row['hp']==0) $alive="<font color=red>";
else if($row['alive']==0) $alive="<font color=green>";
else $alive="<font color=black>";
  echo "<tr><td><a href='http://apps.facebook.com/deadtown/profile.php?id=".$row['fid']."'>".$row['username']."</a></td><td>".$alive."[".$row['hp']."HP]</font></td><td>".$row['Bldg']."</td><td>".$row['Inv']."</td><td>".$row['Able']."</td><td>".$row['days']."</td><td>";

switch($row['class']){
case 0: echo "Moderator";break;
case 1: echo "<font color=red>Private</font>";			break;
case 2: echo "<font color=red>Medic</font>";			break;
case 3: echo "<font color=yellow>Lab Tech</font>";		break;
case 4: echo "<font color=yellow>Doctor</font>";		break;
case 5: echo "<font color=white>Police</font>";			break;
case 6: echo "<font color=white>Fire</font>";			break;
case 7: echo "<font color=white>Consumer</font>";		break;
case 8: echo "<font color=red>Scout</font>";			break;
case 9: echo "<font color=yellow>Engineer</font>";		break;
case 10: echo "<font color=white>Punk</font>";			break;
case 11: echo "<font color=white>Convict</font>";		break;
case 20: echo "<font color=green>Zombie Corpse</font>";		break;
case 21: echo "<font color=green>Zombie Meat</font>";		break;
case 22: echo "<font color=green>Zombie Scavenger</font>";	break;
case 23: echo "<font color=green>Zombie Rotter</font>";		break;
case 24: echo "<font color=green>Zombie Hunter</font>";		break;
case 25: echo "<font color=green>Zombie Subject</font>";	break;
case 26: echo "<font color=green>Zombie Convict</font>";	break;
default: echo "<font color=green>Zombie</font>";
}
  echo "</td></tr>";
}
echo "<tr><td colspan=7>Total=".$total."</td></tr>"; $total=0;
//----------------------------------------------------------------------------------------------
echo "</table>";
}else if($_GET['ctgmqstats']==1){
?>
<br clear=all>Since Last Week:
<?php

$sql="(select x as Type,y as NumDetail, x, y, fid as FromID, fid as ToID,'*' as Details,last_access as at,Username as FromName,'*' as ToName from Users WHERE last_access>DATE_SUB(NOW(),INTERVAL 1 DAY)) UNION (SELECT Type,NumDetail,x,y,FromID,ToID,Details,Temporal as at,(SELECT username FROM zombies.Users WHERE fid=Q.FromID) as FromName, (SELECT username FROM zombies.Users WHERE fid=Q.ToID) as ToName FROM Queue Q WHERE Temporal>DATE_SUB(NOW(),INTERVAL 7 DAY)) ORDER BY at DESC, NumDetail";
$result=mysql_query($sql) or die(mysql_error()."-".$sql);
echo "<table>";
while($row=mysql_fetch_array($result)){
  if($row['Details']=="*" && $row['ToName']=="*"){
  echo "<tr><td>From: <a href='fbmlprofile.php?id=".$row['FromID']."'>".$row['FromName']."</a></td><td>";
  echo "<font color=white>Moves</font></td><td></td><td>";
  echo "At: ".$row['Type'].",".$row['NumDetail'];
  echo "</td><td>When: ".$row['at'];
  echo "</td></tr>";
  }else{
  if(strlen($row['FromName'])>0)
  echo "<tr><td>From: <a href='fbmlprofile.php?id=".$row['FromID']."'>".$row['FromName']."</a></td><td>";
  else
  echo "<tr><td>From: System</td><td>";
  switch($row['Type']){
    case 0: echo "<font color=white>announces</font>"; break;
    case 1: echo "<font color=white>emotes</font>"; break;
    case 2: echo "<font color=white>groans</font>"; break;
    case 3: echo "<font color=white>fires a flare</font>"; break;
    case 4: echo "<font color=yellow>destroys generator</font>"; break;
    case 5: echo "<font color=yellow>fuels generator</font>"; break;
    case 6: echo "<font color=white>talks</font>"; break;
    case 7: echo "<font color=white>radios (".$row['NumDetail'].")</font>"; break;
    case 8: echo "<font color=yellow>retunes (".$row['NumDetail'].")</font>"; break;
    case 9: echo "<font color=green>extracts DNA</font>"; break;
    case 10: echo "<font color=black>barricades</font>"; break;
    case 11: echo "<font color=black>uncades</font>"; break;
    case 12: echo "<font color=black>shuts</font>"; break;
    case 13: echo "<font color=black>opens</font>"; break;
    case 14: echo "<font color=white>speeches</font>"; break;
    case 15: echo "<font color=white>gestures</font>"; break;
    case 16: echo "<font color=yellow>destroys</font>"; break;
    case 17: echo "<font color=yellow>repairs</font>"; break;
    case 18: echo "<font color=yellow>installs</font>"; break;
    case 19: echo "<font color=yellow>unransacks</font>"; break;
    case 20: echo "<font color=red>fuelcans (".$row['NumDetail'].")</font>"; break;
    case 21: echo "<font color=red>shoots (".$row['NumDetail'].")</font>"; break;
    case 22: echo "<font color=red>blasts (".$row['NumDetail'].")</font>"; break;
    case 23: echo "<font color=red>flares (".$row['NumDetail'].")</font>"; break;
    case 24: echo "<font color=red>kills (";
    if($row['NumDetail']==-1) echo "<font color=green>-1</font>";
    else echo "1";
    echo ")</font>"; break;
    case 25: echo "<font color=red>headshots (<font color=green>-1</font>)</font>"; break;
    case 26: echo "<font color=green>revives</font>"; break;
    case 27: echo "<font color=green>failrevives</font>"; break;
    case 28: echo "<font color=green>dumps</font>"; break;
    case 29: echo "<font color=green>z-rise</font>"; break;
    case 30: echo "<font color=orange>s-rise</font>"; break;
    case 31: echo "<font color=red>bites (".$row['NumDetail'].")</font>"; break;
    case 32: echo "<font color=red>claws (".$row['NumDetail'].")</font>"; break;
    case 33: echo "<font color=red>drags (".$row['NumDetail'].")</font>"; break;
    case 34: echo "<font color=red>grabs</font>"; break;
    case 35: echo "<font color=black>ungrabs</font>"; break;
    case 36: echo "<font color=red>crushes (".$row['NumDetail'].")</font>"; break;
    case 37: echo "<font color=red>headbutts (".$row['NumDetail'].")</font>"; break;
    case 38: echo "<font color=green>ransacks</font>"; break;
    case 39: echo "<font color=red>digests</font>"; break;
    case 40: echo "<font color=red>Atk:".$row['Details']." (".$row['NumDetail'].")</font>"; break;
    case 41: echo "<font color=red>infects</font>"; break;
    case 42: echo "<font color=red>papers</font>"; break;
    case 43: echo "<font color=white>texts</font>"; break;
    case 44: echo "<font color=yellow>FAKs (".$row['NumDetail'].")</font>"; break;
    case 45: echo "<font color=yellow>unlocks</font>"; break;
  }
echo "</td>";
if(strlen($row['ToName'])>0)  echo "<td>To: <a href='fbmlprofile.php?id=".$row['ToID']."'>".$row['ToName']."</a></td>";
else echo "<td></td>";
echo "<td>";
if($row['x']>0) echo "At: ".$row['x'].",".$row['y'];
echo "</td><td>When: ".$row['at'];
echo "</td></tr>";
if($row['Type']==0||$row['Type']==6||$row['Type']==7||$row['Type']==14||$row['Type']==43) echo "</tr><tr><td colspan=5>Text: <font color=white>".$row['Details']."</font></td></tr>";
  }//end if users
}
echo "</table>";

}else if($_GET['stats']==1){

//---------Calculate---------
//$timez=60*60*24*5; //secs*mins*hours*days
$timez=60*60*24*30*12*100; //secs*mins*hours*days
$timey=60*60*24*365.25;
$timem=60*60*24*31;
$timew=60*60*24*7;
$timed=60*60*24*1;
$timeh=60*60*1*1;

$sql="SELECT COUNT(*) as num FROM Users WHERE unix_timestamp(last_access)>unix_timestamp(NOW())-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalchars=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users";
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$total=$row['num'];}

//$sql="SELECT COUNT(*) as num FROM Users WHERE unix_timestamp(last_access)>unix_timestamp(NOW())-".$timey;
//$result=mysql_query($sql) or die();
//while($row=mysql_fetch_array($result)){$totaly=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE unix_timestamp(last_access)>unix_timestamp(NOW())-".$timem;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalm=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE unix_timestamp(last_access)>unix_timestamp(NOW())-".$timew;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalw=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE unix_timestamp(last_access)>unix_timestamp(NOW())-".$timed;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totald=$row['num'];}

//$sql="SELECT COUNT(*) as num FROM Users WHERE unix_timestamp(last_access)>unix_timestamp(NOW())-".$timeh;
//$result=mysql_query($sql) or die();
//while($row=mysql_fetch_array($result)){$totalh=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=1 && hp>0 && unix_timestamp(last_access)>unix_timestamp(NOW())-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalsur=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=0 && hp>0 && unix_timestamp(last_access)>unix_timestamp(NOW())-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalzom=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=0 && hp=0 && unix_timestamp(last_access)>unix_timestamp(NOW())-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalded=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=1 && hp=0 && unix_timestamp(last_access)>unix_timestamp(NOW())-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalrez=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Ability, Users WHERE Fid=PlayerID && alive=1 && hp>0 && SkillID=22 && last_access>NOW()-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalhed=$row['num'];}
?>
<h2>The City of Portland</h2>

<font color=white>
<p>Active Characters : <b><?php echo $totalchars; ?></b>
<br>Standing Survivors : <?php echo $totalsur; ?> (<?php echo Round($totalsur/$totalchars*100); ?>%)
<br>Standing Zombies : <?php echo $totalzom; ?> (<?php echo Round($totalzom/$totalchars*100); ?>%)

<br>Dead Bodies : <?php echo $totalded; ?> 
<br>Revivifying Bodies : <?php echo $totalrez; ?> 

<br>Standing Zombie Hunters : <?php echo $totalhed; ?> 
<br>Christmas Trees : 0 

<br><br>(Active characters are those that haven't idled out after ninety days, all above subsets are subsets of active characters. Dead bodies include dead survivors and zombies, but not revivifying corpses. The Zombie Hunter count does not include hunters who are currently zombies themselves.)<br>

<?php // <br>Players active in the last twelve months: <?php echo $totaly;
?>
<br>Players active in the last month: <?php echo $totalm; ?>
<br>Players active in the last week: <?php echo $totalw; ?>
<br>Players active in the last day: <?php echo $totald; ?>
<?php // <br>Players active in the last hour: <?php echo $totalh;
?>
<br>Total players in game history : <?php echo $total; ?>

</p><p>Mobile Network Coverage : 0% <br></p>
<?php
}else if($_GET['class']==1){
?>
<h2>Class Breakdown</h2>

<font color=white>
<table>
<tr><td>Level</td><td>Military</td><td>Scientist</td><td>Civilian</td><td>Zombie</td><td>Total</td></tr>
<tr><td>---</td><td>--------</td><td>---------</td><td>--------</td><td>------</td><td>------</td></tr>
<?php
$sql="select U.class, A.PlayerID, count(A.PlayerID) as level from Ability A, Users U WHERE U.fid=A.PlayerID group by PlayerID order by level,class asc;";
$result=mysql_query($sql) or die();

while($row=mysql_fetch_array($result)){
  if($row['level']!=$lastlevel){
    if(($lastm+$lasts+$lastc+$lastz)>0)echo "<tr><td>".$lastlevel."</td><td>".$lastm."</td><td>".$lasts."</td><td>".$lastc."</td><td>".$lastz."</td><td>".($lastm+$lasts+$lastc+$lastz)."</td></tr>";
    $totalm=$totalm+$lastm;
    $totals=$totals+$lasts;
    $totalc=$totalc+$lastc;
    $totalz=$totalz+$lastz;
    $lastm=0;
    $lasts=0;
    $lastc=0;
    $lastz=0;
    $lastlevel=$row['level'];
  }else{
    $changed=1;
  }
  switch($row['class']){
    case 1:
    case 2:
    case 8:
    $lastm=$lastm+1; break;
    case 3:
    case 4:
    case 9:
    $lasts=$lasts+1; break;
    case 5:
    case 6:
    case 7:
    case 10:
    case 11:
    case 0:
    $lastc=$lastc+1; break;
    default:
    $lastz=$lastz+1;
  }
}
  if($changed==1){
    echo "<tr><td>".$lastlevel."</td><td>".$lastm."</td><td>".$lasts."</td><td>".$lastc."</td><td>".$lastz."</td><td>".($lastm+$lasts+$lastc+$lastz)."</td></tr>";
    $totalm=$totalm+$lastm;
    $totals=$totals+$lasts;
    $totalc=$totalc+$lastc;
    $totalz=$totalz+$lastz;
  }

echo "<tr><td>---</td><td>--------</td><td>---------</td><td>--------</td><td>------</td><td>------</td></tr>";
echo "<tr><td>Total</td><td>".$totalm."</td><td>".$totals."</td><td>".$totalc."</td><td>".$totalz."</td><td>".($totalm+$totals+$totalc+$totalz)."</td></tr>";
?>
</table><br>
<?php
}else if($_GET['group']==1){
?>
<h2>Group Rankings</h2>
<font color=white>
<p><table cellpadding=4>
<tr><th>Group</th><th>Known Members</th><th>Average Level</th><th>Rating</th></tr>
<tr><td>-</td><td>-</td><td>-</td><td>-</td></tr>
</table><br>(Groups with fewer than ten members aren't 
shown. Idle characters aren't counted. A group's 'Rating' is the total number of levels that the group has
as a whole.)</p><hr><a href="index.php">Back to the Front Page</a></div>
<?php
}
?>
</blockquote>
</font>