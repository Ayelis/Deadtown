<?php

require_once('facebook.php'); // Initialize Facebook API functions and variables
require_once('facebook_config.php'); // Initialize API keys, require remote login
require('system_init.php'); // Initialize SQL access
require_once('system_skills.php'); // Function to get skill list

if(!is_numeric($_SESSION['fid']))
  die("No such user.");

$Fid=$_SESSION['fid'];

//----page start----
include("zombiecss.php");
?>
<div class="gp">
<?php
  if($_GET['reciprocal']==1){
    $rectag='&reciprocal=1';
    $sqlz='ToID';
    $sqly='Adder';
    echo "<h1>Who's Watching You</h1>";
  }else{
    $sqlz='Adder';
    $sqly='ToID';
    echo "<h1>Your Contacts List</h1>";
    $colorz='Color/';
  }

//Add to contacts
if(isset($_GET['add']) && is_numeric($_GET['add']) && $_GET['add']>0){
  $sql="select count(*) as c from Contacts where ".$sqlz."=".$Fid;
  $result=mysql_query($sql) or die(mysql_error());
  while($row=mysql_fetch_array($result)){
  $c=$row['c'];
  }
  if($c=="150"){ //Check if 150 contacts in list
    echo "Contacts list full.";
  }else{
    $sql="insert into Contacts values (".$Fid.",".$_GET['add'].",1) ON DUPLICATE KEY UPDATE Color=1";
    $result=mysql_query($sql) or die(mysql_error());
    echo "Added to Contacts.";
  }
}
?>
<?php
//Update contacts
if(isset($_POST['change'])){
  $DelToids=0;
  foreach($_POST as $key => $value){
    $subkey=substr($key,1);
    if(substr($key,0,1)=='c' && is_numeric($subkey)){
      if($value=='d'){
        $DelToids.=','.$subkey;
        $x=1;
      }else if(is_numeric($value)){
        //Change colors/Ignore status
        $sql="UPDATE Contacts SET Color=".$value." WHERE ToID=".$subkey." AND Adder=".$Fid;
        $result=mysql_query($sql) or die(mysql_error());
        $x=1;
      }
      if(strlen($DelToids)>1){
        //Delete contacts
        $sql="DELETE FROM Contacts WHERE Adder=".$Fid." AND Toid in (".$DelToids.")";
        $result=mysql_query($sql) or die(mysql_error());
      }
    }
  }
  if($x==1) echo "Changes applied.";
}
?>
<form action="fbmlcontacts.php" method="post"><input type=hidden name=change value=1><div align=center><br>
<table class="con gt">
<?php

  $sql="select ObjectID from Inventory where Number>0 AND PlayerID=".$Fid;
  $result=mysql_query($sql) or die(mysql_error());
  if(mysql_num_rows>0)
    $phone=1;

$sql="select C.Color,I.ObjectID,U.username,U.class,U.level,U.xp,U.clan,U.fid,UNIX_TIMESTAMP(last_access) as day,UNIX_TIMESTAMP(NOW()) as now from Contacts C, Users U LEFT JOIN Inventory I ON (I.PlayerID=U.fid AND ObjectID=5) where C.".$sqly."=U.fid AND C.".$sqlz."=".$Fid;

if(strlen($_GET['sort'])){
  switch($_GET['sort']){
    case 'name': $sql.=' ORDER BY username'; break;
    case 'class': $sql.=' ORDER BY class'; break;
    case 'level': $sql.=' ORDER BY level'; break;
    case 'xp': $sql.=' ORDER BY xp'; break;
    case 'group': $sql.=' ORDER BY group'; break;
    case 'colour': $sql.=' ORDER BY Color'; case 'color': break;
  }
  if($_GET['sort']=='phone' && $phone==1) $sql.=' ORDER BY ObjectID';
  if($_GET['desc']==1) $sql.=' DESC';
}

$result=mysql_query($sql) or die(mysql_error());
if(mysql_num_rows($result)<1)
  echo '<tr class=slim><td colspan=7><font color=white>No Contacts Listed</font></td></tr>';
else{
  echo '<tr class=slim><td><a href="fbmlcontacts.php?sort=name';
  if($_GET['sort']=='name' && !isset($_GET['desc'])) echo '&desc=1';
  echo '">Name</a></td>';

  if($phone==1){
  echo '<td><a href="fbmlcontacts.php?sort=phone';
  if($_GET['sort']=='phone' && !isset($_GET['desc'])) echo '&desc=1';
  echo '">Phone</a></td>';
  }

  echo '<td><a href="fbmlcontacts.php?sort=class'.$rectag;
  if($_GET['sort']=='class' && !isset($_GET['desc'])) echo '&desc=1';
  echo '">Class</a></td><td><a href="fbmlcontacts.php?sort=level'.$rectag;
  if($_GET['sort']=='level' && !isset($_GET['desc'])) echo '&desc=1';
  echo '">Level</a></td><td><a href="fbmlcontacts.php?sort=xp'.$rectag;
  if($_GET['sort']=='xp' && !isset($_GET['desc'])) echo '&desc=1';
  echo '">XP</a></td><td><a href="fbmlcontacts.php?sort=group'.$rectag;
  if($_GET['sort']=='group' && !isset($_GET['desc'])) echo '&desc=1';
  echo '">Group</a></td><td><a href="fbmlcontacts.php?sort=color'.$rectag;
  if($_GET['sort']=='color' && !isset($_GET['desc'])) echo '&desc=1';
  echo '">'.$colorz.'Action</a></td></tr>';
  $contacts=1;
}
while($row=mysql_fetch_array($result)){
$crossme=0;
  if($_GET['reciprocal']!=1){
    $color=$row['Color'];
  }
if($row['now']-$row['day']>2592000){
  $crossed=1;
  $crossme=1;
}

echo '<tr><td><a href="fbmlprofile.php?id='.$row['fid'].'" class="con'.$color.'">';
if($crossme==1) echo '<strike style="font-weight:normal">'.$row['username'].'</strike>';
else echo $row['username'];
echo '</a></td>';
if($row['ObjectID']==5 && $phone==1) echo '<td><a href="index.php?sms='.$row['fid'].'"><img src="http://cursedtower.com/zombie/img/phone.gif" height=16 width=16 border=0></a></td>';
echo '<td>';
  switch($row['class']){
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
  case 5:
  case 6:
  case 7:
  case 10:
  case 11:
    $Class="Civilian";
  break;
  default:
    $Class="Zombie";
  }
echo $Class;
echo '</td><td>'.$row['level'].'</td><td>'.$row['xp'].'</td><td>'.$row['clan'].'</td><td>';
  if($_GET['reciprocal']==1){
  echo '<a class=y href="fbmlcontacts.php?add='.$row['fid'].'">Add this user</a></td></tr>';
  }else{
  echo '<select class="cps" name="c'.$row['fid'].'">';
  echo '<option class="cp1" value="1"'; if($row['Color']=='1') echo ' SELECTED';
  echo '>grey<option class="cp2" value="2"'; if($row['Color']=='2') echo ' SELECTED';
  echo '>red<option class="cp3" value="3"'; if($row['Color']=='3') echo ' SELECTED';
  echo '>orange<option class="cp4" value="4"'; if($row['Color']=='4') echo ' SELECTED';
  echo '>yellow<option class="cp5" value="5"'; if($row['Color']=='5') echo ' SELECTED';
  echo '>green<option class="cp6" value="6"'; if($row['Color']=='6') echo ' SELECTED';
  echo '>blue<option class="cp7" value="7"'; if($row['Color']=='7') echo ' SELECTED';
  echo '>purple<option class="cp8" value="8"'; if($row['Color']=='8') echo ' SELECTED';
  echo '>black<option class="cp9" value="9"'; if($row['Color']=='9') echo ' SELECTED';
  echo '>white<option class="cpn" value=""'; if($row['Color']=='') echo ' SELECTED';
  echo '><option class="cpn" value="10"'; if($row['Color']=='10') echo ' SELECTED';
  echo '>ignore contact<option class="cpn" value="d">delete contact</select></td></tr>';
  }
}

echo '<tr><td colspan=5></td><td>';
  if($contacts && $_GET['reciprocal']!=1)
    echo '<input type="submit" value="Make changes" class="m">';
echo "</td><td></td></tr></table>";

if($crossed) echo "<p class=sm>Contacts with crossed-out names are &quot;missing in action&quot; - they haven't been seen in the city for at least a month, and are probably inactive.</p>";
if($contacts && $_GET['reciprocal']!=1) echo "<p class=sm>Apart from new contacts defaulting to grey, the colours have no intrinsic values - feel free to make up your own notation.<br> If you choose to ignore a contact, all of their dialogue and radio messages will be invisible to you.</p>";
else if($_GET['reciprocal']==1) echo '<br><a class=y href="fbmlcontacts.php">Return to your contact list</a><br>';
else echo '<p class=sm>To add some, view their profiles and click "add as a contact".</p>';
if($_GET['reciprocal']!=1) echo '<br><a class=y href="fbmlcontacts.php?reciprocal=1">See who has you on their list</a><br>';
?></div></form></div>
<p><a href='index.php' class='y'>Back to the City</p>