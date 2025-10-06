<?php
//========================
// GM Speech
//========================
if(isset($_POST['postnews']) && $_POST['postnews']!='' && $_SESSION['class']==0){
	$news=mysql_real_escape_string($_POST['postnews']);
	qcache($_SESSION['fid'],$news,0,-1,-1,0,0,0);
}

//========================
// Survivor Speech
//========================
if(isset($_POST['speech']) && $_SESSION['alive']==1){
	$speech=mysql_real_escape_string($_POST['speech']);
	if(strlen(trim($speech))>0){
		qcache($_SESSION['fid'],$speech,6,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
		$_SESSION['action']='You say "'.stripslashes($speech).'"';
		disinfectedap(-1);
	}else{
		$_SESSION['action']='You are speechless.';
		disinfectedap(-1);
	}
//	}else{ //Mysql_real_escape_string should take care of this
//		$_SESSION['action']="You can't say that.";
//	}
//========================
// Death Rattle
//========================
} else if(isset($_POST['speech']) && hasAbility(36,$_SESSION['fid'])){
	$strip=array("ch","j","th","zh","c","k","d","t","f","v","l","q","x");
	$vowels=array("e","o","u","w","y");

	$speech=substr_replace($strip,"",strtolower(mysql_real_escape_string($_POST['speech']))); //remove disallowed alphabetic characters
	$speech=substr_replace($vowels,"r",strtolower($speech)); //remove disallowed alphabetic characters
	$speech = preg_replace('/\s\s+/', ' ', $speech); //remove double spaces
	$speech = preg_replace('/[^\w .?!]/i','',$speech); //remove non-alphabetic characters, leaving limited punctuation
	$speech=substr_replace("r ","rh ",$speech); //replace r at word ends
	$speech=substr_replace("r.","rh.",$speech); //replace r at word ends
	$speech=substr_replace("r?","rh?",$speech); //replace r at word ends
	$speech=substr_replace("r!","rh!",$speech); //replace r at word ends
	$speech=substr_replace(" a "," hra ",$speech); //replace solo a
	$speech=uc_sentence_start($speech); //capitalize sentence start
	$speech=substr_replace(" .",".",$speech); //remove complacent spaces
	$speech=substr_replace(" ?","?",$speech); //remove complacent spaces
	$speech=substr_replace(" !","!",$speech); //remove complacent spaces
	$speech=ucfirst($speech); //capitalize sentence

	if(strlen(trim($speech))>0){
		qcache($_SESSION['fid'],$speech,14,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
		$_SESSION['action']='You say "'.$speech.'"';
		ap(-1);
	}else{
		$_SESSION['action']='You are speechless.';
		ap(-1);
	}
//========================
// Zombie Groans //You say "Graaaagh!"
//========================
}else if(substr(mysql_real_escape_string($_POST['speech']),0,2)=='zs'){
	$speech=substr($_POST['speech'],-1);
	switch($speech){
		case 1: $speech="Graagh."; break;
		case 2: $speech="Graaaagh!"; break;
		case 3: $speech="Grrrh."; break;
		case 4: $speech="Grh."; break;
		case 5: $speech="Mrh?"; break;
		case 6: $speech="Brnhr."; break;
	}
	if(strlen(trim($speech))>0){
		qcache($_SESSION['fid'],$speech,6,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
		$_SESSION['action']='You say "'.$speech.'"';
		ap(-1);
	}else{
		$_SESSION['action']='You are speechless.';
		ap(-1);
	}
}
//========================
// Flailing Gesture
//========================
if(substr(mysql_real_escape_string($_POST['gesture']),2)=='zg'){
	$gesture=substr($_POST['gesture'],0,1);
	switch($gesture){
		case 1: $speech="to the north."; break;
		case 2: $speech="to the northeast."; break;
		case 3: $speech="to the east."; break;
		case 4: $speech="to the southeast."; break;
		case 5: $speech="to the south."; break;
		case 6: $speech="to the southwest."; break;
		case 7: $speech="to the west."; break;
		case 8: $speech="to the northwest."; break;
		case 9:
			if($_SESSION['inside']==1)
				$speech="to the ceiling.";
			else
				$speech="to the sky.";
		break;
		case 0:
			if($_SESSION['inside']==1)
				$speech="to the floor.";
			else
				$speech="to the ground.";
		break;
		case a: $speech="to the building."; break;
		case b: $speech="to the barricades."; break;
		case g: $speech="to the generator."; break;
		case s: $speech="at the survivors."; break;
		case t: $speech="to the transceiver."; break;
		case z: $speech="at the zombies."; break;
		case w: $speech="to the window."; break;
		case l: $speech="to the wall."; break;
		case i: $speech="to yourself."; break;
		case u: $speech="to ".getName($_POST['fid'])."."; break;
	}
	qcache($_SESSION['fid'],$speech,6,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
	$_SESSION['action']='You gesture "'.$speech.'"';
	ap(-1);
}
//qcache($_SESSION['fid'],"gesture",15,-1,fid,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']); //"upwards"/"at the barricades" etc
//========================
// Transceiver
//========================
//mysql_real_escape_string(
//qcache(fid,"I'm on the radio!",7,27.55);
//========================
// Cellphone
//========================
//mysql_real_escape_string(
//qcache(0,"Your cell phone vibrates.",1,-1,fid)
//qcache(fid,"zombis lol how ru?",43,-1,fid);
//========================
// Graffiti
//========================
if(isset($_POST['graffiti']) && $_POST['graffiti']!='' && $_SESSION['alive']==1){
//qcache(fid,"zombi wuz heer!",?);
  $graffiti=trim(mysql_real_escape_string($_POST['graffiti']));
  $graffiti=substr($graffiti,0,50);
  if($_SESSION['spraycans']<1){
    $_SESSION['action']="That doesn't seem to work.";
  }else if(isProfane($graffiti) || $_SESSION['spraypaint']<1){
    $_SESSION['action']="The spray can hisses and runs out before writing anything.";
    ap(-1);
    dropitem(36);
  }else{
    if($graffiti==''){
      $_SESSION['action']='You spray a blank rectangle here.';
      ap(-1);
    }else if($_SESSION['sprayer']==$_SESSION['fid'] && $_SESSION['spray']==''){
      $_SESSION['action']='You spray <i>'.$graffiti.'</i> here.';
      ap(-1);
    }else if($_SESSION['sprayer']==$_SESSION['fid']){
      $_SESSION['action']='You improve your work.';
      ap(-1);
    }else{
      if($_SESSION['tagging']==1 && $_SESSION['inside']==0){ // Armories, Monuments and Police Departments
        $bt=$bldg[$_SESSION['x']][$_SESSION['y']];
        if($bt==35 || $bt==5 || $bt==32){ // Armories, Monuments and Police Departments
          apxp(-1,2);
        }else if($bt==22 || $bt==10 || $bt==11 || $bt==16){ // Banks, Mansions, Power Stations and Schools
          apxp(-1,1);
        }else{
          ap(-1);
        }
      }else{
        ap(-1);
      }
      $_SESSION['action']='You spray <i>'.$graffiti.'</i> here.';
    }
    if($_SESSION['tagging']!=1||rollPercent(33)){
      shootSpraycan(); //If you have tagging, spraycans last up to three times longer
      if($_SESSION['spraycans']==($_SESSION['spraypaint']/3)) $_SESSION['action'].="<br>The spray can hisses and runs out as you complete your work.";
      if($_SESSION['spraycans']==0) $_SESSION['action'].="<br><a class=y href='index.php?beg=can'>Ask Facebook for more spraycans</a>";

    }
    if($_SESSION['inside']==1) $in='In';
    else $in='Out';
    $sql='update Map set '.$in.'Spray="'.$graffiti.'", Sprayer'.$in.'='.$_SESSION['fid'].' where x='.$_SESSION['x'].' and y='.$_SESSION['y'];
    $result=mysql_query($sql) or die(mysql_error());
    $_SESSION['spray']=$graffiti;
    $_SESSION['sprayer']=$_SESSION['fid'];
  } //End Profanity Filter
} //End Graffiti

?>