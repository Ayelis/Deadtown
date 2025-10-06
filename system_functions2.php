<?php
require('system_sessionstart.php');

//=========================================================
// Functions for social interactions
//=========================================================
  function showName($fid){
                $sql="SELECT username FROM Users WHERE fid=".$fid;
                $result=mysql_query($sql) or die("sf18:".mysql_error());
                while($row=mysql_fetch_array($result)){
                  $name=$row['username'];
                }
    return '<a href="fbmlprofile.php?id='.$fid.'">'.$name.'</a>';
  }
//----------------------------------------------------------------
  function linkName($fid,$name){
    return '<a href="fbmlprofile.php?id='.$fid.'">'.$name.'</a>';
  }
//----------------------------------------------------------------
  function showZed($fid){
    return '<a href="fbmlprofile.php?id='.$fid.'">A zombie</a>';
  }
//----------------------------------------------------------------
  function getName($fid){ //left-join contacts, somehow! get color where applicable!
                $sql="SELECT username FROM Users LEFT JOIN Contacts ON (Toid=fid) WHERE fid=".$fid;
                $result=mysql_query($sql) or die("sf19:".mysql_error());
                while($row=mysql_fetch_array($result)){
                  $name=$row['username'];
                  $color=$row['color'];
                }
    return '<a class="con'.$color.'" href="fbmlprofile.php?id='.$fid.'">'.$name.'</a>';
  }
//----------------------------------------------------------------
  function showContact($fid){
        $sql="SELECT Name, Color FROM Users, Contacts WHERE ToID=fid AND fid=".$fid;
        $result=mysql_query($sql) or die("sf20:".mysql_error());
          while($row=mysql_fetch_array($result)){
            $name.='<a href="fbmlprofile.php?id='.$fid.'"><span class="con'.$row['Color'].'">'.$row['Name'].'</span></a>';
          }
    if(strlen($name)>0) return $name;
  }

  function showContacts($fidarray){
          foreach($fidarray as $fid){
    $name=showContact($fid);
          }
    if(strlen($name)>0) return $name;
  }

  function showaContact($fid){
    $name=showContact($fid);
    if(strlen($name)>0) return " (".$name.")";
  }
//=========================================================
// Functions for displaying in-game information
//=========================================================
function listDeads($deadFriends){
  if(strlen($deadFriends)>0){
    return "You recognize ".$deadFriends." among them.";
  }
}
//----------------------------------------------------------------
function listZeds($zedFriends){
  if(strlen($zedFriends)>0){
    return "You recognize ".$zedFriends." among them.";
  }
}
//----------------------------------------------------------------
function nameDeads($deadsin, $deadFriends){
  if($deadsin>0){
  $deads="<br><br>There ";
    if($deadsin>1){
    $deads.="are ".$deadsin." dead bodies here.";
      if(hasAbility(26,$_SESSION['fid'])){
        if($revs[$_SESSION['x']][$_SESSION['y']]==$deadsin)
          $deads.=" They all smell strange.";
        else
          $deads.=" Some of them smell strange.";
      }
    }else{
    $deads.="is a dead body here.";
      if(hasAbility(26,$_SESSION['fid']) && $revs[$_SESSION['x']][$_SESSION['y']]==1)
        $deads.=" It smells strange.";
    }
  $deads.=" ".listDeads($deadFriends);
  }
  return $deads;
}
//----------------------------------------------------------------
function nameZeds($zedsin,$zedFriends){
  if($zedsin>0){
    if($_SESSION['alive']==0){ $other=" other"; $nother="nother"; }
    if($zedsin>21){
      $group="is a horde of ";
    }else if($zedsin>11){
      $group="is a mob of ";
    }else if($zedsin>5){
      $group="is a group of ";
    }else{
      $group="are ";
    }
    if($zedsin>1){
      $response="<br><br>There ".$group.$zedsin.$other." zombies";
    }else{
      $response="<br><br>There is a".$nother." zombie";
    }
    $response.=" here. ".listZeds($zedFriends);
    return $response;
  }else{
    return false;
  }
}
//----------------------------------------------------------------
function nameItem($item=1,$var=0,$plur=0){
  $adds=1;
  switch(TRUE){
    case ($item==1): $name="first-aid kit"; break;
    case ($item==2): $name="binoculars";$adds=0; break;
    case ($item==3): $name="GPS unit"; break;
    case ($item==4): $name="radio"; break;
    case ($item==5): $name="cellphone"; break;
    case ($item==6): $name="DNA scanner"; break;
    case ($item==7): $name="portable generator"; break;
    case ($item==8): $name="radio transceiver"; break;
    case ($item==9): $name="ZomboCom syringe"; break;
    case ($item==10): $name="flare gun"; break;
    case ($item==11): $name="revolver"; break;
    case ($item==12): $name="shotgun"; break;
    case ($item==13): $name="revolver clip"; break;
    case ($item==14): $name="shotgun shell"; break;
    case ($item==15): $name="gas can"; break;
    case ($item==16): $name="kevlar vest"; break;
    case ($item==17): $name="camcorder"; break;
    case ($item==18): $name="fire axe"; break;
    case ($item==19 && $plur==0): $name="knife"; break;
    case ($item==19 && $plur==1): $name="knive"; break;
    case ($item==20): $name="crowbar"; break;
    case ($item==21): $name="baseball bat"; break;
    case ($item==22): $name="ski pole"; break;
    case ($item==23): $name="tennis racket"; break;
    case ($item==24): $name="lead pipe"; break;
    case ($item==25): $name="cricket bat"; break;
    case ($item==26): $name="fencing foil"; break;
    case ($item==27): $name="golf club"; break;
    case ($item==28): $name="hockey stick"; break;
    case ($item==29): $name="pool cue"; break;
    case ($item==30): $name="crucifix";$adde=1; break;
    case ($item==31): $name="book"; break;
    case ($item==32): $name="poetry book"; break;
    case ($item==33): $name="newspaper"; break;
    case ($item==34): $name="beer bottle"; break;
    case ($item==35): $name="wine bottle"; break;
    case ($item==36): $name="spray can"; break;
    case ($item==37): $name="wirecutter"; break;
    case ($item==38): $name="toolbox";$adde=1; break;
    case ($item==39 && $var==0): $name='abstract painting'; break;
    case ($item==39 && $var==1): $name='African painting'; break;
    case ($item==39 && $var==2): $name='conceptual painting'; break;
    case ($item==39 && $var==3): $name='contemporary painting'; break;
    case ($item==39 && $var==4): $name='cubist painting'; break;
    case ($item==39 && $var==5): $name='European painting'; break;
    case ($item==39 && $var==6): $name='fire-damaged painting'; break;
    case ($item==39 && $var==7): $name='torn painting'; break;
    case ($item==40 && $var==0): $name='antique mirror'; break;
    case ($item==40 && $var==1): $name='blown-glass sculpture'; break;
    case ($item==40 && $var==2): $name='glass bowl'; break;
    case ($item==40 && $var==3): $name='glass globe'; break;
    case ($item==40 && $var==4): $name='glass statue'; break;
    case ($item==40 && $var==5): $name='glass table'; break;
    case ($item==40 && $var==6): $name='glass vase'; break;
    case ($item==41 && $var==0): $name='African sculpture'; break;
    case ($item==41 && $var==1): $name='conceptual sculpture'; break;
    case ($item==41 && $var==2): $name='cracked sculpture'; break;
    case ($item==41 && $var==3): $name='cubist sculpture'; break;
    case ($item==41 && $var==4): $name='European sculpture'; break;
    case ($item==41 && $var==5): $name='headless statue'; break;
    case ($item==41 && $var==6): $name='impressionist sculpture'; break;
    case ($item==42 && $var==0): $name='bird skeleton'; break;
    case ($item==42 && $var==1): $name='fish skeleton'; break;
    case ($item==42 && $var==2): $name='human skeleton'; break;
    case ($item==42 && $var==3): $name='lizard skeleton'; break;
    case ($item==42 && $var==4): $name='monkey skeleton'; break;
    case ($item==43 && $var==0): $name='clay figurine'; break;
    case ($item==43 && $var==1): $name='cremation urn'; break;
    case ($item==43 && $var==2): $name='earthenware vase'; break;
    case ($item==43 && $var==3): $name='Grecian urn'; break;
    case ($item==43 && $var==4): $name='Ming vase'; break;
    case ($item==43 && $var==5): $name='Terracotta statue'; break;
    case ($item==43 && $var==6): $name='Terracotta vase'; break;
    case ($item==44 && $var==0): $name='stuffed alligator'; break;
    case ($item==44 && $var==1): $name='stuffed bear'; break;
    case ($item==44 && $var==2): $name='stuffed crocodile'; break;
    case ($item==44 && $var==3): $name='stuffed eagle'; break;
    case ($item==44 && $var==4): $name='stuffed fish';$adde=1; break;
    case ($item==44 && $var==5): $name='stuffed lion head'; break;
    case ($item==44 && $var==6 && $plur==0): $name='stuffed monkey'; break;
    case ($item==44 && $var==6 && $plur==1): $name='stuffed monkie'; break;
    case ($item==44 && $var==7): $name='stuffed moose head'; break;
    case ($item==44 && $var==8): $name='stuffed tiger head'; break;
    case ($item==45 && $var==0 && $plur==0): $name='dark tapestry'; break;
    case ($item==45 && $var==1 && $plur==0): $name='faded tapestry'; break;
    case ($item==45 && $var==2 && $plur==0): $name='French tapestry'; break;
    case ($item==45 && $var==3 && $plur==0): $name='Greek tapestry'; break;
    case ($item==45 && $var==4 && $plur==0): $name='historical tapestry'; break;
    case ($item==45 && $var==5 && $plur==0): $name='Medieval tapestry'; break;
    case ($item==45 && $var==6 && $plur==0): $name='mouldering tapestry'; break;
    case ($item==45 && $var==7): $name='tapestry print'; break;
    case ($item==45 && $var==8 && $plur==0): $name='torn tapestry'; break;
    case ($item==45 && $var==0 && $plur==1): $name='dark tapestry'; break;
    case ($item==45 && $var==1 && $plur==1): $name='faded tapestry'; break;
    case ($item==45 && $var==2 && $plur==1): $name='French tapestry'; break;
    case ($item==45 && $var==3 && $plur==1): $name='Greek tapestry'; break;
    case ($item==45 && $var==4 && $plur==1): $name='historical tapestry'; break;
    case ($item==45 && $var==5 && $plur==1): $name='Medieval tapestry'; break;
    case ($item==45 && $var==6 && $plur==1): $name='mouldering tapestry'; break;
    case ($item==45 && $var==8 && $plur==1): $name='torn tapestry'; break;
    case ($item==46):
        $name="skull";
    break;
    case ($item==47): $name="red Christmas lights set"; break;
    case ($item==48): $name="green Christmas lights set"; break;
    case ($item==49): $name="white Christmas lights set"; break;
    case ($item==50): $name="stale candy"; break;
    case ($item==51): $name="dead fir tree"; break;
    case ($item==52): $name="plastic Christmas tree"; break;
    case ($item==53): $name="pumpkin"; break;
    case ($item==54): $name="tinsel string"; break;
    case ($item==101): $name="brain"; break;
    case ($item==102): $name="shovel"; break;
    case ($item==200): $name="ZomboCom coin"; break;
  }
  if($adde && $plur) $name.="e";
  if($adds && $plur) $name.="s";
  return $name;
}

//----------------------------------------------------------------
function nameWeapon($fid){
  if(is_numeric($fid)){
  $sql="SELECT ObjectID FROM zombies.Inventory WHERE PlayerID = ".$fid;
  $result = mysql_query($sql) or die("sf21:".mysql_error());
  while($row=mysql_fetch_array($result)){
    $wepn=$row['ObjectID'];
  }
  switch($wepn){
  case 21: $wepn="Baseball Bat"; break;
  case 22: $wepn="Ski Pole"; break;
  case 23: $wepn="Tennis Racket"; break;
  case 24: $wepn="Length of Pipe"; break;
  case 25: $wepn="Cricket Bat"; break;
  case 26: $wepn="Fencing Foil"; break;
  case 27: $wepn="Golf Club"; break;
  case 28: $wepn="Hockey Stick"; break;
  case 29: $wepn="Pool Cue"; break;
  }
  return $wepn;
  //The easy way, assuming zombies.Objects is cross-referenced, or, indeed, exists... x_x
  //  while($row=mysql_fetch_array($result)){
  //    $wepn=$row['Name'];
  //  }
  //  return $wepn;
  } //fid is numeric
}
//----------------------------------------------------------------
function nameSuburb($x,$y){
  $sql="SELECT Name FROM zombies.Suburbs WHERE Xoverten = ".floor($x/10)." AND Yoverten = ".floor($y/10)." LIMIT 1";
  $result = mysql_query($sql) or die("sf22:".mysql_error());
  while($row=mysql_fetch_array($result)){
    $burb=$row['Name'];
  }
  return $burb;
}
function nameSide(){
  if($_SESSION['inside']==1) return 'inside';
  else if($_SESSION['building']==1 && $_SESSION['hp']==0) return 'lying outside';
  else if($_SESSION['building']==1) return 'standing outside';
  return 'at';
}
//----------------------------------------------------------------
function nameBuildingType($type){
  switch($type){
    case 0: return "Street"; break;
    case 1: return "Parking Garage"; break;
    case 2: return "Cemetary"; break;
    case 3: return "Zoo"; break;
    case 4: return "Fountain"; break;
    case 5: return "Monument"; break;
    case 6: return "Park"; break;
    case 7: return "Field"; break;
    case 8: return "Cathedral"; break;
    case 9: return "Mall"; break;
    case 10: return "Mansion"; break;
    case 11: return "Power Station"; break;
    case 12: return "Stadium"; break;
    case 13: return "Zoo Enclosure"; break;
    case 14: return "Bar"; break;
    case 15: return "Rail Station"; break;
    case 16: return "School"; break;
    case 17: return "Tower"; break;
    case 18: return "Warehouse"; break;
    case 19: return "Mechanic Shop"; break;
    case 20: return "Club"; break;
    case 21: return "Factory"; break;
    case 22: return "Bank"; break;
    case 23: return "Building"; break;
    case 24: return "Church"; break;
    case 25: return "Cinema"; break;
    case 26: return "Hotel"; break;
    case 27: return "Junkyard"; break;
    case 28: return "Library"; break;
    case 29: return "Museum"; break;
    case 30: if(hasAbility(10,$_SESSION['fid']))
               return "ZomboCom Facility";
             else
               return "Building";
             break;
    case 31: return "Hospital"; break;
    case 32: return "Police Station"; break;
    case 33: return "Fire Station"; break;
    case 34: return "Fort Gatehouse";
    case 35: return "Fort Armory";
    case 36: return "Fort Exercise Yard";
    case 37: return "Fort Barracks";
    case 38: return "Fort Infirmary";
    case 39: return "Fort Storehouse";
    case 40: return "Fort Training Ground";
    case 41: return "Fort Vehicle Depot";
    case 42: return "River"; break;
    case 43: return "Bridge"; break;
  }
}
//----------------------------------------------------------------
function nameBuilding($x,$y){
  $sql="SELECT Name FROM zombies.Map WHERE X = ".$x." AND Y = ".$y." LIMIT 1";
  $result = mysql_query($sql) or die("sf23:".mysql_error());
  while($row=mysql_fetch_array($result)){
    $build=$row['Name'];
  }
  return $build;
}
//----------------------------------------------------------------
function nameBuildingExtra($genned,$type=0){
  if($_SESSION['inside']==1){

//Warehouse; $descript=". A few dusty crates are stacked in the corners.";
//Warehouse; $descript=". Hundreds of cardboard boxes are piled to the ceiling.

//Hospital;  $descript=", its lobby covered with quarantine posters.
//Hospital;  $descript=". The main lobby is riddled with bullet holes.
//Hospital;  $descript=". It was one of the last to be evacuated, and seems to have been cleared out in a hurry.
//Hospital;  $descript=", dark corridors leading through abandoned wards.
//Hospital;  $descript=", its emergency room in disarray.
//Hospital;  $descript=", its empty wards criss-crossed with snapped quarantine tape.
//Hospital;  $descript=", its wards and corridors blackened with the soot of a recent fire

//Hospital;  $descript=", a children's hospital with bright murals across the walls.
//Hospital;  $descript=", a derelict hospital that was closed down years ago.
//Hospital;  $descript=", one of the city's psychiatric hospitals.

  switch(TRUE){ //powered/variation doesn't matter
    case ($type==9):
    $descript.=". Trails of looted debris litter the floors and escalators";
    break;
    case ($type==13):
    $descript.=". There is no sign of its former inhabitants";
    break;
    case ($type==15):
//    $descript.=". Its platforms are empty, its departure boards blank, all trains having left the city during the evacuation";
    break;
    case ($type==16):
    $descript.=". Half-finished work is scattered across the floor";
    break;
    case ($type==18):
    $descript.=". Hundreds of cardboard boxes are piled to the ceiling";
    break;
    case ($type==22):
    $descript.=". The vault lies open, its contents either looted or transferred";
    break;
    case ($type==35):
    $descript.=", a small grid of concrete tunnels running under the military base";
    break;
    default:
    break;
  }

  if($genned>0){
//Cinema;25    $descript[L]=" a 1930s vampire film playing on its main screen
    switch(TRUE){
      case ($type==20):
      $descript.=". Coloured spotlights highlight an empty stage, and distorted music echoes over the speakers";
      break;
      case ($type==30):
      $descript.=". The ZomboCom logo glows gently above the front desk, and doors open onto a number of brightly-lit laboratories and computer rooms";
      break;
      default:
      break;
    }
  }else{
//Cinema;25    $descript[N]=" , its auditorium in darkness
//Cinema;25    $descript[N]=" its dark lobby decorated with posters for a 1930s vampire film
    switch(TRUE){
      case ($type==20):
      $descript.=", in the near-darkness of the main dance floor";
      break;
      case ($type==30):
      $descript.=". The ZomboCom logo is set in the wall behind the front desk, and doors open onto powered-down computer rooms and laboratories";
      break;
      default:
      break;
    }
  }

  }else{

//ZooAquarium; $descript.=", a low blue-painted building.
//ZooGiraffe;  $descript.=", a wire fence surrounding indistinct foliage.

//Monument; $descript=", a metal obelisk"
//Monument; $descript=", a metal statue of a soldier"
//Monument; $descript=", a black granite statue of a soldier"
//Monument; $descript=", a granite statue of a man with a book"
//Monument; $descript=", a bronze statue"
//Monument; $descript=", a marble pyramid"
//Monument; $descript=", an abstract gold sculpture"
//Monument; $descript=""

//Monument; $descript="engraved with memorial dates
//Monument; $descript="surrounded by grass.
//Monument; $descript="that leans to one side.
//Monument; $descript="plastered with quarantine posters.
//Monument; $descript="on top of a tall pillar.
//Monument; $descript="

//  $descript.="<font color='gray'>";
//  $descript.=", a narrow ";
//  $descript.=", a tall ";
//  $descript.=", a large ";
//  $descript.=", a small ";
//  $descript.=", a derelict ";
//  $descript.=", a fire-damaged ";
//  $descript.=", an imposing ";
//  $descript.=", a four-story ";

//  $descript.="white-stone ";
//  $descript.="gray-stone ";
//  $descript.="yellow-stone ";
//  $descript.="metal-and-glass ";
//  $descript.="red-brick ";
//  $descript.="concrete ";

//    $descript.="building";

//  $descript.=""; //Pub, Church, factory
//  $descript.=" split by a large, diagonal crack"; //Bank, Church
//  $descript.=" with a curved roof"; //Building (not NT)
//  $descript.=" covered in abandoned scaffolding"; //Bank 22
//  $descript.=" with crosses of tape over its windows"; //Museum 29
//  $descript.=" whose facade is beginning to crumble"; //Building (not NT), Police Dept 32
//  $descript.=" flanked by trees"; //Building (not NT), Club 20, NecroTech 30
//  $descript.=" plastered with posters"; //Bank, Railway Station, Towers
//  $descript.=" with a fountain at its entrance"; //Cinema, Hospital
//  $descript.=" which has partially collapsed"; //Church, Cinema
//  $descript.=" riddled with bullet holes"; //factory
//  $descript.=" ...its doorway flanked by statues"; //Railway Station 15
//  $descript.=" ...its windows missing and broken"; //Mall, Towers
//  $descript.=" with pillars along its front"; //Museum, Police Dept
//  $descript.=" with a collapsed roof"; //Building (not NT)
//  $descript.=" with black crosses painted across its doors"; //factory, Hospital, Railway Station
//  $descript.=" with boarded-up windows"; //Bank
//  $descript.=" with revolving doors"; //Auto Repair, Hospital, warehouse
//  $descript.=" with stern gargoyles along its guttering"; //warehouse,museum
//  $descript.=" surrounded by burnt-out cars";
//  $descript.=" surrounded by a large paved plaza";
//  $descript.=" with a spired roof";
//  $descript.=" with arched windows";
//  $descript.="</font>";

  switch(TRUE){ //powered/variation doesn't matter
    case ($type==2): //Graveyard
    $descript.=". The grass between the headstones seems smooth and undisturbed";
    break;
    case ($type==8): //Cathedral
    $descript.=", its towering spires of white stone reaching high above the surrounding buildings";
    break;
    case ($type==11): //Power
    $descript.=", an imposing white-stone building with smoke drifting from its roof";
    break;
    case ($type==15): //Railway
//    $descript.=". Behind railings, you can see railway tracks disappearing into the surrounding city";
    break;
    case ($type==27): //Junkyard
    $descript.=", a patch of wasteland surrounded by a tall wire fence";
    break;
    default:
    break;
  }

    if($type==30 && hasAbility(10,$_SESSION['fid']))
      $descript.=". You recognize it as being owned by ZomboCom"; //Lab Employment

//    if($_SESSION['Building']==1 && isCellTower($_SESSION['x'],$_SESSION['y']))
//      $descript.=". There is a mobile-phone mast on the roof of the building"; //Cell Tower

  }
  if($genned==0){//Never genned?
    $descript.=". It looks like it's been out of use since before the quarantine";
  }
  return $descript;
}
//----------------------------------------------------------------
function nameRuins($ruinlevel,$BuildingType,$ruinedat){
  if($ruinlevel>5){
    return "The building has been ruined."; //(5ap)
  }else if($ruinlevel>0){
    if($BuildingType==9){ //Mall
      return "The store fronts have been smashed and looted, the shops ransacked into dereliction. ";
    }else if($BuildingType==12){ //Stadium
      return "The seating has been torn up and spread across the pitch, the surrounding rooms and corridors ruined.";
    }else if($BuildingType==14){ //Pub
      return "The bar has been ransacked, dark puddles pooling around broken glass.";
    }else if($BuildingType==17){ //Towers
      return "The Lobby has been ransacked.";
    }else if($BuildingType==21){ //Factory
      return "The machinery has been ransacked.";
    }else if($BuildingType==28){ //Library
      return "Shelves and racks have been toppled, books scattering out across the floor.";
    }else if($BuildingType==30){ //ZomboCom
      return "The lab equipment has been smashed and ransacked.";
    }else if($BuildingType==34){ //Armory
      return "The majority of its shelves and lockers have been cleared. The weapon lockers have been smashed and ransacked.";
    }else{ //Auto Repair/Bank/Building/Club/Hospital/Museum/Police Department/Railway Station/Warehouse
//ruinedat
      return "The building has been smashed and ransacked.";
      return "The building has been completely ransacked, and has fallen into ruin.";
    }
  }
/*"

    * Armoury
          Ransack Message: You punch dents in weapon lockers and tip crates over.
    * Auto Repair/Bank/Building/Church/Cinema/Hospital/Museum/Railway Station/Towers
          Ransack Message: You ransack the building.
    * Club
          Ransack Message: You smash at the bottles behind the bar.
    * Factory
          Ransack Message: You wreck the machinery.
    * Library
          Ransack Message: You topple shelves onto the floor.
    * Mall
          Ransack Message: You smash through window displays and pull shelves from the wall.
    * Necrotech Building
          Ransack Message: You overturn the desks, smash computer screens and sweep lab equipment onto the floor.
    * Police Department
          Ransack Message: You overturn desks and punch dents in the lockers.
    * Pub
          Ransack Message: You smash bottles onto the floor, and tear at the bar fittings.
    * Warehouse
          Ransack Message: You crash piles of crates to the floor, and punch dents in lockers.

*/
}
//----------------------------------------------------------------
function nameBarricade($lev){
  if($_SESSION['inside']==1){
    $doors=" The doors to the street";
  }else{
    $doors=" The building's doors";
    $side=" - you can see no way to enter";
  }
  if($_SESSION['btype']==27 || $_SESSION['btype']==3){//Junkyard
    $bldg=" A hole in the fencing has been ";
  }else{
    $bldg=" The building has been ";
  }
  switch(true){
  case $lev==254: //Nobody allowed
    if($_SESSION['btype']==27 || $_SESSION['btype']==3){ //Junkyard or Zoo
      return " The wire fence is locked from the inside. It looks impenetrable.";//Wire fence
    }else if($_SESSION['btype']==18 || $_SESSION['btype']==21){ //Factory
      return $doors." have been secured with a padlock. It looks impenetrable.";//padlock
    }else if($_SESSION['btype']==11){ //Power Station
      return $doors." have been secured with heavy chain. It looks impenetrable.";//Chain
    }
  case $lev==255: //Zeds not allowed
    return $doors." have been secured.";
  case $lev==0:
    if($_SESSION['btype']==27 || $_SESSION['btype']==3){//Junkyard
      return " A ragged rectangle has been cut in one corner of the wire fence.";
    }else{
      return $doors." have been left wide open.";
    }
  case $lev==1: return $bldg."loosely barricaded.";
  case $lev<5: return $bldg."lightly barricaded.";
  case $lev<8: return $bldg."quite strongly barricaded.";
  case $lev<11: return $bldg."very strongly barricaded.";
  case $lev<14: return $bldg."heavily barricaded".$side.".";
  case $lev<17: return $bldg."very heavily barricaded".$side.".";
  default: return $bldg."extremely heavily barricaded".$side.".";
  }
}
//----------------------------------------------------------------
function nameRoomies($listRoomies){
  if(strlen($listRoomies)>0){
    if (substr_count($listRoomies,", ") > 1) { //we have a list on our hands
      $lastspace = strrpos($listRoomies,", "); //get the last comma
      $listRoomies= substr_replace($listRoomies,", and ",$lastspace,1); //add proper grammar...
    }else if(substr_count($listRoomies,", ") == 1){ //we have one comma
      $lastspace = strrpos($listRoomies,", "); //get the last comma
      $listRoomies= substr_replace($listRoomies," and ",$lastspace,1); //change it to 'and'...
    }
    if($lastspace>0)
    return " Also here are ".$listRoomies.".";
    else
    return " Also here is ".$listRoomies.".";
  }
}
//----------------------------------------------------------------
function nameGenerator($gen,$genhp=0,$radio=0,$station=0){
  if($_SESSION['inside']){

Switch($genhp){
  Case 1: $generator="badly damaged portable generator"; break;
  Case 2: $generator="damaged portable generator"; break;
  Case 3: $generator="battered portable generator"; break;
  Case 4: $generator="dented portable generator"; break;
  Case 5: $generator="portable generator"; break;
}

Switch($radio){
  Case 0: $radio=""; break;
  Case 1: $radio="badly damaged radio transceiver"; break;
  Case 2: $radio="damaged radio transceiver"; break;
  Case 3: $radio="battered radio transceiver"; break;
  Case 4: $radio="dented radio transceiver"; break;
  Case 5: $radio="radio transceiver"; break;
}

    if($station>0){
      $radio=" a ".$radio." that's currently set to ".$station." MHz";
    }

/*
is running
powered-down
powering
enough to power
low on fuel
only has a little fuel left
is out of fuel
*/
  if($genhp>0){
    $genny="<br><br>A ".$generator." has been set up here. ";
      if($gen>2){ //Well fueled
        if(strlen($radio)>0)
          $genny.="It is running, and powering".$radio.".";
        else
          $genny.="It is running.";
      }else if($gen>1){ //Low Fuel
        if(strlen($radio)>0)
          $genny.="It is running low on fuel, and powering".$radio.".";
        else
          $genny.="It is running low on fuel.";
      }else if($gen==1){ //Fumes
        if(strlen($radio)>0)
          $genny.="It only has a little fuel left, enough to power".$radio.".";
        else
          $genny.="It only has a little fuel left.";
      }else{
        if(strlen($radio)>0)
          $genny.="It is out of fuel, and connected to a powered-down ".$radio.".";
        else
          $genny.="It is out of fuel.";
      }
    }else{ //no generator
      if(strlen($radio)>0)
        $genny="<br><br>There is a powered-down ".$radio." here.";
    } //is there a generator?

  }else{ //if inside
    if($gen>0){
      $genny="<br><br>Lights are on inside.";
    }
  } //if inside
  if($genhp>0 || strlen($radio)>0){
    return $genny;
  }else{
    return false;
  }
}
//----------------------------------------------------------------
function nameSpray($Spray){
  if(strlen(trim($Spray))>0){
    if($_SESSION['fid']==$_SESSION['sprayer'])
      $ret="<br><br>You have";
    else
      $ret="<br><br>Somebody has";
    $ret.=" spraypainted <i>".$Spray."</i> onto a wall.";
    return $ret;
  }
}

//=========================================================
// Functions for caching the queue and chatting
//=========================================================
  function readcache($since){
  //(FromID, Temporal, Type, X,Y, Inside, Channel, ToID, Details, Numdetail)

if($_SESSION['fleshrot']) $absorb="rotten flesh";
else if(hasItem(16)) $absorb="kevlar vest";

  //select anything to you
  $fid=$_SESSION['fid'];
  //select anything that shows up in the room
  $X=$_SESSION['x'];
  $Y=$_SESSION['y'];

  //select all tuned radio channels on person
  if(is_array($_SESSION['radios']))
    foreach($_SESSION['radios'] as $lp) {
      if(strlen($Channel)>0) $Channel.=",";
      $Channel.=$lp;
    }

  //select tuned radio channel in room
  if(strlen($Channel)>0) $Channel.=",";
  $Channel.=$_SESSION['Channel'];
  if(strlen($Channel)==0) $Channel="0";
  //select system(0,1)
  //select groans(2) up to 6
  //select flares(3) within 14
  //select lights(4,5) within 1
  //select nothing from you
  //and make sure it's where you are!
  $inside=$_SESSION['inside'];

  // ...and again.
  $Lasttyp=-1;
  $Lastnum=-1;
  $Lastdet=-1;
  $Lastfrom=-1;
  $Lastto=-1;

  $sql="SELECT * FROM zombies.Queue WHERE ((ToID=".$fid.") OR (X=".$X." AND Y=".$Y.") OR (Channel in (0,".$Channel.")) OR (Type=2 AND X BETWEEN ".$X."+Numdetail-1 AND ".$X."-Numdetail+1 AND Y BETWEEN ".$Y."+Numdetail-1 AND ".$Y."-Numdetail+1) OR (Type=3 AND X BETWEEN ".$X."+14 AND ".$X."-14 AND Y BETWEEN ".$Y."+14 AND ".$Y."-14) OR ((Type=4 OR Type=5) AND X BETWEEN ".$X."+1 AND ".$X."-1 AND Y BETWEEN ".$Y."+1 AND ".$Y."-1)) AND Temporal>'".$since."' AND FromID!=".$fid." ORDER BY Temporal ASC";
    $result = mysql_query($sql) or die("sf24:".mysql_error());

//If it's >5, it's always in this room

  while($row=mysql_fetch_array($result)){
$Q='';
            $displayed=0;
    if($_SESSION['dim']){
      $fe="fe";
      $class=" class='fe'";
    }

      if($Lasttyp!=$row['Type'] || $Lastdet!=$row['Details'] || $Lastnum!=$row['Numdetail'] || $Lastfrom!=$row['FromID'] || $Lastto!=$row['ToID']){
  switch($row['Type']){
    case 0://0 system
      $Q.="<font color=white><b>[Game News]: ".$row['Details']."</b></font>";
      break;
    case 1://1 emote (general custom messages, holidays, cell beeps, etc)
                        if(strlen($row['Details'])==1)
                          switch($row['Details']){
                            case '&': //alive
                              $Q.="<font size=3>Tips:</font> Your first day's play should be spent getting your bearings. You might want to follow these basic survival tips:-</p><ul><font color='#bbccbb'><li> Find a safehouse. Before you do anything else, you should scout around the area and look for a building which you can shelter in at the end of the day. Ideally this should be one which has already been barricaded by other survivors (although any building which has been 'heavily barricaded' has been built to keep other survivors out, so move on, unless you want to risk smashing it down enough to enter).</li><li> Explore. When you've found somewhere to sleep, explore the area and search other buildings for useful equipment, or friendly survivor groups.</li><li> Hide. Make sure that you're back in your safehouse before you log out (or run out of Action Points) - any survivor who spends a night on the streets is likely to be found by wandering zombies.</li></ul><p>These are only guidelines, but consider yourself advised. Welcome to Portland.</font>"; break;
                            case '%': //dead
                              $Q.="<font size=3>Tips:</font> Your first day's play should be spent getting your bearings. You might want to follow these basic tips:-</p><ul><font color='#bbccbb'><li> Zombies gain experience points from wounding and killing survivors, and from smashing and destroying things - either barricades or the machinery that survivors have set up inside buildings.</li><li> You should listen for the feeding calls of other zombies to find fresh meat, and look for survivors who have been dragged out onto the streets by other zombies.</li><li> It's generally a good idea to end your day in a group of other undead - a lone straggler is a fairly easy target for a passing zombie hunter or military cleanup squad.</li><li> If you find an organised horde, sticking with them as they lurch through Portland will make it a lot easier to break into buildings (particularly as low-level zombies rely on others to open doors for them).</li><li> Churches and junkyards are the easiest buildings for a lone zombie to breach, as they do not have doors behind their barricades.</li></ul><p>These are only guidelines, but consider yourself advised. Welcome to Portland.</font>";
                          }
      else if($row['FromID']>0)
        $Q.=showName($row['FromID'])." ".$row['Details'];
      else
        $Q.=stripslashes($row['Details']);
      break;
    case 2://2 groan "Group" (number of blocks/survivors, name of group)
    //showZed
      //You heard a
      //loud but muffled groaning from inside the building.
      //loud and distant groaning
      //loud and low groaning
      //loud and familiar groaning
      //from very close by.
      //from somewhere nearby.
      //_ blocks to the _( and _ blocks to the _).
      break;
    case 3://3 flareup
      $Q.="A flare was fired ";

      $W.=ABS($row['X']-$_SESSION['x']);
      if($W>0 && $row['X']<$_SESSION['x']) $Q.=$W." blocks to the west";
      else if($W>0) $Q.=$W." blocks to the east";

      $V.=ABS($row['Y']-$_SESSION['y']);
      if($W>0 && $V>0) $Q.=" and ";
      if($V>0 && $row['Y']<$_SESSION['y']) $Q.=$V." blocks to the north";
      else if($V>0) $Q.=$V." blocks to the south";

      $Q.=".";
      break;

    case 4://4 diegen
      if($_SESSION['x']==$row['X'] && $_SESSION['y']==$row['Y'] && $row['inside']==1)
        $Q.=showName($row['FromID'])." destroyed the generator.";
      else
        $Q.="The lights went out in ".$row['Details'].".";
      break;
    case 5://5 fuelgen
      if($_SESSION['x']==$row['X'] && $_SESSION['y']==$row['Y'] && $row['inside']==1)
        $Q.=showName($row['FromID'])." refuelled the generator.";
      else if($row['Numdetail']==1)
        $Q.="The lights came on inside ".$row['Details'].".";
      break;
    case 7://7 radio
      $Q.=number_format($row['Channel'],2,'.','').'MHz: "'.$row['Details'].'"';
      break;
    case 8://8 retune room radio
//bug!
//this queue gets all activity on that channel currently, paying no mind to previous channels!
//1. [pretend we were listening all along]. [ignore channel] previous to most recent radio change.
//2. save old channel in queue, and [resubmit]?
//3. [Record all] transceivers that the channel broadcasts to.
//4. Get all events forwards. [???] Profit!
//5. Get all events backwards! Record "PrevChannel" into database, and switch around.
  }

  if($row['ToID']==$_SESSION['fid'])
  switch($row['Type']){
    case 9://9 extract
      $Q.=showName($row['FromID'])." extracted a DNA sample from you.";
      break;
    case 20://20 fuel [1=fuel]
      $Q.=showName($row['FromID'])." hit you with a fuel can for 1 damage";
      if($row['Numdetail']>0)
        $Q.=", splashing you with fuel";
      $Q.=".";
      break;
    case 21://21 shoot "4/5"
      $Q.=showName($row['FromID'])." shot you with a pistol for 5 damage.";
      if($row['Numdetail']==4 && $_SESSION['fid']==$row['ToID'])
        $Q.=" Your ".$absorb." absorbs 1 point of that damage.";
      break;
    case 22://22 blast "8/10"
      $Q.=showName($row['FromID'])." shot you with a shotgun for 10 damage.";
      if($row['Numdetail']==8 && $_SESSION['fid']==$row['ToID'])
        $Q.=" Your ".$absorb." absorbs 2 points of that damage.";
      break;
    case 23://23 flare "12/15/24/30"
      $Q.=showName($row['FromID'])." fired a flare gun at ".showName($row['ToID']);
      if($row['Numdetail']>15 && $_SESSION['fid']==$row['ToID'])
        $Q.=", igniting your fuel-soaked clothes ";
      $Q.=".";
      if(($row['Numdetail']/12)==FLOOR($row['Numdetail']/12) && $_SESSION['fid']==$row['ToID'])
        $Q.=" Your ".$absorb." absorbs ".($row['Numdetail']/4)." points of that damage.";
      break;
    case 27://27 failrevive
      $Q.=showName($row['FromID'])." jabbed you in the neck with a syringe, to no effect.";
      break;
    case 31://31 bite
      $Q.=showZed($row['FromID'])." bit into you for ".$row['Numdetail']." damage.";
      break;
    case 32://32 claw
      $Q.=showZed($row['FromID'])." clawed at you for ".$row['Numdetail']." damage.";
      break;
    case 34://34 grab
      $Q.="The zombie grabbed hold of you!";
      break;
    case 35://35 ungrab
      $Q.="The zombie lost its grip.";
      break;
    case 36://36 crush
      $Q.=showZed($row['FromID'])." crushed you for ".$row['Numdetail']." damage.";
      break;
    case 37://37 headbutt
      $Q.=showZed($row['FromID'])." headbutted you for ".$row['Numdetail']." damage.";
      break;
    case 40://40 attack "stabbed" (hit you with "item" for "#" damage)
      $Q.=showName($row['FromID'])." ".$row['Details']." you for ".$row['Numdetail']." damage.";
      break;
    case 41://41 infect
      $Q.="The zombie's bite was infected! (You'll now take 1HP damage for every action you take, except speaking. Infection can be cured with a first aid kit.)";
      break;
    case 42://42 newspaper
      $Q.=showName($row['FromID'])." hit you with a newspaper.";
                        break;
                case 43://43 cellphone
                        break;
                case 44://44 heal
                        $Q.=showName($row['FromID'])." healed you for ".$row['Numdetail']." HP.";
                        if(strlen($row['Details'])>5) $Q.=$row['Details'];
  }

  if($_SESSION['x']==$row['X'] && $_SESSION['y']==$row['Y'] && $inside==$row['Inside'] && !isset($_SESSION['dim']))  switch($row['Type']){
    case 6://6 talk
        $Q.=showName($row['FromID']).' said "'.stripslashes($row['Details']).'"';
      break;
    case 14://14 zedtalk "_"
      $Q.=nameZed($row['FromID']);
      $Q.=' said "'.$row['Details'].'"';
      break;
    case 15://15 zedgesture "UD/NEWS/NESWNWSE/M/Z/H/Cade/nearby#/friend#/Bldgs"
      $Q.=nameZed($row['FromID']);
      if($row['ToID']==0)
        $Q.=' gestured '.$row['Details'].'.';
      else
        $Q.=' gestured at '.showName($row['ToID']);
      break;
    case 16://16 destroy "item" //the transceiver / the bearskin rug - not gens!
      $Q.=showName($row['FromID'])." destroyed ".$row['Details'].".";
      break;
    case 17://17 repair "item" //the generator / the transceiver / the bearskin rug
      $Q.=showName($row['FromID'])." repaired ".$row['Details'].".";
      break;
    case 18://18 stall "item" //a generator / a transceiver / a bearskin rug
      $Q.=showName($row['FromID'])." installed ".$row['Details']." in the building.";
  }

  if($_SESSION['x']==$row['X'] && $_SESSION['y']==$row['Y'])
  switch($row['Type']){
    case 10://10 cade "item"
        $Q.=showName($row['FromID'])." began to rebuild the barricades, using ".$row['Details'].".";
      break;
    case 11://11 uncade
        if($row['Details']==-1)
          $Q.=showZed($row['FromID']);
        else
          $Q.=showName($row['FromID']);
          $Q.=" brought down the last of the barricades.";
      break;
    case 12://12 doors
        $Q.=showName($row['FromID'])." closed the doors.";
      break;
    case 13://13 undoors
        $Q.=showZed($row['FromID'])." opened the doors.";
      break;
    case 19://19 unlock
        $Q.=showName($row['FromID'])." unlocked the area.";
      break;
    case 24://24 die
      if($row['ToID']==$_SESSION['fid']){
        $Q.="<b>You were killed by ".showName($row['FromID']).".</b>";
        $_SESSION['dim']=1;
      }else if($inside == $row['Inside'] && $row['Numdetail']==-1){
        $Q.=showName($row['FromID'])." killed a zombie".showaContact($row['ToID']).".";
      }else if($inside == $row['Inside']){
        $Q.=showName($row['FromID'])." killed ".showName($row['ToID']);
                                if($row['Numdetail']>0) $Q.=" with a ".nameItem($row['Numdetail']);
                                $Q.=".";
      }
      break;
    case 25://25 dieheadshot
      if($row['ToID']==$_SESSION['fid'])
        $Q.="You took a Headshot from ".showName($row['FromID'])." the Zombie Hunter! You will need to spend an extra 5AP to stand up.";
      else if($inside == $row['Inside'])
        $Q.=showName($row['FromID'])." killed a zombie".showaContact($row['ToID']).".";
      break;
    case 26://26 dierevive
      if($row['ToID']==$_SESSION['fid'])
        $Q.="<b>".showName($row['FromID'])." revivified you with a ZomboCom syringe.</b>";
      else if($inside == $row['Inside'])
        $Q.=showName($row['FromID'])." revivified a zombie.";
      break;
    case 28://28 dump
      if($row['ToID']==$_SESSION['fid']){
        $Q.=showName($row['FromID'])." dumped your body out onto the street.";
        $inside=0;
      }else
        $Q.=showName($row['FromID'])." dumped a body out onto the street.";
      break;
    case 29://29 rise
      $Q.=showZed($row['FromID'])." stood up.";
      break;
    case 30://30 rise alive
      $Q.=showName($row['FromID'])." stood up.";
      break;
    case 33://33 drag
      if($row['ToID']==$_SESSION['fid']){
        $Q.=showZed($row['FromID'])." dragged you out into the street.";
        $inside=0;
      }else
        $Q.=showZed($row['FromID'])." dragged ".showName($row['ToID'])." out into the street.";
      break;
    case 38://38 ransack
      $Q.="A zombie ruined the building.";
      break;
    case 39://39 digest
      $Q.="A zombie fed on a corpse.";
  } //switch
    if(strlen($Q)>0){
      $displayed=1;
      $Q="<li".$class.">".$Q;
    }
  }else{ //Same as last? ...and again.
            $displayed=1;
            if($Lastdisplayed==1)
    $Q=" ...and again.";
  } //Same as last? ...and again.

if(strlen($Q)>0){
  switch(true){
    case($row['Type']>1):
  $Lasttyp=$row['Type'];
  $Lastdet=$row['Details'];
  $Lastnum=$row['Numdetail'];
  $Lastfrom=$row['FromID'];
  $Lastto=$row['ToID'];
  $Lastdisplayed=$displayed;
$Q.=' <i class="ls'.$fe.'">(';
$secs=time()-strtotime($row['Temporal']);
$secplur=($secs==1) ? '' : 's';
$minplur=($secs<120) ? '' : 's';
$mins=FLOOR($secs/60)-(FLOOR($secs/3600)*60);
$hourminplur=($mins==1) ? '' : 's';
$hourplur=($secs<7200) ? '' : 's';
$hours=($mins==0) ? 'exactly' : '';
$monthplur=($secs<5184000) ? '' : 's';
$yearplur=($secs<63115200) ? '' : 's';

    switch(true){
  case ($secs<60):
    $Q.=$secs.' second'.$secplur.' ago';
  break;
  case ($secs<3600):
    $Q.=FLOOR($secs/60).' minute'.$minplur.' ago';
  break;
  case ($secs<86400 && strlen($hours)>0):
    $Q.=$hours.FLOOR($secs/3600).' hour'.$hourplur.' ago';
  break;
  case ($secs<86400):
    $Q.=FLOOR($secs/3600).' hour'.$hourplur.' and '.$mins.' minute'.$hourminplur.' ago';
  break;
  case ($secs<172800):
    $Q.='yesterday';
  break;
  case ($secs<2592000):
    $Q.=FLOOR($secs/86400).' days ago';
  break;
  case ($secs<31557600):
    $Q.=FLOOR($secs/2592000).' month'.$monthplur.' ago';
  break;
  case ($secs>31557600):
    $Q.=FLOOR($secs/31557600).' year'.$yearplur.' ago';
  break;
    } //switch true;
    $Q.=')</i>';
    break;
    case ($row['Type']<2):
    $Q="<li".$class.">".$Q;
  }//switch true
}//end if
$OldQ=$OldQ.$Q; $Q=$OldQ;
    }//while
    if(strlen($Q)<5) $Q='';
    return $Q;
  }//function
//----------------------------------------------------------------
  function sendNotice($uid,$msg){
    if($facebook->api_client->call_method('facebook.sms.canSend',array('uid' => $uid))) {
      try{
$facebook->api_client->call_method('facebook.sms.send',array('uid' => $uid,'message' => $msg));
      }
      catch(FacebookRestClientException $ex) { 
        $error[] = $ex->getMessage();
      }
    }
  }
  function wantsNotice($Toid,$noticetype){
    $sql="SELECT * FROM Users WHERE fid=".$Toid." AND notice_".$noticetype."=1";
    $result=mysql_query($sql) or die(mysql_error());
    if(mysql_num_rows($result)>0) return true;
    return false;
  }
//----------------------------------------------------------------
  function notify($Type, $Toid=0, $Detail=''){
    if($Toid>0)
    switch($Type){
      case 21:
      case 22:
      case 23:
      case 31:
      case 32:
      case 33:
      case 36:
      case 37:
      case 40:
        $msg="You've been attacked in DeadTown on Facebook.";
        if(wantsNotice($Toid,'g')) $go=1;
      break;
      case 26:
        $msg="You've been revived in DeadTown on Facebook.";
        if(wantsNotice($Toid,'i')) $go=1;
      break;
      case 24:
      case 25:
        $msg="You've been killed in DeadTown on Facebook.";
        if(wantsNotice($Toid,'h')) $go=1;
      break;
      case 43:
        $msg="SMS Via DeadTown: ".$Detail;
        if(wantsNotice($Toid,'e')) $go=1;
    }

    if($go==1)
      sendNotice($Toid,$msg);
    /*
    else
      switch($Type){
        case 2: break; //groan b
          $msg="You've heard a nearby groan in DeadTown on Facebook.";
          //all users nearby
        case 3: break; //flare a
          $msg="You've seen a nearby flare in DeadTown on Facebook.";
          //all users nearby
        case 6: break; //speech d
          $msg=$_SESSION['username']." Said Via DeadTown: ".$Detail;
          //all users in side in square
        case 7: break; //radio c
          $msg="You've heard a radio broadcast in DeadTown on Facebook.";
          //all users on frequency
        case 11: break; //cades f
          $msg="The barricades have collapsed in DeadTown on Facebook.";
          //all users in square
      }
    */
  } //notify function
//----------------------------------------------------------------
  function qcache($Fromid, $Details="", $Type=1, $Channel=0, $Toid=0, $X=0, $Y=0, $Inside=0, $NumDetail=0){
  if($X==-1) $X=$_SESSION['x'];
  if($Y==-1) $Y=$_SESSION['y'];
        $Details=mysql_real_escape_string($Details);
  if(!isset($Inside)) $Inside=$_SESSION['inside'];
    $sql="INSERT INTO zombies.Queue VALUES ($Fromid,NOW(),$Type,$X,$Y,$Inside,$Channel,$Toid,'$Details',$NumDetail)";
    $result = mysql_query($sql) or die("sf25:".mysql_error());
    if($Toid>0)
    switch($Type){
      case 21:
      case 22:
      case 23:
      case 31:
      case 32:
      case 33:
      case 36:
      case 37:
      case 40:
      case 26:
      case 24:
      case 25:
      case 43:
        notify($Type,$Toid,$Details);
    }
  }
?>
