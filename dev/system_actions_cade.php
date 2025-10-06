<?php

//-----------------------------------------------
//Barricades, Flavor text
//-----------------------------------------------
if($_SESSION['ap']>0 || $_SESSION['class']==0){

    if(substr($_SERVER['QUERY_STRING'],0,5)=='smash') $_SESSION['action']=$_SESSION['cades'].$_SESSION['alive'].$_SESSION['inside'];

    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-q' && $_SESSION['cades']==254 && hasItem(37)){
ap(-1);
          if($_SESSION['btype']==3 || 27){ //Zoo/Junkyard
		$_SESSION['action']="You cut an entrance into the fencing.";
          }else if($_SESSION['btype']==21 || 18){ //Factory/Warehouse
		$_SESSION['action']="You snip through the padlock with ease.";
          }else if($_SESSION['btype']==11){ //Power Station
		$_SESSION['action']="Finding a weak link, you cut away the chains.";
          }
                qcache($_SESSION['fid'],-1,45,-1,-1,$_SESSION['x'],$_SESSION['y']);
                $_SESSION['cades']=0;
        $sql2="UPDATE zombies.Map SET barricade=0 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
        $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
    }else if(substr($_SERVER['QUERY_STRING'],0,3)=='use-q'){
		$_SESSION['action']="That doesn't seem to work.";
    }
    if(substr($_SERVER['QUERY_STRING'],0,5)=='close' && $_SESSION['cades']==0 && (hasability(35,$_SESSION['fid']) || $_SESSION['alive'])){
		$_SESSION['action']="You close the doors.";
                qcache($_SESSION['fid'],-1,12,-1,-1,$_SESSION['x'],$_SESSION['y']);
                $_SESSION['cades']=255;
ap(-1);
        $sql2="UPDATE zombies.Map SET barricade=255 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
        $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
    }else if(substr($_SERVER['QUERY_STRING'],0,5)=='close' && $_SESSION['cades']>0){
		$_SESSION['action']="The doors are already closed.";
    }else if(substr($_SERVER['QUERY_STRING'],0,5)=='close'){
		$_SESSION['action']="That doesn't seem to work.";
    }
    if(substr($_SERVER['QUERY_STRING'],0,5)=='smash' && $_SESSION['cades']==255 && $_SESSION['alive']==0 && $_SESSION['inside']==0){
		$_SESSION['action']="You smash open the doors.";
                qcache($_SESSION['fid'],-1,13,-1,-1,$_SESSION['x'],$_SESSION['y']);
                $_SESSION['cades']=0;
                ap(-10);
        $sql2="UPDATE zombies.Map SET barricade=0 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
        $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
    }else if(substr($_SERVER['QUERY_STRING'],0,4)=='open' && $_SESSION['cades']==255 && (hasability(35,$_SESSION['fid']) || $_SESSION['alive']) && $_SESSION['ap']>0){
		$_SESSION['action']="You open the doors.";
                qcache($_SESSION['fid'],-1,13,-1,-1,$_SESSION['x'],$_SESSION['y']);
                $_SESSION['cades']=0;
ap(-1);
        $sql2="UPDATE zombies.Map SET barricade=0 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
        $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
    }else if(substr($_SERVER['QUERY_STRING'],0,4)=='open' && $_SESSION['cades']==0){
		$_SESSION['action']="The doors are already open.";
    }else if(substr($_SERVER['QUERY_STRING'],0,4)=='open' && $_SESSION['cades']>0){
		$_SESSION['action']="The doors are barricaded, and cannot be easily opened.";
    }else if(substr($_SERVER['QUERY_STRING'],0,4)=='open'){
		$_SESSION['action']="That doesn't seem to work.";
    }
    if(substr($_SERVER['QUERY_STRING'],0,9)=='barricade' && $_SESSION['inside']==1 && hasability(20,$_SESSION['fid'])){
      switch($_SESSION['btype']){
      case 9: //Mall
        $chance=rollDice(16);
        switch($chance){
        case 1: $barritem="a 'sale' sign"; $barrpron="it"; break;
        case 2: $barritem="a dining table"; $barrpron="it"; break;
        case 3: $barritem="a freezer"; $barrpron="it"; break;
        case 4: $barritem="a mannequin"; $barrpron="it"; break;
        case 5: $barritem="a plastic barrier"; $barrpron="it"; break;
        case 6: $barritem="a plastic tree"; $barrpron="it"; break;
        case 7: $barritem="a refrigerator"; $barrpron="it"; break;
        case 8: $barritem="a shopping trolley"; $barrpron="it"; break;
        case 9: $barritem="a smashed television"; $barrpron="it"; break;
        case 10: $barritem="a table"; $barrpron="it"; break;
        case 11: $barritem="a vending machine"; $barrpron="it"; break;
        case 12: $barritem="an armchair"; $barrpron="it"; break;
        case 13: $barritem="an office chair"; $barrpron="it"; break;
        case 14: $barritem="some empty boxes"; $barrpron="them"; break;
        case 15: $barritem="some plastic seating"; $barrpron="it"; break;
        case 16: $barritem="some sign boards"; $barrpron="them"; break;
        }
      break;
      case 18: //warehouse
        $chance=rollDice(9);
        switch($chance){
        case 1: $barritem="a broken forklift"; $barrpron="it"; break;
        case 2: $barritem="a heavy cardboard box"; $barrpron="it"; break;
        case 3: $barritem="a large crate"; $barrpron="it"; break;
        case 4: $barritem="a wooden crate "; $barrpron="it"; break;
        case 5: $barritem="an empty crate"; $barrpron="it"; break;
        case 6: $barritem="an empty box"; $barrpron="it"; break;
        }
      break;
      case 13: //zoo enclosure
        $chance=rollDice(6);
        switch($chance){
        case 1: $barritem="a feeding trough"; $barrpron="it"; break;
        case 2: $barritem="some foliage"; $barrpron="it"; break;
        case 3: $barritem="some branches"; $barrpron="them"; break;
        case 4: $barritem="some rocks"; $barrpron="them"; break;
        case 5: $barritem="some loose planks"; $barrpron="them"; break;
        case 6: $barritem="some sheets of corrugated iron"; $barrpron="them"; break;
        }
      break;
      case 19: //mechanic
        $chance=rollDice(58);
        switch($chance){
        case 1: $barritem="a car hood"; $barrpron="it"; break;
        case 2: $barritem="a locker"; $barrpron="it"; break;
        case 3: $barritem="a metal pipe"; $barrpron="it"; break;
        case 4: $barritem="a section of car chassis"; $barrpron="it"; break;
        case 5: $barritem="a locker"; $barrpron="it"; break;
        case 6: $barritem="an engine block"; $barrpron="it"; break;
        case 7: $barritem="some sections of car chassis"; $barrpron="them"; break;
        case 8: $barritem="some metal pipes"; $barrpron="them"; break;
        }
      break;
      case 20: //club
        $chance=rollDice(23);
        switch($chance){
        case 1: $barritem="a seat"; $barrpron="it"; break;
        case 2: $barritem="a speaker"; $barrpron="it"; break;
        case 3: $barritem="some seats"; $barrpron="them"; break;
        case 4: $barritem="a freezer"; $barrpron="it"; break;
        case 5: $barritem="a refrigerator"; $barrpron="it"; break;
        }
      break;
      case 21: //factory
        $chance=rollDice(57);
        switch($chance){
        case 1: $barritem="a piece of machinery"; $barrpron="it"; break;
        case 2: $barritem="a locker"; $barrpron="it"; break;
        case 3: $barritem="a trolley"; $barrpron="it"; break;
        case 4: $barritem="some corrugated iron"; $barrpron="it"; break;
        case 5: $barritem="some girders"; $barrpron="it"; break;
        case 6: $barritem="some iron bars"; $barrpron="it"; break;
        case 7: $barritem="some metal panels"; $barrpron="it"; break;
        }
      break;
      case 25: //cinema
        $chance=rollDice(53);
        switch($chance){
        case 1: $barritem="a projector"; $barrpron="it"; break;
        case 2: $barritem="a row of seats"; $barrpron="it"; break;
        case 3: $barritem="some seats"; $barrpron="it"; break;
        }
      break;
      case 29: //museum
        $chance=rollDice(53);
        switch($chance){
        case 1: $barritem="a display case"; $barrpron="it"; break;
        case 2: $barritem="some exhibits"; $barrpron="them"; break;
        case 3: $barritem="a cabinet"; $barrpron="it"; break;
        }
      break;
      case 30:
        $chance=rollDice(54);
        switch($chance){
        case 1: $barritem="a lab bench"; $barrpron="it"; break;
        case 2: $barritem="a piece of lab equipment"; $barrpron="it"; break;
        case 3: $barritem="a sofa from the lobby"; $barrpron="it"; break;
        case 4: $barritem="an empty medical cabinet"; $barrpron="it"; break;
        }
      break;
      case 31: //hospital
        $chance=rollDice(53);
        switch($chance){
        case 1: $barritem="a gurney"; $barrpron="it"; break;
        case 2: $barritem="a wheelchair"; $barrpron="it"; break;
        case 3: $barritem="an empty bed"; $barrpron="it"; break;
        }
      break;
      case 32: //police
        $chance=rollDice(54);
        switch($chance){
        case 1: $barritem="a locker"; $barrpron="it"; break;
        case 2: $barritem="a noticeboard"; $barrpron="it"; break;
        case 3: $barritem="a bench"; $barrpron="it"; break;
        case 4: $barritem="a cupboard"; $barrpron="it"; break;
        }
      break;
      case 34: //fort gate
        $chance=rollDice(10);
        switch($chance){
        case 1: $barritem="a broken road barrier"; $barrpron="it"; break;
        case 2: $barritem="a heavy cardboard box"; $barrpron="it"; break;
        case 3: $barritem="a large crate"; $barrpron="it"; break;
        case 4: $barritem="a wooden crate "; $barrpron="it"; break;
        case 5: $barritem="an empty crate"; $barrpron="it"; break;
        case 6: $barritem="an empty box"; $barrpron="it"; break;
        case 7: $barritem="a metal pole"; $barrpron="it"; break;
        case 8: $barritem="an empty crate"; $barrpron="it"; break;
        case 9: $barritem="some empty boxes"; $barrpron="them"; break;
        case 8: $barritem="some empty crates"; $barrpron="them"; break;
        case 10: $barritem="some wreckage from the road"; $barrpron="it"; break;
        }
      break;
      case 35: //fort armory
        $chance=rollDice(7);
        switch($chance){
        case 1: $barritem="a broken door"; $barrpron="it"; break;
        case 2: $barritem="a gun rack"; $barrpron="it"; break;
        case 3: $barritem="a locker"; $barrpron="it"; break;
        case 4: $barritem="a sandbag"; $barrpron="it"; break;
        case 5: $barritem="some empty ammo boxes"; $barrpron="them"; break;
        case 6: $barritem="some planks"; $barrpron="them"; break;
        case 7: $barritem="some sandbags"; $barrpron="them"; break;
        }
      break;
      }
        if(strlen($barrpron)==0) $chance=rollDice(50);
        else $chance=0;
        switch($chance){
        case 1: $barritem="some chairs"; $barrpron="them"; break;
        case 2: $barritem="some metal panels"; $barrpron="them"; break;
        case 3: $barritem="some sandbags"; $barrpron="them"; break;
        case 4: $barritem="some loose planks"; $barrpron="them"; break;
        case 5: $barritem="some seats"; $barrpron="them"; break;
        case 6: $barritem="some iron bars"; $barrpron="them"; break;
        case 7: $barritem="some girders"; $barrpron="them"; break;
        case 8: $barritem="some loose bricks"; $barrpron="them"; break;
        case 9: $barritem="some planks"; $barrpron="them"; break;
        //case 10: $barritem="an anime babe"; $barrpron="her"; break;
        case 10: $barritem="some plastic seating"; $barrpron="them"; break;
        case 11: $barritem="some empty boxes"; $barrpron="them"; break;
        case 12: $barritem="some exhibits"; $barrpron="them"; break;
        case 13: $barritem="some wooden panels"; $barrpron="them"; break;
        case 14: $barritem="some wreckage from the road"; $barrpron="it"; break;
        case 15: $barritem="a bench"; $barrpron="it"; break;
        case 16: $barritem="a block of concrete"; $barrpron="it"; break;
        case 17: $barritem="a bookshelf"; $barrpron="it"; break;
        case 18: $barritem="a broken road barrier"; $barrpron="it"; break;
        case 19: $barritem="a broken door"; $barrpron="it"; break;
        case 20: $barritem="a cabinet"; $barrpron="it"; break;
        case 21: $barritem="a chair"; $barrpron="it"; break;
        case 22: $barritem="a cubicle divider"; $barrpron="it"; break;
        case 23: $barritem="a cupboard"; $barrpron="it"; break;
        case 24: $barritem="a desk"; $barrpron="it"; break;
        case 25: $barritem="a dining table"; $barrpron="it"; break;
        case 26: $barritem="a display case"; $barrpron="it"; break;
        case 27: $barritem="a drinks machine"; $barrpron="it"; break;
        case 28: $barritem="a filing cabinet"; $barrpron="it"; break;
        case 29: $barritem="a floor lamp"; $barrpron="it"; break;
        case 30: $barritem="a smashed desk"; $barrpron="it"; break;
        case 31: $barritem="a freezer"; $barrpron="it"; break;
        case 32: $barritem="a fridge"; $barrpron="it"; break;
        case 33: $barritem="a gun rack"; $barrpron="it"; break;
        case 34: $barritem="a smashed television"; $barrpron="it"; break;
        case 35: $barritem="a metal pole"; $barrpron="it"; break;
        case 36: $barritem="a noticeboard"; $barrpron="it"; break;
        case 37: $barritem="a refrigerator"; $barrpron="it"; break;
        case 38: $barritem="some corrugated iron"; $barrpron="it"; break;
        case 39: $barritem="some furniture"; $barrpron="it"; break;
        case 40: $barritem="a table"; $barrpron="it"; break;
        case 41: $barritem="a trolley"; $barrpron="it"; break;
        case 42: $barritem="a vending machine"; $barrpron="it"; break;
        case 43: $barritem="a wheelchair"; $barrpron="it"; break;
        case 44: $barritem="a whiteboard"; $barrpron="it"; break;
        case 45: $barritem="a wooden crate "; $barrpron="it"; break;
        case 46: $barritem="an armchair"; $barrpron="it"; break;
        case 47: $barritem="an empty crate"; $barrpron="it"; break;
        case 48: $barritem="an empty bed"; $barrpron="it"; break;
        case 49: $barritem="an empty box"; $barrpron="it"; break;
        case 50: $barritem="an office chair"; $barrpron="it"; break;
        }

	  if($_SESSION['ruin']==1){
		$_SESSION['action']="The building has fallen into ruin - you must repair the damage before you can barricade it.";
	  }else if(rollPercent(50) && dark() && $_SESSION['class']!=0){
		$_SESSION['action']="You spend a while searching through the darkness for something to barricade the doors with, but can find nothing.";
	  }else if($zedsin>1 && zombiesInWay($zedsin) && $_SESSION['class']!=0){
        $_SESSION['action']="You drag ".$barritem." towards the doors, but the zombies lurch into your way.";
	  }else if(rollPercent(($_SESSION['cades']*-4)+100) || $_SESSION['class']==0){
            $cade=$_SESSION['cades']+1;
            if($cade>255) $cade=1;
            $sql2="UPDATE zombies.Map SET barricade=".$cade." WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
            $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
            $_SESSION['cades']=$cade;
	        if (dark()) $_SESSION['action']="You manage to find ".$barritem." in the darkness";
	        else if($zedsin>1) $_SESSION['action']="Dragging ".$barritem." past the zombies";
	        else $_SESSION['action']="Using ".$barritem;
		if ($_SESSION['cades']>1)
			$_SESSION['action'].=", you reinforce the barricade.";
		else
			$_SESSION['action'].=", you begin to build a barricade.";

        if($_SESSION['cades']==10)
          $_SESSION['action'].=" It's looking very strong, now - any further barricading will prevent survivors from climbing in.";
        if($_SESSION['cades']==1)
	  qcache($_SESSION['fid'],$barritem,10,-1,-1,$_SESSION['x'],$_SESSION['y']);
      }else{
        $_SESSION['action']="You try to add ".$barritem." to the barricade, but can't find a place for ".$barrpron.".";
      }
    }
}

//-----------------------------------------------
//Attacks on objects (cades, gen/trans, decor)
//-----------------------------------------------
if(strlen($_POST['target'])==1 && $_POST['target']!='z'){
        $done=false;
        switch(true){
          case ($_SESSION['cades']>200 && $_POST['target']=="b"):
            $_SESSION['action']="There are no barricades here.";
            ap(-1);
            break;
          case ($_POST['target']=="b"):
            $_SESSION['action']="You smash at the barricade.";
			switch(rollDice(8)){
	            case 1: $noise=" You hear something crumble."; break;
	            case 2: $noise=" A tiny thud follows."; break;
	            case 3: $noise=" Something shatters."; break;
	            case 4: $noise=" Something snaps."; break;
	            case 5: $noise=" Something cracks."; break;
	            case 6: $noise=" Something makes a very shaky, unbalanced noise."; break;
	            default: $noise=" It creaks.";
			}
            $win=" The last few sections of it fall away.";
            $collapse=" Part of it collapses.";
            if($_SESSION['alive']==1){
              switch(true){
                case($_SESSION['class']==0):
                  $_SESSION['action']="You erase some of the barricade.";
                  $success=100; //GM bonus
                  if($_POST['weapon']=="shotgun") shootShotgun();
                  if($_POST['weapon']=="revolver") shootRevolver();
                  if($_POST['weapon']=="flare") shootFlaregun();
                break;
                case($_POST['weapon']=="shotgun"||$_POST['weapon']=="revolver"||$_POST['weapon']=="flare"):
                  $_SESSION['action']="You fire your weapon into the barricade, to no effect.";
                  $done=true; //ineffective
                  if($_POST['weapon']=="shotgun") shootShotgun();
                  if($_POST['weapon']=="revolver") shootRevolver();
                  if($_POST['weapon']=="flare") shootFlaregun();
                break;
                case($_POST['weapon']=="punch"):
                  $_SESSION['action']="You pull at the barricade.";
                  $success=$success+5; //5% dexterity bonus
                break;
                case($_POST['weapon']=="fire axe"):
                  $_SESSION['action']="You smash at the barricade.";
                  $success=$success/2; //halved accuracy for anything but the crowbar
                break;
                case($_POST['weapon']=="gas can"):
                  $_SESSION['action']="You clank the gas can against the barricade.";
                  $done=true; //ineffective
                break;
                case($_POST['weapon']=="beer bottle"):
                  $_SESSION['action']="You smash the bottle against the barricade.";
                  dropItem(34);
                  $done=true; //ineffective
                break;
                case($_POST['weapon']=="wine bottle"):
                  $_SESSION['action']="You smash the bottle against the barricade.";
                  dropItem(35);
                  $done=true; //ineffective
                break;
                case($_POST['weapon']=="crowbar"):
                  $fail="You try to lever away a section of the barricade, but slip and fail."; //custom message
                  $succeed="You lever away a section of the barricade."; //custom message
                break;
                default:
                  $success=$success/2; //halved accuracy for anything but the crowbar
                break;
              }
              if(!$done){
                if(rollPercent($success)){
                  $sql2="UPDATE zombies.Map SET barricade=barricade-1 WHERE barricade>0 AND barricade<50 AND x=".$_SESSION['x']." AND y=".$_SESSION['y'];
                  $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
                  $_SESSION['cades']=$_SESSION['cades']-1;
                  $_SESSION['action'].=$collapse;
                ap(-1);
                  if(strlen($succeed)>0) $_SESSION['action']=$succeed;
                  if($_SESSION['cades']==0){
                  	$_SESSION['action'].=$win;
                  	qcache($_SESSION['fid'],-1,11,-1,-1,$_SESSION['x'],$_SESSION['y']);
                  }
                }else{
                ap(-1);
                  if(strlen($fail)>0) $_SESSION['action']=$fail;
                  if(rollPercent(66))
                    $_SESSION['action'].=$noise;
                } //if success
              }
            }else{  //alive==0
              if($_POST['weapon']=="bite"){
                $_SESSION['action']="You bite the barricade, to no effect.";
                  $done=true; //ineffective
              }else if($_POST['weapon']=="headbutt"){
                $_SESSION['action']="You smash your mask against the barricades. It shatters, and falls from your face.";
                //remove mask
              }else if(($_SESSION['class']==0 || rollPercent($success)) && $_SESSION['cades']>0){
                $sql2="UPDATE zombies.Map SET barricade=barricade-1 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
                $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
                $_SESSION['cades']=$_SESSION['cades']-1;
                $_SESSION['action'].=$collapse;
                apxp(-1,1);
                  if($_SESSION['cades']==0){
                  	$_SESSION['action'].=$win;
                  	qcache($_SESSION['fid'],-1,11,-1,-1,$_SESSION['x'],$_SESSION['y']);
                  }
              }else{
                ap(-1);
                if(rollPercent(66))
                $_SESSION['action'].=$noise;
              } //if success
            } //if alive
          break;
          case ($_POST['target']=="g"):
            ap(-1);
            //get level = $_SESSION['genhp']
            if($_SESSION['genhp']<1){
		$_SESSION['action']='There is no generator here.';
            }else if(rollPercent($success)){
		$_SESSION['action']='You smash at the generator, damaging it.';
		if($_POST['weapon']=="beer bottle"&&$_SESSION['gengas']>0){ $bottle="beer"; dropItem(34); }
		if($_POST['weapon']=="wine bottle"&&$_SESSION['gengas']>0){ $bottle="wine"; dropItem(35); }
		if(strlen($bottle)>0) $_SESSION['action']='You pour a bottle of '.$bottle.' into the generator, damaging it. It falters for a moment.';
		$_SESSION['genhp']=$_SESSION['genhp']-1;
		if($_SESSION['genhp']==0){
			$_SESSION['gengas']=0;
                        $bldggeny[$_SESSION['x']][$_SESSION['y']]=0;
			qcache($_SESSION['fid'],-1,4,-1,-1,$_SESSION['x'],$_SESSION['y']); //gendie
			$_SESSION['action']='You smash at the generator. It breaks beyond repair.';
			if($_SESSION['alive'])ap(-1);
			else apxp(-1,5);
		}
                $sql2="UPDATE zombies.Map SET genlevel=genlevel-1 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
                $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
            }else{
		$_SESSION['action']='You smash at the generator.';
		if($_SESSION['gengas']>0 && (rollDice(2)==1)) $_SESSION['action'].=' It falters for a moment.';
		if($_POST['weapon']=="beer bottle"&&$_SESSION['gengas']>0){ $bottle="beer"; dropItem(34); }
		if($_POST['weapon']=="wine bottle"&&$_SESSION['gengas']>0){ $bottle="wine"; dropItem(35); }
		if(strlen($bottle)>0) $_SESSION['action']='You pour a bottle of '.$bottle.' into the generator. The generator whines and slows down slightly.';
            }
          break;
          case ($_POST['target']=="r"):
            ap(-1);
            //get level = $_SESSION['radio']
            if($_SESSION['radio']<1){
		$_SESSION['action']='There is no transceiver here.';
            }else if(rollPercent($success)){
		$_SESSION['action']='You smash at the transceiver, damaging it.';
		$_SESSION['radio']=$_SESSION['radio']-1;
		if($_SESSION['radio']==0){
			$_SESSION['station']=0;
			qcache($_SESSION['fid'],"the transceiver",16,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
			$_SESSION['action']='You smash at the transceiver. It breaks beyond repair.';
			if($_SESSION['alive'])ap(-1);
			else apxp(-1,5);
		}
                $sql2="UPDATE zombies.Map SET radiolevel=radiolevel-1 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
                $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
            }else{
		$_SESSION['action']='You smash at the transceiver.';
		ap(-1);
            }
          break;
          case ($_POST['target']=="h"):
            ap(-1);
            $_SESSION['action'].="the Christmas tree";
            //get level
            //if(rollPercent($success)){
//"You smash at the tree, snapping a branch off."
		//	qcache($_SESSION['fid'],"the Christmas tree",16,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
            //}else{
            $_SESSION['action'].=" and miss.";
            //}
          break;
          case ($_POST['target']=="i"):
            ap(-1);
            $_SESSION['action'].="the Christmas lights";
            //get level
            //if(rollPercent($success)){
		//	qcache($_SESSION['fid'],"the Christmas lights",16,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
            //}else{
            $_SESSION['action'].=" and miss.";
            //}
          break;
          case ($_POST['target']=="s"): //for what!
            ap(-1);
            $_SESSION['action'].="yourself";
            //get uid, hp
            //if(rollPercent($success)){
            //}else{
            $_SESSION['action'].=" and miss.";
            //}
          break;
          case ($_POST['target']==" "): //what?!
            ap(-1);
            $_SESSION['action'].="someone else";
            //get uid, hp
            //if(rollPercent($success)){
            //}else{
            $_SESSION['action'].=" and miss.";
            //}
          break;
        }
}
?>