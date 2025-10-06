<?php
//-----------------------------------------------
//GM
//-----------------------------------------------
	if($_POST['weapon']){
		$infect=0; //don't infect by default! (This is used in a query later, and only applies to non-survivors attacks)'
		$item=0;
		$attack="attack";
		$direction="out of the area";
		$targetside=$_SESSION['inside'];
		switch(true){ //get direction
			  case ($_POST['weapon']=="pnw"):
				$targetx=$_SESSION['x']-1;
				$targety=$_SESSION['y']-1;
			  break;
			  case ($_POST['weapon']=="pn"):
				$targetx=$_SESSION['x'];
				$targety=$_SESSION['y']-1;
			  break;
			  case ($_POST['weapon']=="pne"):
				$targetx=$_SESSION['x']+1;
				$targety=$_SESSION['y']-1;
			  break;
			  case ($_POST['weapon']=="pw"):
				$targetx=$_SESSION['x']-1;
				$targety=$_SESSION['y'];
			  break;
			  case ($_POST['weapon']=="pe"):
				$targetx=$_SESSION['x']+1;
				$targety=$_SESSION['y'];
			  break;
			  case ($_POST['weapon']=="psw"):
				$targetx=$_SESSION['x']-1;
				$targety=$_SESSION['y']+1;
			  break;
			  case ($_POST['weapon']=="ps"):
				$targetx=$_SESSION['x'];
				$targety=$_SESSION['y']+1;
			  break;
			  case ($_POST['weapon']=="pse"):
				$targetx=$_SESSION['x']+1;
				$targety=$_SESSION['y']+1;
			  break;
			  case ($_POST['weapon']=="pi"):
				$targetx=$_SESSION['x'];
				$targety=$_SESSION['y'];
				$targetside=1;
				$direction="into the building";
			  break;
			  case ($_POST['weapon']=="po"):
				$targetx=$_SESSION['x'];
				$targety=$_SESSION['y'];
				$targetside=0;
				$direction="out of the building";
			  break;
			  case ($_POST['weapon']=="p1"):
				$targetx=50;
				$targety=49;
				$targetside=0;
				$direction="to Burnside Bridge";
			  break;
			  case ($_POST['weapon']=="p2"):
				$targetx=200;
				$targety=200;
				$targetside=0;
				$direction="to 200,200";
			  break;
		}
	}
	$targetbldg=$bldgtype[$targetx][$targety];
	switch(true){
                case ($targetbldg<8):
                case ($targetbldg==15):
                case ($targetbldg==36):
                case ($targetbldg==40):
                case ($targetbldg==42):
                case ($targetbldg==43):
		$targetside=0;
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
				$_SESSION['targetcolor']=$row2['Color'];
		    }
	  }
	if($targetx>0){
          //update person
          $sql="UPDATE Users SET x=".$targetx.", y=".$targety.", inside=".$targetside." WHERE fid=".$_SESSION['targetfid'];
          $result=mysql_query($sql) or die(mysql_error());
          $_SESSION['action'].="You escort ".$_SESSION['targetname']." ".$direction.".";
	}
}
?>