<?php
//unfinished:
//radio room queue (reverse entire queue!)
//groan queue
//get-name left-join contacts
//showzed contacts?

require('system_sessionstart.php');

//=========================================================
// Functions for the game and other general features
//=========================================================
function isUser($uid){
  $sql="SELECT * FROM zombies.Users WHERE fid = ".(0+$uid);
  $result = mysql_query($sql) or die("sf1:".mysql_error());
  $num_rows = mysql_num_rows($result);
  if($num_rows>0) return TRUE;
  return FALSE;
}
//----------------------------------------------------------------
function giveItem($item=0,$ammo=0,$var=0){
  if($_SESSION['weight']<100){
    if($item==0){$item=(rand()%8)+21;} //Random improvised weapon for consumer
    $sql="INSERT INTO zombies.Inventory VALUES (".$_SESSION['fid'].",".$item.",1,".$ammo.",".$var.") ON DUPLICATE KEY UPDATE number=number+1, ammo=ammo+".$ammo;
    $result = mysql_query($sql) or die("sf2:".mysql_error());
    return $item;
  }else{
    $_SESSION['action']="You cannot carry any more.";
  }
}
function hasItem($item){
  if($_SESSION['items'][$item]==true) return true;
  return false;
}
function checkforItem($item){
  $sql="SELECT * FROM zombies.Inventory WHERE ObjectID=".$item." AND number>0 AND PlayerID = ".$_SESSION['fid'];
  $result = mysql_query($sql) or die("sf30:".mysql_error());
  $num_rows = mysql_num_rows($result);
  if($num_rows==1) return true;
  return false;
}

function getWeight($fid){
$sql="SELECT * FROM Inventory WHERE Number>0 AND PlayerID = ".$fid;
$result=mysql_query($sql) or die(mysql_error());
while($row=mysql_fetch_array($result)){

switch($item){
case 11: //handgun
case 2: //binoculars
case 4: //radio
case 6: //tagger
case 17: //camcorder
case 20: //crowbar
case 22: //pole --sporting goods
case 23: //racket
case 24: //pipe
case 25: //bat
case 26: //foil
case 27: //club
case 28: //stick
case 29: //cue
case 35: //wine
case 37: //wirecutters
  $weight+=4;
break;

case 12: //shotgun
case 18: //fire axe
case 102: //shovel?
case 46: //skull?
  $weight+=6;
break;

case 15: //gas can
  $weight+=10;
break;

case 7: //genny
case 8: //transceiver
case 39: //Painting?
case 40: //Glass Piece?
case 41: //Sculpture?
case 42: //Skeleton?
case 43: //Statue?
case 44: //Stuffed Animal?
case 45: //Tapestry?
case 51: //Plastic Christmas Tree?
case 52: //Dead Fir Tree?
case 53: //Pumpkin?
  $weight+=20;
break;

case 38: //toolbox
  $weight+=16;
break;

case 50: //candy
case 200: //coin
  $weight+=0;
break;
default:
  $weight+=2;
}//end switch
}//end while
  return $weight;
}

function needsItem($item){ //not listed as 'discard' on profile
  $pos=$item;
  switch ($item){
    case 39:
    case 40:
    case 41:
    case 42:
    case 43:
    case 44:
    case 45:
    case 46: $pos=39; break; //Museum Decor I
    case 47:
    case 48: 
    case 49:
    case 50: 
    case 51: 
    case 52: 
    case 53: 
    case 54: $pos=40; //Holiday Decor
  }
  if(substr($_SESSION['ignorestring'],($pos-1),1)==0) return false;
  return true;
}
function dropItem($item,$num=1,$ammo=0,$var=0){
    $sql="UPDATE zombies.Inventory SET Number=Number-".$num.", Ammo=".$ammo." WHERE Number>".$num." AND PlayerID=".$_SESSION['fid']." AND ObjectID=".$item." AND Channel=".$var;
    $result = mysql_query($sql) or die("sf3a:".mysql_error());
    if(mysql_affected_rows()<1){
      $sql="DELETE FROM zombies.Inventory WHERE PlayerID=".$_SESSION['fid']." AND ObjectID=".$item;
      $result = mysql_query($sql) or die("sf3b:".mysql_error());
      $_SESSION['items'][$item]==false;
    }
}
//----------------------------------------------------------------
function giveAbility($ability){
  $sql="INSERT INTO zombies.Ability VALUES (".$_SESSION['fid'].",".$ability.")";
  $result = mysql_query($sql) or die("sf4:".mysql_error());
  return $ability;
}
//----------------------------------------------------------------
      function notNearBuilding(){ //near a building!
        switch(TRUE){
                case ($_SESSION['bldg']<8):
                case ($_SESSION['bldg']==15):
                case ($_SESSION['bldg']==36):
                case ($_SESSION['bldg']==40):
                case ($_SESSION['bldg']==42):
                return TRUE;
        }
        return FALSE;
      }
      function wearingMask(){ //wearing mask item on profile
        return false;
      }
//----------------------------------------------------------------
	  function disinfectedap($ap){ //alter user's ap
	if($_SESSION['class']==0) $ap=0;
            $sql="UPDATE Users SET Ap=Ap+".$ap.", last_access=NOW() WHERE fid=".$_SESSION['fid'];
            $result=mysql_query($sql) or die("sf6a:".mysql_error());
            $_SESSION['ap']=$_SESSION['ap']+$ap;
          }
	  function ap($ap){ //alter user's ap
	if($_SESSION['class']==0) $ap=0;
        if($_SESSION['infected']==1){
           $_SESSION['infectiondmg']="<li>You lost 1HP to your infection.";
           $_SESSION['hp']=$_SESSION['hp']-1;
           if($_SESSION['hp']<1){
              $_SESSION['hp']=0;
              $_SESSION['alive']=0;
              $_SESSION['infectiondmg'].=" You slump to the floor, dead.";
           }
        }
            $sql="UPDATE Users SET Ap=Ap+".$ap.", Hp=".$_SESSION['hp'].", Alive=".$_SESSION['alive'].", last_access=NOW() WHERE fid=".$_SESSION['fid'];
            $result=mysql_query($sql) or die("sf6b:".mysql_error());
            $_SESSION['ap']=$_SESSION['ap']+$ap;
	  }
	  function xp($xp){ //alter user's xp
            $sql="UPDATE Users SET Xp=Xp+".$xp.", last_access=NOW() WHERE fid=".$_SESSION['fid'];
            $result=mysql_query($sql) or die("sf7:".mysql_error());
            $_SESSION['xp']=$_SESSION['xp']+$xp;
	  }
	  function apxp($ap,$xp){ //alter user's xp
        if($_SESSION['infected']==1){
           $_SESSION['infectiondmg']="<li>You lost 1HP to your infection.";
           $_SESSION['hp']=$_SESSION['hp']-1;
           if($_SESSION['hp']<1){
              $_SESSION['hp']=0;
              $_SESSION['alive']=0;
              $_SESSION['infectiondmg'].=" You slump to the floor, dead.";
           }
        }
	  		if($_SESSION['class']==0) $ap=0;
            $sql="UPDATE Users SET Ap=Ap+".$ap.", Xp=Xp+".$xp.", Hp=".$_SESSION['hp'].", Alive=".$_SESSION['alive'].", last_access=NOW() WHERE fid=".$_SESSION['fid'];
            $result=mysql_query($sql) or die("sf8:".mysql_error());
            $_SESSION['ap']=$_SESSION['ap']+$ap;
            $_SESSION['xp']=$_SESSION['xp']+$xp;
	  }
	  function action(){ //user did something relevant
            $sql="UPDATE Users SET last_access=NOW() WHERE fid=".$_SESSION['fid'];
            $result=mysql_query($sql) or die("sf9:".mysql_error());
	  }

//=========================================================
// Functions for identifying nearby landmarks
//=========================================================
      function nearCrate(){ //crate item in outer room
        return false;
      }
      function nearSurvivor($x,$y){ //survivor nearby (for?)
		  $sql="SELECT * FROM zombies.Users WHERE Alive=1 AND HP>0 AND X=".$x." AND Y=".$y;
		  $result = mysql_query($sql) or die("sf10:".mysql_error());
		  $num_rows = mysql_num_rows($result);
		  if($num_rows>0) return TRUE;
		  return FALSE;
      }
      function nearDeads($deadsin){ //for body dumping
        if($_SESSION['inside']==1 && $deadsin>0) return true;
        return false;
      }
      function nearBlood(){ //for cleaning
        if($_SESSION['inside']==1 && strlen($_SESSION['bloodmsg'])>0) return true;
        return false;
      }
      function nearChains(){ //wirecutters check
        if($_SESSION['cades']==254) return true;
        return false;
      }
      function nearTransceiver(){ //radio check
        if($_SESSION['radio']>0) return TRUE;
        return false;
      }
      function nearGenerator(){ //check for fueling
        if($_SESSION['genhp']>0) return TRUE;
        return FALSE;
      }
	  function dark(){
		if($_SESSION['dark']==1){ //system_globals has darkness set for banks, clubs, and cinemas.
		    if(($_SESSION['btype']==20 || $_SESSION['btype']==22 || $_SESSION['btype']==25) && $_SESSION['gengas']==0) return TRUE;
			if($_SESSION['btype']==14 && $_SESSION['darkpubs'] && $_SESSION['gengas']==0) return TRUE; //and pubs
		}
	  	return FALSE; //we're not in a dark building
	  }
//----------------------------------------------------------------
function rollPercent($percnt){
  if((rand()%99)+1<$percnt) return true;
  return false;
}

function rollDice($dice){
  return ((rand()%$dice)+1);
}
//----------------------------------------------------------------
function validName($check){
  if(preg_match('/[^0-9A-Za-z _]{1,}/',$check)){ return true;}
  else{ return false;}
}

function validSpeech($check){
die($check);
  if(preg_match("/[^0-9A-Za-z _.?!']{1,}/",$check)){ return true;}
  else{ return false;}
}

function checkName($check){
  $name=mysql_real_escape_string($check);
  $sql="SELECT * FROM zombies.Users WHERE username='".$name."'";
  $result=mysql_query($sql) or die("sf11:".mysql_error());
  if(mysql_num_rows($result)>0) {return true;}
  else {return false;}
}

function randomNames(){
// A good function... Not the best, but... It draws via gender from the database, which contains 1000 most popular male names and 1000 most popular female names circa y2k, and 2000 most popular surnames circa 1990
  $x=0;
  $sql="(select Fname from Names order by rand() limit 2) union (select Lname from Surnames order by rand() limit 2)";
  //where gender = 'm'//'f'
  $result=mysql_query($sql) or die("sf12:".mysql_error());
  while($row=mysql_fetch_array($result)){
    $x=$x+1;
    $name[$x]=ucwords(strtolower($row[0]));
  }
  $namestring=$name[1]." ".$name[3]." or ".$name[2]." ".$name[4];
  return $namestring;
}

function uc_sentence_start( $value ) {
	preg_match_all( '/(\.\s*)([a-z])/m', $value, $matches, PREG_OFFSET_CAPTURE );
	for ($i=0; $i< count($matches[0]); $i++) {
	$match_pos = $matches[0][$i][1];
	$dot_space = $matches[1][$i][0];
	$char = $matches[2][$i][0];
	$replacement = $dot_space . strtoupper( $char );
	$value = substr_replace( $value, $replacement, $match_pos, strlen($replacement) );
	}
return $value;
}
//----------------------------------------------------------------
      function isHalloween(){ //holiday items check
        if(date("m")==10) return TRUE;
        return false;
      }
      function isChristmas(){ //holiday items check
        if(date("m")==12) return TRUE;
        return false;
      }
//=========================================================
// Functions for battles and tactics
//=========================================================
      function soaked($fid){ //covered in gasoline
		$sql="SELECT * FROM zombies.Users WHERE fid=$fid AND Wearing like '%g%'";
		$result = mysql_query($sql) or die("sf13:".mysql_error());
        if(mysql_num_rows($result)>0) return TRUE;
		return FALSE;
      }

      function flakked($fid){ //has kevlar
		$sql="SELECT * FROM zombies.Inventory WHERE PlayerID=$fid AND ObjectID=16";
		$result = mysql_query($sql) or die("sf14:".mysql_error());
        if(mysql_num_rows($result)>0) return TRUE;

        return FALSE;
      }
      function rotted($fid){ //has fleshrot
		$sql="SELECT * FROM zombies.Ability WHERE PlayerID=$fid AND SkillID=43";
		$result = mysql_query($sql) or die("sf15:".mysql_error());
        if(mysql_num_rows($result)>0) return TRUE;

        return FALSE;
      }
//----------------------------------------------------------------
function checkIn(){
  if((cadeLevelUnder(11)||$_SESSION['cades']==255) && $_SESSION['alive']==1) return true; //if you're alive, and the cades are VSB+2 or lower (or the doors are closed)
  if(cadeLevelUnder(1) && $_SESSION['alive']==0) return true; //if you're a zombie, and the doors are open
  return false;
}
function checkOut(){
  if(cadeLevelUnder(11)||$_SESSION['cades']==255) return true; //if the cades are VSB+2 or lower (or the doors are closed)
  return false;
}
//----------------------------------------------------------------
      function lowFuel(){ //check for fueling
        if($_SESSION['gengas']<5) return TRUE;
        return FALSE;
      }
      function cadeLevelUnder($cade){ //various checks related to entering, leaving, etc
        if($_SESSION['cades']<$cade) return true;
        return false;
      }
//----------------------------------------------------------------
      function zombiesInWay($zedsin){ //barricade prevention
        if(rollPercent($zedsin)) return false;
        return true;
      }
//----------------------------------------------------------------
function hurtNoKill($damage){
  $_SESSION['hp']=$_SESSION['hp']-$damage;
  if($_SESSION['hp']<1) $_SESSION['hp']=1;
}
function hurtKill($damage){
  $_SESSION['hp']=$_SESSION['hp']-$damage;
  if($_SESSION['hp']<1) $_SESSION['hp']=0;
}
function isProfane($speech){
$speech=strtolower(" ".$speech);

$word[1] = " asshole";
$word[3] = " cocksucker";
$word[4] = " cunt";
$word[5] = " fuck";
$word[6] = " motherfucker";
$word[7] = " piss";
$word[8] = " shit";
$word[9] = " tits";
$word[10] = " pussy";
$word[11] = " bitch";
$word[12] = " cum";
$word[13] = " penis";
$word[14] = " faggot";
$word[15] = " dicksucker";
$word[16] = " my dick";
$word[17] = " my cock";
$word[18] = " your dick";
$word[19] = " your cock";
$word[20] = " their dick";
$word[21] = " their cock";

foreach ($word as $filter){
  if(strpos($speech,$filter)) return true;
} 
return false;
}
//----------------------------------------------------------------
      function shootFlaregun(){ //decrement ammo
        dropItem(10);
      }
      function shootShotgun(){ //decrement ammo
        $sql="UPDATE Inventory SET Ammo=Ammo-1 WHERE ObjectID=12 AND PlayerID=".$_SESSION['fid'];
        $result=mysql_query($sql) or die("sf16:".mysql_error());
      }
      function shootRevolver(){ //decrement ammo
        $sql="UPDATE Inventory SET Ammo=Ammo-1 WHERE ObjectID=11 AND PlayerID=".$_SESSION['fid'];
        $result=mysql_query($sql) or die("sf17:".mysql_error());
      }
      function shootSpraycan(){ //decrement ammo
        $_SESSION['spraypaint']=$_SESSION['spraypaint']-1;
        if($_SESSION['spraycans']>ceil($_SESSION['spraypaint']/3)){
          $sql="UPDATE Inventory SET Number=Number-1,Ammo=Ammo-1 WHERE ObjectID=36 AND PlayerID=".$_SESSION['fid'];
          $result=mysql_query($sql) or die("sf26:".mysql_error());
          $_SESSION['spraycans']=$_SESSION['spraycans']-1;
        }else{
          $sql="UPDATE Inventory SET Ammo=Ammo-1 WHERE ObjectID=36 AND PlayerID=".$_SESSION['fid'];
          $result=mysql_query($sql) or die("sf26:".mysql_error());
        }
      }
//----------------------------------------------------------------
function nameOutsideDecor(){
	$count=0; //start with none of each item
	for($x=0;$x<strlen($_SESSION['decor']);$x=$x+2){
		$decor=substr($_SESSION['decor'],$x,2); //split decor into 2-letter tokens
		switch($decor){
			case 'hd': $redlights=1;break;
			case 'he': $greenlights=1;break;
			case 'hf': $whitelights=1;break;
		}
	} //for (each item)
	if($redlights || $greenlights || $whitelights){
		if($_SESSION['gengas']>0){
			if($redlights) $colors="red";
			if(strlen($colors)>0 && $greenlights) $colors.=", green";
			else if($greenlights) $colors.="green";
			if(strlen($colors)>0 && $whitelights) $colors.=", white";
			else if($whitelights) $colors.="white";
			if (substr_count($colors,", ") > 0) //multiple commas
				$colors= substr_replace($colors," and ",strrpos($colors,", "),1); //add proper grammar...
			$desc=", and ".$colors." Christmas lights edge the windows";
		}
	}//lights, trees
	return $desc;
}

function isDecor($item){
    for($x=0;$x<strlen($_SESSION['decor']);$x=$x+2){
      if(substr($_SESSION['decor'],$x,2)==$item) return true;
    }
    return false;
}
	function fullDecor(){
		if(strlen($_SESSION['decor'])==26) return true;
		return false;
	}
function addDecor($type){
	if(!fullDecor()){
		$decpos=strpos($_SESSION['decor'],$type);
		$strleftsize=$decpos;
		$strrightsize=strlen($_SESSION['decor'])-$strleftsize;
		$strleft=substr($_SESSION['decor'],0,$strleftsize);
		$strright=substr($_SESSION['decor'],$strleftsize,$strrightsize);
		$_SESSION['decor']=$strleft.$type.$strright;
                if($type=='hb')
                  $treed=", treed=NOW()";
          $sql="UPDATE Map SET decor='".$_SESSION['decor']."'".$treed." WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
          $result=mysql_query($sql) or die("sf-1:".mysql_error());
          return true;
	}else{
          return false;
        }
}
function nameDecor(){
$tinsel=0; //start with no tinsel
$count=0; //start with none of each item
	for($x=0;$x<strlen($_SESSION['decor']);$x=$x+2){
		$decor=substr($_SESSION['decor'],$x,2); //split decor into 2-letter tokens

$ddesc=''; //empty the last description
$dplur=''; //empty the last plural
switch($decor){
	case 'aa': $ddesc='antique mirror'; break;
	case 'ab': $ddesc='blown-glass sculpture'; break;
	case 'ac': $ddesc='glass bowl'; break;
	case 'ad': $ddesc='glass globe'; break;
	case 'ae': $ddesc='glass statue'; break;
	case 'af': $ddesc='glass table'; break;
	case 'ag': $ddesc='glass vase'; break;
	case 'ba': $ddesc='abstract painting'; break;
	case 'bb': $ddesc='African painting'; break;
	case 'bc': $ddesc='conceptual painting'; break;
	case 'bd': $ddesc='contemporary painting'; break;
	case 'be': $ddesc='cubist painting'; break;
	case 'bf': $ddesc='European painting'; break;
	case 'bg': $ddesc='fire-damaged painting'; break;
	case 'bh': $ddesc='torn painting'; break;
	case 'ca': $ddesc='clay figurine'; break;
	case 'cb': $ddesc='cremation urn'; break;
	case 'cc': $ddesc='earthenware vase'; break;
	case 'cd': $ddesc='Grecian urn'; break;
	case 'ce': $ddesc='Ming vase'; break;
	case 'cf': $ddesc='Terracotta statue'; break;
	case 'cg': $ddesc='Terracotta vase'; break;
	case 'da': $ddesc='African sculpture'; break;
	case 'db': $ddesc='conceptual sculpture'; break;
	case 'dc': $ddesc='cracked sculpture'; break;
	case 'dd': $ddesc='cubist sculpture'; break;
	case 'de': $ddesc='European sculpture'; break;
	case 'df': $ddesc='headless statue'; break;
	case 'dg': $ddesc='impressionist sculpture'; break;
	case 'ea': $ddesc='bird skeleton'; break;
	case 'eb': $ddesc='fish skeleton'; break;
	case 'ec': $ddesc='human skeleton'; break;
	case 'ed': $ddesc='lizard skeleton'; break;
	case 'ee': $ddesc='monkey skeleton'; break;
	case 'ef': $ddesc='skull'; break;
	case 'fa': $ddesc='stuffed alligator'; break;
	case 'fb': $ddesc='stuffed bear'; break;
	case 'fc': $ddesc='stuffed crocodile'; break;
	case 'fd': $ddesc='stuffed eagle'; break;
	case 'fe': $ddesc='stuffed fish'; break;
	case 'ff': $ddesc='stuffed lion head'; break;
	case 'fg': $ddesc='stuffed monkey'; break;
	case 'fh': $ddesc='stuffed moose head'; break;
	case 'fi': $ddesc='stuffed tiger head'; break;
	case 'ga': $ddesc='Dark tapestry'; $dplur='dark tapestries'; break;
	case 'gb': $ddesc='faded tapestry'; $dplur='faded tapestries'; break;
	case 'gc': $ddesc='French tapestry'; $dplur='French tapestries'; break;
	case 'gd': $ddesc='Greek tapestry'; $dplur='Greek tapestries'; break;
	case 'ge': $ddesc='historical tapestry'; $dplur='historical tapestries'; break;
	case 'gf': $ddesc='Medieval tapestry'; $dplur='Medieval tapestries'; break;
	case 'gg': $ddesc='mouldering tapestry'; $dplur='mouldering tapestries'; break;
	case 'gh': $ddesc='print of a tapestry'; $dplur='tapestry prints'; break;
	case 'gi': $ddesc='torn tapestry'; $dplur='torn tapestries'; break;
	case 'ha': $ddesc='carved pumpkin'; break;
	case 'hb': $firtree=1;$treed=$row['treed'];break;
	case 'hc': $plastictree=1;break;
	case 'hd': $redlights=1;break;
	case 'he': $greenlights=1;break;
	case 'hf': $whitelights=1;break;
	case 'hg': $ddesc='tinsel strand'; break;
}
	if($dplur=='') $dplur=$ddesc.'s';
	if($oldddesc==$ddesc){
		$count++;
	}else{
		if(strlen($oldddesc)>0){
			if(strlen($roomdesc)>0) $roomdesc.=", ";
			if($count>1) $roomdesc.=$count.' '.$olddplur;
			else $roomdesc.=$count.' '.$oldddesc;
		}
		$count=1;
	} //if multiple items
	$oldddesc=$ddesc;
	$olddplur=$dplur;
	} //for (each item)
	if(strlen($oldddesc)>0){ //item in last spot
			if(strlen($roomdesc)>0) $roomdesc.=", ";
			if($count>1) $roomdesc.=$count.' '.$olddplur;
			else $roomdesc.=$count.' '.$oldddesc;
	}
	if (substr_count($roomdesc,", ") > 0) //multiple commas
		$roomdesc= substr_replace($roomdesc," and ",strrpos($roomdesc,", "),1); //add proper grammar...

	if($firtree || $plastictree){
		if($firtree){
			if($_SESSION['treed']>10) $desc2="A long dead";
			else $desc2="A recently-cut";
			$desc2.=" fir tree has been propped up in a crude stand";
		}else{
			$desc2="A plastic Christmas tree has been set up here";
		}
		if($redlights) $colors="red";
		if(strlen($colors)>0 && $greenlights) $colors.=", ";
		if($greenlights) $colors.="green";
		if(strlen($colors)>0 && $whitelights) $colors.=", ";
		if($whitelights) $colors.="white";
		if (substr_count($colors,", ") > 0) //multiple commas
			$colors= substr_replace($colors," and ",strrpos($colors,", "),1); //add proper grammar...
		if(strlen($colors)>0 && $_SESSION['genhp']>0 && $_SESSION['gengas']>0) $lights=", decorated with ".$colors." lights";
		else if(strlen($colors)>0) $lights=", although its lights have no power";
		$desc2.=$lights.".";
	}else if($redlights || $greenlights || $whitelights){
		if($_SESSION['genhp']>0 && $_SESSION['gengas']>0){
			if($redlights) $colors="Red";
			if(strlen($colors)>0 && $greenlights) $colors.=", green";
			else if($greenlights) $colors.="Green";
			if(strlen($colors)>0 && $whitelights) $colors.=", white";
			else if($whitelights) $colors.="White";
			if (substr_count($colors,", ") > 0) //multiple commas
				$colors= substr_replace($colors," and ",strrpos($colors,", "),1); //add proper grammar...
			$desc2.=$colors." Christmas lights decorate the room.";
		}else $desc2="Christmas lights decorate the room, but the building has no power.";
	}//lights, trees
if(strlen($roomdesc)>0){
  switch($_SESSION['bldg']){
  case 9: $roomdesc=" One of the shops has been decorated with ".$roomdesc."."; break;
  //"The food court has been decorated with ".$roomdesc."."; break; //mall
  case 13: //" The enclosure is home to ".$roomdesc."."; break;
  case 14: $roomdesc=" The bar has been decorated with ".$roomdesc."."; break;
  case 26: $roomdesc=" The lobby has been decorated with ".$roomdesc."."; break;
  case 29: $roomdesc=" One room of the museum has been cleared, for the display of ".$roomdesc."."; break;
  case 31: $roomdesc=" One of the wards has been decorated with ".$roomdesc."."; break;
  //"One of the platforms has been decorated with ".$roomdesc."."; break; //rail
  case 24: $roomdesc=" The aisles of the church have been decorated with ".$roomdesc."."; break;
  default: $roomdesc=" The building has been decorated with ".$roomdesc.".";
  }
  $desc=$roomdesc;
}

if(strlen($desc2)>0) $desc.="<br><br>".$desc2;

return $desc;

}
//----------------------------------------------------------------
require('system_functions2.php');
?>
