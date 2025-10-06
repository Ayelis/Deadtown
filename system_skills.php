<?php
function hasAbility($ability,$fid){
  $sql="SELECT * FROM zombies.Ability WHERE PlayerID=$fid AND SkillID=$ability";
  $result = mysql_query($sql) or die("ss1:".mysql_error());
  $num_rows = mysql_num_rows($result);
  if($num_rows>0) return TRUE;
  return FALSE;
}

function getSkills($fid){
    $sql="SELECT * FROM Ability WHERE PlayerID = ".$fid;
    $result=mysql_query($sql) or die("ss2:".mysql_error());
$_SESSION['range']=0;
$_SESSION['handgun']=0;
$_SESSION['advhand']=0;
$_SESSION['shotgun']=0;
$_SESSION['advshot']=0;
$_SESSION['melee']=0;
$_SESSION['knife']=0;
$_SESSION['axe']=0;
$_SESSION['parkour']=0;

$_SESSION['zombocom']=0;
$_SESSION['zombolab']=0;
$_SESSION['zombonet']=0;
$_SESSION['firstaid']=0;
$_SESSION['surgery']=0;
$_SESSION['diagnosis']=0;
$_SESSION['shopping']=0;
$_SESSION['bargains']=0;
$_SESSION['body']=0;
$_SESSION['tagging']=0;

$_SESSION['construction']=0;
$_SESSION['radios']=0;
$_SESSION['headshots']=0;
$_SESSION['fear']=0;
$_SESSION['blood']=0;
$_SESSION['trail']=0;
$_SESSION['death']=0;
$_SESSION['digestion']=0;
$_SESSION['bite']=0;
$_SESSION['mortis']=0;

$_SESSION['lurch']=0;
$_SESSION['grip']=0;
$_SESSION['rend']=0;
$_SESSION['grasp']=0;
$_SESSION['drag']=0;
$_SESSION['memories']=0;
$_SESSION['rattle']=0;
$_SESSION['groan']=0;
$_SESSION['ransack']=0;
$_SESSION['gesture']=0;

$_SESSION['gait']=0;
$_SESSION['anklegrab']=0;
$_SESSION['brainrot']=0;
$_SESSION['fleshrot']=0;

    while($row=mysql_fetch_array($result)){
	switch($row['SkillID']){
		case 1: $_SESSION['range']=1; break;
		case 2: $_SESSION['handgun']=1; break;
		case 3: $_SESSION['advhand']=1; break;
		case 4: $_SESSION['shotgun']=1; break;
		case 5: $_SESSION['advshot']=1; break;
		case 6: $_SESSION['melee']=1; break;
		case 7: $_SESSION['knife']=1; break;
		case 8: $_SESSION['axe']=1; break;
		case 9: $_SESSION['parkour']=1; break;

		case 10: $_SESSION['zombocom']=1; break;
		case 11: $_SESSION['zombolab']=1; break;
		case 12: $_SESSION['zombonet']=1; break;
		case 13: $_SESSION['firstaid']=1; break;
		case 14: $_SESSION['surgery']=1; break;
		case 15: $_SESSION['diagnosis']=1; break;
		case 16: $_SESSION['shopping']=1; break;
		case 17: $_SESSION['bargains']=1; break;
		case 18: $_SESSION['body']=1; break;
		case 19: $_SESSION['tagging']=1; break;

		case 20: $_SESSION['construction']=1; break;
		case 21: $_SESSION['radios']=1; break;
		case 22: $_SESSION['headshots']=1; break;
		case 23: $_SESSION['fear']=1; break;
		case 24: $_SESSION['blood']=1; break;
		case 25: $_SESSION['trail']=1; break;
		case 26: $_SESSION['death']=1; break;
		case 27: $_SESSION['digestion']=1; break;
		case 28: $_SESSION['bite']=1; break;
		case 29: $_SESSION['mortis']=1; break;

		case 30: $_SESSION['lurch']=1; break;
		case 31: $_SESSION['grip']=1; break;
		case 32: $_SESSION['rend']=1; break;
		case 33: $_SESSION['grasp']=1; break;
		case 34: $_SESSION['drag']=1; break;
		case 35: $_SESSION['memories']=1; break;
		case 36: $_SESSION['rattle']=1; break;
		case 37: $_SESSION['groan']=1; break;
		case 38: $_SESSION['ransack']=1; break;
		case 39: $_SESSION['gesture']=1; break;

		case 40: $_SESSION['gait']=1; break;
		case 41: $_SESSION['anklegrab']=1; break;
		case 42: $_SESSION['brainrot']=1; break;
		case 43: $_SESSION['fleshrot']=1; break;

	}//end switch
    }//end while
}//end function
?>