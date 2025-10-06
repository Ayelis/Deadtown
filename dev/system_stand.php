<?php
//-----------------------------------------------
//Body mechanics, Cleaning
//-----------------------------------------------

    if(substr($_SERVER['QUERY_STRING'],0,4)=='rise' && $_SESSION['hp']==0){
      if($_SESSION['body']==1) $maxhp=60;
      else $maxhp=50;
		if($_SESSION['anklegrab']==0 && $_SESSION['headshotted']==1) $ap=15;
		else if($_SESSION['anklegrab']==0) $ap=10;
                else if($_SESSION['headshotted']==1) $ap=6;
		else $ap=1;
      $sql2="UPDATE zombies.Users SET scanned=0,ap=ap-".$ap.",hp=".$maxhp." WHERE fid=".$_SESSION['fid'];
      $result2=mysql_query($sql2) or die(mysql_error()); //put them in the database
      $_SESSION['hp']=$maxhp;
      $_SESSION['ap']=$_SESSION['ap']-$ap;
      if($_SESSION['alive']==0){
      	$_SESSION['action']="You rise unsteadily on stiff limbs, taking a moment to find your balance.";
		qcache($_SESSION['fid'],-1,29,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
      }else{
      	$_SESSION['action']="You stand up, a buzzing in your ears fading away as you do so. Adrenaline rushes unsteadily through your bloodstream.";
		qcache($_SESSION['fid'],-1,30,-1,-1,$_SESSION['x'],$_SESSION['y'],$_SESSION['inside']);
      }
  }
?>