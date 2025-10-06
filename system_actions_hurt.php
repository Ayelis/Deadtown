<?php
if($_SESSION['class']==0)
	include('system_actions_gm.php');
//-----------------------------------------------
//Attacks
//-----------------------------------------------
if($_POST['weapon']){
$infect=0; //don't infect by default! (This is used in a query later, and only applies to non-survivors attacks)'
$item=0;
$attack="attack";
switch(true){ //get weapon
	  case ($_POST['weapon']=="pnw"):
	  case ($_POST['weapon']=="pn"):
	  case ($_POST['weapon']=="pne"):
	  case ($_POST['weapon']=="pw"):
	  case ($_POST['weapon']=="pe"):
	  case ($_POST['weapon']=="psw"):
	  case ($_POST['weapon']=="ps"):
	  case ($_POST['weapon']=="pse"):
	  case ($_POST['weapon']=="pi"):
	  case ($_POST['weapon']=="po"):
	  case ($_POST['weapon']=="p1"):
	  case ($_POST['weapon']=="p2"):
	  $ignore=1;
	  break;
  case ($_POST['weapon']=="hands"):
    if($_SESSION['alive']==1) $dontknow=1;
    else{
      $success=25;
      $damage=2;
      $attack="claw at";
      $damaged="clawed";
      if($_SESSION['mortis']) $success=35;
      if($_SESSION['rend']) $damage=3;
    }
  break;
  case ($_POST['weapon']=="bite"):
    if($_SESSION['alive']==1) $dontknow=1;
    else{
      $success=10;
      $damage=4;
      $attack="bite";
      $damaged="bit";
      if($_SESSION['mortis']) $success=20;
      if($_SESSION['lurch']) $success=$success+10;
      if($_SESSION['bite']) $infect=1; //now you can infect them
      if($_SESSION['digest']) $heals=2; //now you can gain health
    }
  break;
  case ($_POST['weapon']=="headbutt"):
    if($_SESSION['alive']==1) $dontknow=1;
    else{
      $success=10;
      $damage=3;
      $attack="headbutt";
      $damaged="butted";
      if($_SESSION['mortis']) $success=20;
    }
  break;
  case ($_POST['weapon']=="feeding drag"):
    if($_SESSION['alive']==1) $dontknow=1;
    else{
      $success=10;
      $damage=2;
      $damaged="dragged";
      if($_SESSION['mortis']) $success=20;
    }
  break;
  case ($_POST['weapon']=="punch"):
    if($_SESSION['alive']==0) $dontknow=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=1;
      $attack="punch";
      $damaged="punched";
    }
  break;
  case ($_POST['weapon']=="revolver"):
    if(!hasItem(11)) $donthave=1;
    else if ($_SESSION['loadedrevolver']==0) $rvnotloaded=1;
    else{
      $success=5;
      if($_SESSION['range']) $success=30;
      if($_SESSION['handgun']) $success=55;
      if($_SESSION['advhand']) $success=65;
      $damage=5;
      $damaged="shot";
      $revolver=1;
    }
    $item=11;
  break;
  case ($_POST['weapon']=="shotgun"):
    if(!hasItem(12)) $donthave=1;
    else if ($_SESSION['loadedshotgun']==0) $sgnotloaded=1;
    else{
      $success=5;
      if($_SESSION['range']) $success=30;
      if($_SESSION['shotgun']) $success=55;
      if($_SESSION['advshot']) $success=65;
      $damage=10;
      $damaged="shot";
      $shotgun=1;
    }
    $item=12;
  break;
  case ($_POST['weapon']=="flare gun"):
    if(!hasItem(10)) $donthave=1;
    else{
      $success=2.5;
      if($_SESSION['range']) $success=15;
      $damage=15;
      $damaged="shot";
      $flaregun=1;
    }
    $item=10;
  break;
  case ($_POST['weapon']=="gas can"):
    if(!hasItem(15)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=1;
      $damaged="smashed";
      $soak=50;
    }
    $item=15;
  break;
  case ($_POST['weapon']=="fire axe"):
    if(!hasItem(18)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      if($_SESSION['axe']) $success=40;
      $damage=3;
      $damaged="axed";
    }
    $item=18;
  break;
  case ($_POST['weapon']=="knife"):
    if(!hasItem(19)) $donthave=1;
    else{
      $success=20;
      if($_SESSION['melee']) $success=35;
      if($_SESSION['knife']) $success=50;
      $damage=2;
      $damaged="stabbed";
    }
    $item=19;
  break;
  case ($_POST['weapon']=="crowbar"):
    if(!hasItem(20)) $donthave=1;
    else{
      $success=5;
      if($_SESSION['melee']) $success=20;
      $damage=2;
      $damaged="barred";
    }
    $item=20;
  break;
  case ($_POST['weapon']=="baseball bat"):
    if(!hasItem(21)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=2;
      $damaged="batted";
    }
    $item=21;
  break;
  case ($_POST['weapon']=="ski pole"):
    if(!hasItem(22)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=2;
      $damaged="speared";
    }
    $item=22;
  break;
  case ($_POST['weapon']=="tennis racket"):
    if(!hasItem(23)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=2;
      $damaged="racketed";
    }
    $item=23;
  break;
  case ($_POST['weapon']=="lead pipe"):
    if(!hasItem(24)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=2;
      $damaged="hit";
    }
    $item=24;
  break;
  case ($_POST['weapon']=="cricket bat"):
    if(!hasItem(25)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=3;
      $damaged="cricketed";
    }
    $item=25;
  break;
  case ($_POST['weapon']=="fencing foil"):
    if(!hasItem(26)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=2;
      $damaged="foiled";
    }
    $item=26;
  break;
  case ($_POST['weapon']=="golf club"):
    if(!hasItem(27)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=2;
      $damaged="clubbed";
    }
    $item=27;
  break;
  case ($_POST['weapon']=="hockey stick"):
    if(!hasItem(28)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=3;
      $damaged="served";
    }
    $item=28;
  break;
  case ($_POST['weapon']=="pool cue"):
    if(!hasItem(29)) $donthave=1;
    else{
      $success=25;
      if($_SESSION['melee']) $success=40;
      $damage=2;
      $damaged="cued";
    }
    $item=29;
  break;
  case ($_POST['weapon']=="newspaper"):
    if(!hasItem(33)) $donthave=1;
    else{
      $success=100;
      $damage=0;
      $newspaper=1;
      $damaged="informed";
    }
    $item=33;
  break;
  case ($_POST['weapon']=="toolbox"):
    if(!hasItem(38)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=2;
      $damaged="smashed";
    }
    $item=38;
  break;
  case ($_POST['weapon']=="beer bottle"):
    if(!hasItem(34)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=3;
      $damaged="hit";
    }
    $item=34;
  break;
  case ($_POST['weapon']=="wine bottle"):
    if(!hasItem(35)) $donthave=1;
    else{
      $success=10;
      if($_SESSION['melee']) $success=25;
      $damage=3;
      $damaged="hit";
    $item=35;
    }
  break;
}
}
//-----------------------------------------------
//Attacks on people
//-----------------------------------------------
if((is_numeric($_POST['target']) || $_POST['target']=='z') && $_POST['weapon']){
  $sql2="SELECT fid,x,y,alive,hp,username,infected, Color FROM zombies.Users LEFT JOIN Contacts ON (Toid=fid AND Adder=".$_SESSION['fid'].") LEFT JOIN Ability ON (PlayerID=fid AND SkillID=19) WHERE fid!=".$_SESSION['fid']." AND DATE_ADD(last_access,INTERVAL ".$_SESSION['idledays']." DAY)>NOW() AND hp>0 AND inside=".$_SESSION['inside']." AND x=".$_SESSION['x']." AND y=".$_SESSION['y']." ORDER BY scanned DESC,last_access ASC";
  $result2=mysql_query($sql2) or die("sql2".mysql_error()." - ".$sql2);
  while($row2=mysql_fetch_array($result2)){
      if($row2['fid']==$_POST['target'] || ($_POST['target']=='z' && $row2['alive']==0 && $row2['hp']>0)){ //targeted person
        $_SESSION['targetfid']=$row2['fid'];
        $_SESSION['targetname']=$row2['username'];
        $_SESSION['targetscanname']=$_SESSION['targetname'];
        if($_POST['target']=='z'){
        $_SESSION['targetname']="the zombie";
        $_SESSION['zedsin']=1;
        }
        $_SESSION['targethp']=$row2['hp'];
        $_SESSION['targetgender']=$row2['gender'];
        $_SESSION['targetalive']=$row2['alive'];
        $_SESSION['targetinfected']=$row2['infected'];
        $_SESSION['targetcolor']=$row2['Color'];
        if($row2['SkillID']==19) $_SESSION['targetbody']=1;
    }
  }
}
    if((is_numeric($_POST['target']) || $_POST['target']=='z') && $_POST['weapon'] && $_SESSION['pacifismday']==1 && !$newspaper==1)
      $_SESSION['action'].="You don't feel like it."; //Pacifism day
    else if($_POST['target'] && $_POST['weapon']){

    if($ignore==1) $ignore=0;
    else if($donthave==1) $_SESSION['action']="You don't have a ".$_POST['weapon']."!";
    else if($dontknow==1) $_SESSION['action']="You can't do that right now!";
    else if(($rvnotloaded==1 && $_POST['weapon']=='revolver') || ($sgnotloaded==1 && $_POST['weapon']=='shotgun')) $_SESSION['action']="Your ".$_POST['weapon']." is out of ammunition.";
    else if($newspaper==1 && $_SESSION['pacifismday']==1){
        if(is_numeric($_POST['target']) && $_SESSION['targetfid']!=$_POST['target'])
          $_SESSION['action']="That target is no longer here.";
        else if($_POST['target']=='z' && $_SESSION['zedsin']==0)
          $_SESSION['action']="That target is no longer here.";
        else{
		$_SESSION['action']="You show ";
	          if($_POST['target']=="z")
	            $_SESSION['action'].="a zombie";
	          else
	            $_SESSION['action'].=linkName($row['Fid'],$row['Name']);
			$_SESSION['action']=" the newspaper. It's Pacifism Day today!";
		ap(-1);
		}
		qcache($_SESSION['fid']," shows you the newspaper. The headline reads; It's Pacifism Day today!",1,-1,$_POST['target']);
	}else{
      $_SESSION['action'].="You ".$attack." ";
      if(is_numeric($_POST['target']) || $_POST['target']=="z"){
        if(is_numeric($_POST['target']) && $_SESSION['targetfid']!=$_POST['target'])
          $_SESSION['action']="That target is no longer here.";
        else if($_POST['target']=='z' && $_SESSION['zedsin']==0)
          $_SESSION['action']="That target is no longer here.";
        else{
	        //get name, hp, gender
	        $_SESSION['action'].=$_SESSION['targetname'];
	        $fid=$_SESSION['targetfid'];
	        $hp=$_SESSION['targethp'];
	        $gender=$_SESSION['targetgender'];
	        $flakked=flakked($fid);
	        $rotted=rotted($fid);

		if($revolver==1) shootRevolver();
		else if($shotgun==1) shootShotgun();
		else if($flaregun==1){
			shootFlaregun();
			if(soaked($fid)){
				$gas="wearing=REPLACE(Users.wearing, 'g', '_'), "; //gasoline burns
				$damage=$damage*2; //so does the target
			}
		}
		$origdmg=$damage;
		if(dark()) $success=FLOOR($success/2); //Harder to hit in the dark!
                if($_SESSION['class']==0) $success=100; //GMs always hit
        if(rollPercent($success)){
        	if(($flaregun||$shotgun||$revolver) && ($flakked||$rotted)) $damage=$damage*0.8;

			switch(true){
			case ($attack=="canned"): qcache($_SESSION['fid'],-1,20,-1,$fid);break;
			case ($revolver==1): qcache($_SESSION['fid'],-1,21,-1,$fid,-1,-1,-1,$damage);break;
			case ($shotgun==1): qcache($_SESSION['fid'],-1,22,-1,$fid,-1,-1,-1,$damage);break;
			case ($flaregun==1): qcache($_SESSION['fid'],-1,23,-1,$fid,-1,-1,-1,$damage);break;
			case ($attack=="bite"): qcache($_SESSION['fid'],-1,31,-1,$fid,-1,-1,-1,4);break;
			case ($attack=="claw at"): qcache($_SESSION['fid'],-1,32,-1,$fid,-1,-1,-1,$damage);break;
			case ($attack=="dragged"): qcache($_SESSION['fid'],-1,33,-1,$fid);break;
			case ($attack=="headbutt"): qcache($_SESSION['fid'],-1,37,-1,$fid);break;
			default: qcache($_SESSION['fid'],$damaged,40,-1,$fid,-1,-1,-1,$damage);
			}

			if($flaregun==1 && $damage>15)
				$_SESSION['action'].= ", igniting their clothes";

			$_SESSION['action'].=" for ".$origdmg." damage.";
			if($origdmg>$damage){
				$absorb=$origdmg-$damage;
				if($absorb>1) $absp="s";
				if($rotted && $_POST['target']=="z")
					$_SESSION['action'].=" Their rotten flesh absorbs $absorb point".$absp." of that damage.";
				else if($flakked)
					$_SESSION['action'].=" Their kevlar vest absorbs $absorb point".$absp." of that damage.";
			}

          $newhp=$hp-$damage;
          if($infect==1 && $_SESSION['targetinfected']==0){
          	$_SESSION['action'].=" They become infected.";
		qcache($_SESSION['fid'],-1,42,-1,$fid,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
          }
          if($attack=="bite" && $heals>0){
                if($newhp<0) $heals=heals+$newhp;
          	$_SESSION['action'].=" You gain ".$heals." HP.";
                $sql="UPDATE Users SET Hp=Hp+".$heals." WHERE fid=".$_SESSION['fid'];
                $result=mysql_query($sql) or die(mysql_error());
                $_SESSION['hp']=$_SESSION['hp']+$heals;
          }
          if($newhp>0){//don't die
            switch(true){
              case ($_POST['target']=="z"): $_SESSION['action'].=" It drops"; break;
              case ($gender=="male"): $_SESSION['action'].=" He drops"; break;
              case ($gender=="female"): $_SESSION['action'].=" She drops"; break;
              default: $_SESSION['action'].=" They drop";
            }
            $_SESSION['action'].=" to ".$newhp." HP.";
          }else{//die
            $newhp=0;
            $alive=" Alive=0, scanned=0, diedtimes=diedtimes+1, firstdied=CONCAT(firstdied,NOW()), lastdied=NOW(), ".$gas;
			if($_POST['target']=="z") $item=-1;
			if($_SESSION['headshot'] && $_POST['target']=="z") {
				$HS=" takes a Headshot and";
				$alive.="headshot=1,";
				qcache($_SESSION['fid'],-1,25,-1,$fid,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside'],$item);
			}else{
				qcache($_SESSION['fid'],-1,24,-1,$fid,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside'],$item);
			}
            switch(true){
              case ($_POST['target']=="z"): $_SESSION['action'].=" It".$HS." dies."; break;
              case ($gender=="male"): $_SESSION['action'].=" He".$HS." dies."; break;
              case ($gender=="female"): $_SESSION['action'].=" She".$HS." dies."; break;
              default: $_SESSION['action'].=" They".$HS." die.";
            }
            $damage=$damage+10;
          } //die or not

          //update person
          $sql="UPDATE Users SET".$alive." HP=".$newhp.", Infected=".$infect." WHERE fid=".$fid;
          $result=mysql_query($sql) or die(mysql_error());
		if($_SESSION['alive']==$alive) $damage=FLOOR($damage/2);
		apxp(-1,$damage);
        }else{ //not hit
		ap(-1);
          $_SESSION['action'].=" and miss.";
        } //hit?
        } //target still here?
      }
    } //don't have or don't know
  } //attack

?>