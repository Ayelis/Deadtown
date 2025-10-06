<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html><head><title>DeadTown - Game Statistics</title><link rel="stylesheet" href="zombie.css">
</head><body bgcolor=#3b5998><div class="gp"><h1>Game Statistics</h1><hr>
<a href="stats.php?stats=1" class='y'>City Stats</a>
<a href="stats.php?class=1" class='y'>Class Stats</a>
<?php // <a href="stats.php?group=1" class='y'>Group Stats</a> ?>
<a href="index.php" class='y'>Back to the Front Page</a>
<hr>
<?php require('system_init.php'); ?>
<blockquote>
<?php
if($_GET['stats']==1){

//$timez=60*60*24*5; //secs*mins*hours*days
$timez=60*60*24*30*12*100; //secs*mins*hours*days
$timed=60*60*24*1;
$timeh=60*60*1*1;

$sql="SELECT COUNT(*) as num FROM Users WHERE last_access>NOW()-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalchars=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users";
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$total=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE last_access>NOW()-".$timed;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totald=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE last_access>NOW()-".$timeh;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalh=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=1 && hp>0 && last_access>NOW()-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalsur=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=0 && hp>0 && last_access>NOW()-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalzom=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=0 && hp=0 && last_access>NOW()-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalded=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Users WHERE alive=1 && hp=0 && last_access>NOW()-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalrez=$row['num'];}

$sql="SELECT COUNT(*) as num FROM Ability, Users WHERE Fid=PlayerID && alive=1 && hp>0 && SkillID=22 && last_access>NOW()-".$timez;
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){$totalhed=$row['num'];}
?>
<h2>The City of Portland</h2>

<p>Active Characters : <b><?php echo $totalchars; ?></b>
<br>Standing Survivors : <?php echo $totalsur; ?> (<?php echo Round($totalsur/$totalchars*100); ?>%)
<br>Standing Zombies : <?php echo $totalzom; ?> (<?php echo Round($totalzom/$totalchars*100); ?>%)

<br>Dead Bodies : <?php echo $totalded; ?> 
<br>Revivifying Bodies : <?php echo $totalrez; ?> 

<br>Standing Zombie Hunters : <?php echo $totalhed; ?> 
<br>Christmas Trees : 0 

<br><br>(Active characters are those that haven't idled out after five days, all above subsets are subsets of active characters. Dead bodies include dead survivors and zombies, but not revivifying corpses. The Zombie Hunter count does not include hunters who are currently zombies themselves.)<br>

<br>Players active in the last day: <?php echo $totald; ?>
<br>Players active in the last hour: <?php echo $totalh; ?>
<br>Total players in game history : <?php echo $total; ?>

</p><p>Mobile Network Coverage : 0% <br></p>
<?php
}else if($_GET['class']==1){
?>
<h2>Class Breakdown</h2>
<table>
<tr><td>Level</td><td>Military</td><td>Scientist</td><td>Civilian</td><td>Zombie</td></tr>
<tr><td>---</td><td>--------</td><td>---------</td><td>--------</td><td>------</td></tr>
<?php
$sql="select class, level from Users group by class order by level, class asc;";
$result=mysql_query($sql) or die();
while($row=mysql_fetch_array($result)){
  if($row['level']!=$lastlevel){
    echo "<tr><td>".$lastlevel."</td><td>".$lastm."</td><td>".$lasts."</td><td>".$lastc."</td><td>".$lastz."</td></tr>";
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
    echo "<tr><td>".$lastlevel."</td><td>".$lastm."</td><td>".$lasts."</td><td>".$lastc."</td><td>".$lastz."</td></tr>";
    $totalm=$totalm+$lastm;
    $totals=$totals+$lasts;
    $totalc=$totalc+$lastc;
    $totalz=$totalz+$lastz;
  }

echo "<tr><td>---</td><td>--------</td><td>---------</td><td>--------</td><td>------</td></tr>";
echo "<tr><td>Total</td><td>".$totalm."</td><td>".$totals."</td><td>".$totalc."</td><td>".$totalz."</td></tr>";
?>
</table><br>
<?php
}else if($_GET['group']==1){
?>
<h2>Group Rankings</h2><p><table cellpadding=4>
<tr><th>Group</th><th>Known Members</th><th>Average Level</th><th>Rating</th></tr>
<tr><td>-</td><td>-</td><td>-</td><td>-</td></tr>
</table><br>(Groups with fewer than ten members aren't 
shown. Idle characters aren't counted. A group's 'Rating' is the total number of levels that the group has
as a whole.)</p><hr><a href="index.php">Back to the Front Page</a></div>
<?php
}
?>
</blockquote>
</body></html>
