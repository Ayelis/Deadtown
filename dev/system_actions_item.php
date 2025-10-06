<?php
//-----------------------------------------------
//Drop Stuff
//-----------------------------------------------
$var=0;
if(isset($_POST['drop'])){
  switch(substr($_POST['drop'],0,2)){
    case 39: $drop=39; break;
    case 40: $drop=40; break;
    case 41: $drop=41; break;
    case 42: $drop=42; break;
    case 43: $drop=43; break;
    case 44: $drop=44; break;
    case 45: $drop=45; break;
  }
  if(is_numeric($drop)) $var=substr($_POST['drop'],3,1);
}
if(isset($_POST['drop']) && (is_numeric($_POST['drop'])||is_numeric($drop)) && $_POST['drop']>0 && isset($_POST['num'])){
  $newammo=0;
  if($_POST['drop']==11){
    if($_SESSION['HandgunAmmo']>($_SESSION['Handguns']-1)*6) $newammo=($_SESSION['Handguns']-1)*6;
    else $newammo=$_SESSION['HandgunAmmo'];
  }
  if($_POST['drop']==12){
    if($_SESSION['ShotgunAmmo']>($_SESSION['Shotguns']-1)*2) $newammo=($_SESSION['Shotguns']-1)*2;
    else $newammo=$_SESSION['ShotgunAmmo'];
  }
  if(!is_numeric($drop))
    $drop=$_POST['drop'];
  if($_POST['num']>1)
    $_SESSION['action']="You drop all your ".nameItem($drop,$var,1).".";
  else
    $_SESSION['action']="You drop your ".nameItem($drop,$var).".";
  dropItem($drop,$_POST['num'],$newammo,$var);
}
//-----------------------------------------------
//Drop Radios
//-----------------------------------------------
if(isset($_POST['drop']) && substr($_POST['drop'],0,2)=='4-' && isset($_POST['num'])){

  $channel=substr($_POST['drop'],2,6);
  dropItem(4,$_POST['num'],0,$channel);
if($_POST['num']>1)
  $_SESSION['action']="You drop all your radios tuned to ".$channel." MHz.";
else
  $_SESSION['action']="You drop your radio.";

}

//-----------------------------------------------
//Other Stuff
//-----------------------------------------------

//------------Useless----------------------------
//Everything Else (Melee weapons)
if($_SESSION['ap']>0){
if(substr($_SERVER['QUERY_STRING'],0,1)!=''){
    if(substr($_SERVER['QUERY_STRING'],0,3)=='use'){
      $_SESSION['action']="You can't see any use for that here.";
    }

//------------Incomplete-------------------------
//Holidays
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-G'){
      switch(substr($_SERVER['QUERY_STRING'],5,1)){
        case 1:
          if (hasItem(52)) $item=52;
        case 5:
          switch(TRUE){
            case ($_SESSION['inside']==0):
              $_SESSION['action']="You should set it up indoors.";break;
            case (isDecor('hb','hc')):
              $_SESSION['action']="There is already a tree here.";break;
            case ($item==52):
                  $_SESSION['action']="You assemble the plastic tree.";
              if(!addDecor('hc')){
                  $_SESSION['action']="There's enough decoration here already, the plastic tree would be lost among the other objects.";
              }else{
                  dropItem(52);
              }
              break;
            default:
              if(addDecor('hb')){
                 $_SESSION['action']="You set the tree up in a prominent position, propping it up with barricade debris.";
                 dropItem(51);
              }else
                 $_SESSION['action']="There's enough decoration here already, the fir tree would be lost among the other objects.";
          }
        break;
        case 7:
          switch(TRUE){
            case ($_SESSION['inside']==0):
              $_SESSION['action']="There's nothing to decorate, out here."; break;
            default:
              if(!addDecor($item))
              $_SESSION['action']="There's enough decoration here already, the tinsel would be lost among the other objects.";
              else{
              $_SESSION['action']="You drape the tinsel around the room.";
              dropItem(54);
              }
          }
        break;
        case 2: $item='hd'; $itemnum=47;
        case 3: if($item!='hd') $item='he'; $itemnum=48;
        case 4: if($item!='hd' && $item!='he') $item='hf'; $itemnum=49;
          switch(TRUE){
            case (isDecor('hb','hc')):
              $_SESSION['action']="You drape the lights over the tree and plug them in."; break;
            default:
              $_SESSION['action']="You drape the lights around the room and plug them in."; break;
          }
          if($_SESSION['inside']==0){
              $_SESSION['action']="There's nothing to plug them into, out here.";
          }else if(isDecor($item)){
              $_SESSION['action']="There are already enough lights of that color, here.";
          }else if(!addDecor($item)){
              $_SESSION['action']="There's enough decoration here already, the Christmas lights would be lost among the other objects.";
          }else{
              dropItem($itemnum);
          }

//  giveItem(53); //Pumpkins I81 / G8 / ha
        case 6:  $item=50; break;
//Survivors could give the candy to another survivor or zombie, or, if none were present, eat some themselves (does not remove candy from one's inventory). Despite taking no inventory space, only one lot of candy can be had at one time.
      } //switch
    }

//Cellphones
    if((substr($_SERVER['QUERY_STRING'],0,5)=='use-j' || substr($_SERVER['QUERY_STRING'],0,3)=='sms') && hasItem(5)){
      if($_SESSION['activetower']==1){
        $_SESSION['action']='</b><div class="sms">';
        $sql="SELECT Username,fid,Details FROM Queue,Users WHERE Type=43 AND FromID=fid AND ToID=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        if(mysql_num_rows($result)==0) $_SESSION['action']='<p>You have no messages.</p>';
        while($row=mysql_fetch_array($result)){
          $_SESSION['action']='<p>'.$row['Username'].': '.$row['Details'].'</p>';
        }
        $sql="DELETE FROM Queue WHERE Type=43 AND ToID=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['action']='<hr>';
        $sql="SELECT U.Username,U.fid FROM Contacts C,Users U, Contacts R, Inventory I WHERE I.PlayerID=U.fid AND ObjectID=5 AND R.ToID=".$_SESSION['fid']." AND R.Adder=C.ToID AND C.ToID=U.fid AND C.Adder=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        if(mysql_num_rows($result)>0){
          $_SESSION['action'].="<p>You have no mutual contacts with mobile phones. To send text messages to other citizens' phones,";
          $_SESSION['action'].=' you first need to add them to your <a href="fbmlcontacts.php">contacts list</a>,';
          $_SESSION['action'].="and make sure you're on theirs.</p></div><b>";
        }else{
        $_SESSION['action'].='<form style="" action="index.php" method="post">Send a message to <select name="sms" class="smsi">';
        while($row=mysql_fetch_array($result)){
          $_SESSION['action'].='<option value="'.$row['fid'].'"';
          if($_GET['sms']==$row['fid']) $_SESSION['action'].=' SELECTED';
          $_SESSION['action'].='> '.$row['Username'].'</option>';
        }
        $_SESSION['action'].='</select><br>Message: <input name="smstext" maxlength="255" size="40" class="smsi" type="text"> <input value="Send" class="smss" type="submit"></form>';
        }
      }else{
        $_SESSION['action']="You can't get a signal in this suburb.";
      }
    }
//You send a text message.

//Museum
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-I' && hasItem(40)){
      $_SESSION['action']="That doesn't seem to work.";
    }

//Coins
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-K' && hasItem(200)){
      if($_SESSION['bldg']==30)
      $_SESSION['action']="To use the coins, choose something from the vending machine.";
      else
      $_SESSION['action']="They must be redeemable for something, somewhere.";
    }

    if(substr($_SERVER['QUERY_STRING'],0,4)=='vend' && hasItem(200) && $_SESSION['bldg']==30 && is_numeric($_POST['vend'])){
      $coins=$_SESSION['Coins'];
      $venda="You put money in the machine and get ";
      $vendb=" in return.";
      switch(true){
  case($_POST['vend']==9 && $coins>=100): $coins=$coins-100;
 $_SESSION['action']=$venda."a Revival Needle".$vendb; dropItem(200,100); giveItem(9); break;
  case($_POST['vend']==5 && $coins>=75): $coins=$coins-75;
 $_SESSION['action']=$venda."a Cell Phone".$vendb; dropItem(200,75); giveItem(5); break;
  case($_POST['vend']==103 && $coins>=50): $coins=$coins-50;
 $_SESSION['action']=$venda."an Energy Drink".$vendb; dropItem(200,50); giveItem(103); break;
  case($_POST['vend']==15 && $coins>=45): $coins=$coins-45;
 $_SESSION['action']=$venda."a Can of Fuel".$vendb; dropItem(200,45); giveItem(15); break;
  case($_POST['vend']==10 && $coins>=40): $coins=$coins-40;
 $_SESSION['action']=$venda."a Flare Gun".$vendb; dropItem(200,40); giveItem(10); break;
  case($_POST['vend']==3 && $coins>=35): $coins=$coins-35;
 $_SESSION['action']=$venda."a GPS Unit".$vendb; dropItem(200,35); giveItem(3); break;
  case($_POST['vend']==13 && $coins>=30): $coins=$coins-30;
 $_SESSION['action']=$venda."a Revolver Clip".$vendb; dropItem(200,30); giveItem(13); break;
  case($_POST['vend']==6 && $coins>=25): $coins=$coins-25;
 $_SESSION['action']=$venda."a DNA Extractor".$vendb; dropItem(200,25); giveItem(6); break;
  case($_POST['vend']==36 && $coins>=20): $coins=$coins-20;
 $_SESSION['action']=$venda."Spraypaint".$vendb; dropItem(200,20); giveItem(36); break;
  case($_POST['vend']==1 && $coins>=15): $coins=$coins-15;
 $_SESSION['action']=$venda."a First Aid Kit".$vendb; dropItem(200,15); giveItem(1); break;
  case($_POST['vend']==14 && $coins>=10): $coins=$coins-10;
 $_SESSION['action']=$venda."a Shotgun Shell".$vendb; dropItem(200,10); giveItem(14); break;
  case($_POST['vend']==34 && $coins>=5): $coins=$coins-5;
 $_SESSION['action']=$venda."a Portland Beer".$vendb; dropItem(200,5); giveItem(34); break;
  case($_POST['vend']==50 && $coins>=1): $coins=$coins-1;
 $_SESSION['action']=$venda."Stale Candy".$vendb; dropItem(200,1); giveItem(50); break;
  default: $_SESSION['action']="You don't have enough for that item. You only have ".$coins." coins.";
 $_SESSION['Coins']=$coins;
      }
    }

//Camera
    if(substr($_SERVER['QUERY_STRING'],0,6)=='use-J2' && hasItem(17)){
      $_SESSION['action']="The batteries are dead.";
      if($_SESSION['gengas']>0)
        $_SESSION['action'].=" Although there's a generator here, you don't have a charger cable.";
    }

//Radio
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-B' && hasItem(4)){
      $_SESSION['action']="This is a portable radio that can be tuned to receive (but not send) local broadcasts between 25.90 and 29.00 MHz. The batteries are dead.";
    }
//This is a portable radio that can be tuned to receive (but not send) local broadcasts between 25.90 and 29.00 MHz.
//<div class="sms"><form action="map.cgi" method="post">Retune the radio to <input name="newfreq" value="26.14" class="smsi" size="5" type="text"> MHz <input class="m" value="Tune" type="submit"><input name="oldfreq" value="2614" type="hidden"></form></div>

//newspaper
//read news story, -1ap
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-n' && hasItem(33)){
      $_SESSION['action']="It's a quarantine information pamphlet. Citizens are advised to set up portable electricity generators to make life comfortable and buildings easier to search, although they should be aware that the lights and noise may attract unwanted attention.<br><br>You throw it away.";
        dropItem(33);
      apxp(-1,1);
    }

//------------Instructionals---------------------
//GPS
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-a' && hasItem(3)){
      $_SESSION['action']="The GPS unit is always on, and has no special functions.";
    }

//Kevlar
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-f' && hasItem(16)){
      $_SESSION['action']="You are automatically wearing the Kevlar vest.";
    }

//Toolbox
    if(substr($_SERVER['QUERY_STRING'],0,6)=='use-J1' && hasItem(38)){
        $_SESSION['action']="To repair something, enter a building where something is damaged.";
    }

//Spray
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-x' && hasItem(36)){
      $_SESSION['action']="To use the spray can here, enter text into the 'Graffiti' action.";
    }

//Projectile Weapons
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-b' && hasItem(11)){
      $_SESSION['action']="To fire a weapon at somebody or something, use the 'attack' action.";
    }

//Projectile Weapons
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-s' && hasItem(12)){
      $_SESSION['action']="To fire a weapon at somebody or something, use the 'attack' action.";
    }

//------------Complete-Reads---------------------
//poetry book
//display poetry, -1ap
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-y' && hasItem(32)){
      if(rollPercent(2))
        $_SESSION['action']="Build the barricades.<br>Assemble all our weapons.<br>Prepare for the night.";
      else if(rollPercent(2))
        $_SESSION['action']="Go ahead and run.<br>They're coming for you Barbara.<br>There is no escape.";
      else if(rollPercent(2))
        $_SESSION['action']="Poetic zombies.<br>Tortured just as much undead,<br>As when they still lived.";
      else if(rollPercent(3))
        $_SESSION['action']="Sometimes I wonder<br>Will they return to normal<br>If I bite them back?";
      else if(rollPercent(3))
        $_SESSION['action']="We huddle for warmth<br>And pray the snow stops monsters<br>Creeping in the night.";
      else if(rollPercent(4))
        $_SESSION['action']="Oof! High heel broken.<br>As they come, my final thought:<br>Poor choice of footwear.";
      else if(rollPercent(7))
        $_SESSION['action']="Xbox champion<br>Killed many zombies in games<br>Died to first he met.";
      else if(rollPercent(12))
        $_SESSION['action']="Dancer seeking work.<br>Flawless choreography.<br>Missing lower jaw.";
      else if(rollPercent(25))
        $_SESSION['action']="Zombies on the lawn?<br>Then try this brand new product,'<br>bellows Billy Mays.";
      else if(rollPercent(50))
        $_SESSION['action']="Darkness and Coldness<br>Aspects of humanity<br>Or a sleepless night?";
      else
        $_SESSION['action']="Michael Jackson's dead.<br>Any word on Thriller 2?<br>What? Is it too soon?";
      $_SESSION['action']='"'.$_SESSION['action'].'"';
      ap(-1);
    }

//book
//10% chance of gaining 1 XP (2 XP for Scientists). -1ap
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-l' && hasItem(31)){
      if(rollPercent(15)){
       switch($_SESSION['class']){
         case 3:
         case 4:
         case 9:
           $xp=3;
         break;
         default:
           $xp=2;
       }
       $_SESSION['action']="You study and gain experience.";
      }else{
       $xp=1;
       $_SESSION['action']="You study but learn nothing new.";
      }
      if(rollPercent(10)){
       $_SESSION['action'].=" You have now finished this book.";
       dropItem(31);
      }else{
       $_SESSION['action'].=" You are partway through the book.";
      }
      apxp(-1,$xp);
    }

//------------Complete-Decor---------------------
//gas can
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-i' && hasItem(15)){
      if(lowFuel() && $_SESSION['inside']==1 && nearGenerator()){
        $sql="UPDATE Map SET GassedAt=NOW(), Genned=1 WHERE X=".$_SESSION['x']." AND Y=".$_SESSION['y'];
        $result=mysql_query($sql) or die(mysql_error());
        dropItem(15);
        $_SESSION['action']="You refuel the generator.";
        if($_SESSION['gengas']==0)
			qcache($_SESSION['fid'],-1,5,-1,-1,$_SESSION['x'],$_SESSION['y'],-1,1);
		else
			qcache($_SESSION['fid'],-1,5,-1,-1,$_SESSION['x'],$_SESSION['y']);
        $_SESSION['gengas']=5;
        $bldggeny[$_SESSION['x']][$_SESSION['y']]=5;
        $_SESSION['genned']=1;
      }else if(nearGenerator() && $_SESSION['inside']==1)
        $_SESSION['action']="The generator's fuel tank is full.";
      else
        $_SESSION['action']="There's nothing here that needs refuelling.";
    }

//generator
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-A' && hasItem(7)){
      if($_SESSION['inside']==0){
        $_SESSION['action']="You can only set a generator up inside a building.";
      }else if($_SESSION['genhp']>0){
        $_SESSION['action']="There is already a generator here.";
      }else{ //set up a generator
        $sql="UPDATE Map SET GenLevel=5 WHERE X=".$_SESSION['x']." AND Y=".$_SESSION['y'];
        $result=mysql_query($sql) or die(mysql_error());
        dropItem(7);
        if($_SESSION['radio']>0)
          $_SESSION['action']="You hook the generator up to the transceiver.";
        else
          $_SESSION['action']="You hook the generator up.";
          $_SESSION['genhp']=5;
		qcache($_SESSION['fid'],"a generator",18,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
        ap(-1);
      }
    }

//Transceiver
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-C' && hasItem(8)){
        if($_SESSION['inside']==1 && $_SESSION['radio']==0){
          if($_SESSION['genned']==1)
            $_SESSION['action']="You hook the transceiver up to the generator.";
          else
            $_SESSION['action']="You hook the transceiver up.";
          $_SESSION['radio']=5;
          $_SESSION['station']=26.00;
		dropItem(8);
		qcache($_SESSION['fid'],"a transceiver",18,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
		$sql="UPDATE Map SET RadioLevel=5, RadioStation=26.00 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
		$result=mysql_query($sql) or die(mysql_error());
        }else if($_SESSION['inside']==1){
          $_SESSION['action']="There is already a transceiver here.";
        }else{
          $_SESSION['action']="You can only set a transceiver up inside a building.";
        }
    }

//pipe (shut doors AND barricade!)
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-p' && hasItem(24)){
      if($_SESSION['inside']==1)
        $_SESSION['action']="To use this pipe to barricade the building, click 'Block the doors with a pipe'.";
      else
        $_SESSION['action']="You must be indoors to barricade a building. Then click 'Block the doors with a pipe'.";
    }
    if(substr($_SERVER['QUERY_STRING'],0,4)=='pipe' && hasItem(24) && $_SESSION['inside']){
        if($_SESSION['cades']==0 || $_SESSION['cades']==255 ){
            $_SESSION['action']="You block the doors.";
	    qcache($_SESSION['fid'],"a pipe",10,-1,-1,$_SESSION['x'],$_SESSION['y']);
            $sql2="UPDATE zombies.Map SET barricade=1 WHERE x=".$_SESSION['x']." AND y=".$_SESSION['y'];
            $result2=mysql_query($sql2) or die("pipe:".mysql_error()); //put them in the database
            $_SESSION['cades']=1;
            dropItem(24);
        }else{
            $_SESSION['action']="The doors have already been blocked.";
        }
    }

//------------Complete-Ammos---------------------
//Flares
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-c' && hasItem(10)){
      if($_SESSION['inside']==1){
        $_SESSION['action']="You must be outside to fire a signal flare.";
      }else{
        $_SESSION['action']="You fire a signal flare.";
        dropItem(10);
		qcache($_SESSION['fid'],-1,3,-1,-1,$_SESSION['x'],$_SESSION['y']);      }
    }

//Ammo
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-k' && hasItem(13)){
      if(hasItem(11) && $_SESSION['HandgunAmmo']<($_SESSION['Handguns']*6)){
          $revolverneeds=($_SESSION['Handguns']*6)-$_SESSION['HandgunAmmo'];
          if($revolverneeds>6) $revolverneeds=6;
        $_SESSION['action']="You reload your revolver.";
        dropItem(13);
        if(!checkforItem(13)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=clip'>Ask Facebook for more ammo</a>";
        $sql="UPDATE Inventory SET Ammo=Ammo+".$revolverneeds." WHERE ObjectID=11 AND PlayerID=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        ap(-1);
      }else
        $_SESSION['action']="You don't have any revolvers that need reloading.";
    }

//Ammo
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-r' && hasItem(14)){
      if(hasItem(12) && $_SESSION['ShotgunAmmo']<($_SESSION['Shotguns']*2)){
        $_SESSION['action']="You reload your shotgun.";
        dropItem(14);
        if(!checkforItem(14)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=shells'>Ask Facebook for more ammo</a>";

        $sql="UPDATE Inventory SET Ammo=Ammo+1 WHERE ObjectID=12 AND PlayerID=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        ap(-1);
      }else
        $_SESSION['action']="You don't have any shotguns that need reloading.";
    }

//------------Complete-Heals---------------------
//beer
//+1hp, -1ap
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-t' && hasItem(34)){
      dropItem(34);
      $hp=1;
      $bldg=$_SESSION['bldg'];
      if($_SESSION['inside'] && $_SESSION['gengas']>0 && ($bldg==14 || $bldg==20)){
        $beertype=" cold";
        if($_SESSION['hp']<49 || ($_SESSION['body'] == 1 && $_SESSION['hp']<59)) $hp=2;
      }
      if($_SESSION['hp']<50 || ($_SESSION['body'] == 1 && $_SESSION['hp']<60)){
        $sql="UPDATE Users SET Hp=Hp+".$hp." WHERE fid=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['hp']=$_SESSION['hp']+$hp;
        $hpmsg=" You gain ".$hp." HP.";
      }
      $_SESSION['action']="You drink the".$beertype." beer.".$hpmsg;
      ap(-1);
    }

//wine
//+1hp, -1ap
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-u' && hasItem(35)){
      dropItem(35);
      $hp=1;
      $bldg=$_SESSION['bldg'];
      if($_SESSION['inside'] && $_SESSION['gengas']>0 && ($bldg==14 || $bldg==20)){
        $winetype=" chilled";
        $hp=2;
      }
      if($_SESSION['hp']<50 || ($_SESSION['body'] == 1 && $_SESSION['hp']<60)){
        $sql="UPDATE Users SET Hp=Hp+".$hp." WHERE fid=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['hp']=$_SESSION['hp']+$hp;
        $hpmsg=" You gain ".$hp." HP.";
      }
      $_SESSION['action']="You drink the".$winetype." wine.".$hpmsg;
      ap(-1);
    }

//FAKs
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-h' && hasItem(1)){
      if(!is_numeric($_POST['target']) && $_POST['target']!='self' && $_POST['target']!='z'){
        $_SESSION['action']="That doesn't seem to work.";
      }else if(isset($_SESSION['targetfid']) && is_numeric($_SESSION['targetfid']) && (($_SESSION['targetbody']==1 && $_SESSION['targethp']<60)||$_SESSION['targethp']<50)){ //target==(hurt human/zombie)
        $healing=5;
        if($_SESSION['firstaid']) $healing=10;
        if($_SESSION['surgery'] && $_SESSION['inside']==1 && $_SESSION['btype']==31 && $_SESSION['gengas']>0) $healing=15;
        dropItem(1);
        $newhealth=$_SESSION['targethp']+$healing;
        if($_SESSION['targetbody']==1 && $newhealth>60) $newhealth=60;
        else if($newhealth>50) $newhealth=50;
        if($_SESSION['targetgender']=="male"){ $gender="him"; $prons="his"; }
        else if($_SESSION['targetgender']=="female"){ $gender="her"; $prons="her"; }
        else if($_SESSION['targetalive']==0){ $gender="it"; $prons="its"; }
        else{ $gender="them"; $prons="their"; }
        $sql="UPDATE Users SET Hp=".$newhealth.", Infected=0 WHERE fid=".$_SESSION['targetfid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['action']="You restore ".($newhealth-$_SESSION['targethp'])." hit points to ".$_SESSION['targetname'].", taking ".$gender." to ".$newhealth.".";
        if($_SESSION['targetinfected']==1){
          $_SESSION['action'].=" You cure ".$prons." infection.";
          if($_SESSION['gender']=="male") $pron=" He cures your infection.";
          else if($_SESSION['gender']=="female") $pron=" She cures your infection.";
          else $pron=" They cure your infection.";
        }else{
          $pron=-1;
        }
        if(!checkforItem(1)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=fak'>Ask Facebook for another First Aid Kit</a>";
        qcache($_SESSION['fid'],$pron,44,-1,$_SESSION['targetfid'],-1,-1,-1,$healing);
        apxp(-1,5);
      }else if(isset($_SESSION['targetfid']) && is_numeric($_SESSION['targetfid'])){ //target==(healed human/zombie)
        if($_SESSION['targetname']=="the zombie") $_SESSION['targetname']="The zombie";
        $_SESSION['action']=$_SESSION['targetname']." is already at full health.";
      }else if($_SESSION['hp']<50 || ($_SESSION['body'] == 1 && $_SESSION['hp']<60)){ //heal self
        $healing=5;
        if($_SESSION['firstaid']) $healing=10;
        if($_SESSION['surgery'] && $_SESSION['inside']==1 && $_SESSION['btype']==31 && $_SESSION['gengas']>0) $healing=15;
        $newhealth=$_SESSION['hp']+$healing;
        if($_SESSION['body']==1 && $newhealth>60) $newhealth=60;
        else if($newhealth>50) $newhealth=50;
        $sql="UPDATE Users SET Hp=".$newhealth.", Ap=Ap-1, Infected=0 WHERE fid=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        dropItem(1);
        $_SESSION['action']="You restore ".($newhealth-$_SESSION['hp'])." hit points.";
        if($_SESSION['infected']==1) $_SESSION['action'].=" You cure your infection.";
        $_SESSION['infected']=0;
        $_SESSION['hp']=$newhealth;
        if(!checkforItem(1)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=fak'>Ask Facebook for another First Aid Kit</a>";
      }else{
        $_SESSION['action']="You are already at full health.";
        if($_SESSION['infected']==1){
          $sql="UPDATE Users SET Infected=0,Ap=Ap-1 WHERE fid=".$_SESSION['fid'];
          $result=mysql_query($sql) or die(mysql_error());
          dropItem(1);
          $_SESSION['action'].=" You cure your infection.";
          $_SESSION['infected']=0;
        }
      }
    }

//Brains - Zombie FAK
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-Z' && hasItem(101)){
     if($_SESSION['alive']==1){
      $_SESSION['action']="You can't stand the idea. You drop the brains instead.";
        dropItem(101,51); //Drop all the brains
     }else if($_SESSION['hp']<50 || (($_SESSION['body'] == 1 || $_SESSION['fleshrot'] == 1) && $_SESSION['hp']<60)){
       if(hasAbility(27,$_SESSION['fid']) && ($_SESSION['hp']<49 || (($_SESSION['body'] == 1 || $_SESSION['fleshrot'] == 1) && $_SESSION['hp']<59))){
        $_SESSION['action']="You digest the tasty brain. You gain 2 HP.";
        $sql="UPDATE Users SET Hp=Hp+2 WHERE fid=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['hp']=$_SESSION['hp']+2;
        dropItem(101);
       }else{
        $_SESSION['action']="You chew on the tasty brain. You gain 1 HP.";
        $sql="UPDATE Users SET Hp=Hp+1 WHERE fid=".$_SESSION['fid'];
        $result=mysql_query($sql) or die(mysql_error());
        $_SESSION['hp']=$_SESSION['hp']+1;
        dropItem(101);
       }
     }else{
        $_SESSION['action']="You are not hungry right now.";
     }
    }

//z - Syringe
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-z' && hasItem(9)){
      if($_POST['target']=="z"||is_numeric($_POST['target'])){
      if($_POST['target']=="z")
        $clause="Alive=0 AND HP>0 AND Inside=".$_SESSION['inside']." AND X=".$_SESSION['x']." AND Y=".$_SESSION['y']." ORDER BY last_access DESC LIMIT 1";
      else
        $clause="fid=".$_POST['target'];

      $sql="SELECT Uid, Name, HP, Gender, Alive FROM Users WHERE ".$clause;
      $result=mysql_query($sql) or die(mysql_error());
      if(mysql_num_rows($result)<1)
        $_SESSION['action']="That target is no longer here.";
        else{
          while($row=mysql_fetch_array($result)){
            //get uid, hp, gender
            $name=$row['Name'];
            $fid=$row['Fid'];
            $hp=$row['HP'];
            $gender=$row['Gender'];
            $alive=$row['Alive'];
          }

                  if($alive==1){
                        $_SESSION['action']="Revivification only works on the walking dead.";
			action();
		  }else if(hasability(42,$uid) && $_SESSION['bldg']==30 && $_SESSION['gengas']>0){ //powered
			$_SESSION['action']="Green LEDs flash along the side of the syringe as it connects to the wireless ZomboNet - you push the needle into the back of the zombie's neck and pump the glittering serum into its corrupted brain and spinal cord. There is a thin pneumatic hiss, and the zombie staggers forward, limbs shuddering, before slumping onto the tiled floor as if dead. ".showName($name)."'s skin shivers for a moment, and the contents of the syringe begin their slow, molecular work.";
                        //update person
                        $sql="UPDATE Users SET scanned=10, alive=1, HP=0 WHERE fid=".$fid;
                        $result=mysql_query($sql) or die(mysql_error());
                        dropItem(9);
                        if(!checkforItem(9)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=needle'>Ask Facebook for another revivification syringe</a>";
			apxp(-10,+10);
		  }else if(hasability(42,$uid) && $_SESSION['bldg']==30){ //unpowered
			$_SESSION['action']="Working without ZomboNet access, you press the syringe into the back of the zombie's neck and pump the glittering serum into its brain and spinal cord.The zombie's head lolls forward momentarily, and the LEDs along the sides of the disposable syringe flash red. The brain must be damaged.";
			qcache($_SESSION['fid'],-1,27,-1,$fid);
                        dropItem(9);
                        if(!checkforItem(9)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=needle'>Ask Facebook for another revivification syringe</a>";
		  	ap(-1);
		  }else if(hasability(42,$uid)){ //rotter
			$_SESSION['action']="Following standard procedures, you press the syringe into the back of the zombie's neck and pump the glittering serum into its brain and spinal cord.<br>".showName($name)."'s head lolls forward momentarily, and the LEDs along the sides of the disposable syringe flash red. Nothing happens. The brain must be damaged.";
			qcache($_SESSION['fid'],-1,27,-1,$fid);
                        dropItem(9);
                        if(!checkforItem(9)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=needle'>Ask Facebook for another revivification syringe</a>";
		  	ap(-1);
		  }else if(dark() && rollDice(2)==1){ //lost zombie
		  	$_SESSION['action']="While priming the needle, you happen to lose track of the zombie in the dark.";
		  	ap(-1);
          }else{ //revived regular zombie
            $_SESSION['action']="Following standard procedures, you press the syringe into the back of the zombie's neck and pump the glittering serum into its brain and spinal cord.<br>There is a thin pneumatic hiss, and the zombie staggers forward, limbs shuddering, before slumping to the floor as if dead. ".showName($name)."'s skin shivers for a moment, and the contents of the syringe begin their slow, molecular work.";
			qcache($_SESSION['fid'],-1,26,-1,$fid,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
			//update person
			$sql="UPDATE Users SET scanned=10, alive=1, HP=0 WHERE fid=".$fid;
			$result=mysql_query($sql) or die(mysql_error());
			dropItem(9);
			if(!checkforItem(9)) $_SESSION['action'].="<br><br><a class=y href='index.php?beg=needle'>Ask Facebook for another revivification syringe</a>";
			apxp(-10,+10);
          }
        }
      }else
        $_SESSION['action']="Revivification only works on the walking dead.";
    }

//Z-Scanner
    if(substr($_SERVER['QUERY_STRING'],0,5)=='use-w' && hasItem(6)){
      if($_POST['target']=='z' && is_numeric($_SESSION['targetfid']) && hasAbility(10,$_SESSION['fid'])){ //target=zombeh
        $_SESSION['action']="Name: <a href='fbmlprofile.php?id=".$_SESSION['targetfid']."'>".$_SESSION['targetscanname']."</a><br>";
        $_SESSION['action'].="Pre-death Class: ";
       switch($_SESSION['targetclass']){
         case 0:
        $_SESSION['action'].="Moderator";
         break;
         case 1:
         case 2:
         case 8:
        $_SESSION['action'].="Military";
         break;
         case 3:
         case 4:
         case 9:
        $_SESSION['action'].="Science";
         break;
         default: 
        $_SESSION['action'].="Civilian";
       }
        $_SESSION['action'].="<br>Dead Since: ";
       if($_SESSION['targetdiedtimes']==0||strlen($_SESSION['targetlastdied'])<1)
        $_SESSION['action'].="unknown<br>";
       else
        $_SESSION['action'].=$_SESSION['targetlastdied']."<br>";
       if($_SESSION['targetinfected'])
        $_SESSION['action'].="Health Status: Infected<br>";

if(hasAbility(42,$_SESSION['targetfid'])){
    if($_SESSION['bldg']==30&&$_SESSION['gengas']>0){
        $_SESSION['action'].="Note: Cortex damaged. Specimen can be revived in this lab.";
    }else if($_SESSION['bldg']==30){
        $_SESSION['action'].="Warning: Cortex damaged. Specimen can be revived once this lab is powered.";
    }else{
        $_SESSION['action'].="Warning: Cortex damaged. Do not attempt to revive.";
    }
}

if(hasItem(9) && hasAbility(11,$_SESSION['fid']))
    $_SESSION['action'].="<br><div class=fl><form class=a method=post action='index.php?use-z'><input type=hidden name=target value='".$_SESSION['targetfid']."'><input type=submit value='Revivify this specimen'> (10AP)</form></div><br>";

if($_SESSION['targetscanned']==1){
    $_SESSION['action'].="<br>SPECIMEN ALREADY FILED. Specimens in this area have been fully scanned.";
    ap(-1);
}else{
    $_SESSION['action'].="<br>Filed as #".rand(100000,10000000)."/".rand(0,29);
    $_SESSION['action'].="<br>Your work is appreciated.";
    $sql="update Users set scanned=1 where fid=".$_SESSION['targetfid'];
	$result=mysql_query($sql) or die(mysql_error());
    apxp(-1,4);
}
        qcache($_SESSION['fid'],-1,9,-1,$_SESSION['targetfid']);
      }else if(strlen($_POST['target'])==1){ //target=(barricades/generators/radios)
        $_SESSION['action']="That doesn't seem to work.";
      }else{
        $_SESSION['action']="ZomboCom needs DNA scans from the dead, not the living.";
      }
    }
} //end if substring
}//end if AP
?>