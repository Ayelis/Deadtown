<?php
if(strlen($_GET['beg'])>0){
switch ($_GET['beg']){
case 'brain': $beg='brain'; $item=101; break;
case 'shells': $beg='shells'; $item=14; break;
case 'clip': $beg='clip'; $item=13; break;
case 'coin': $beg='coin'; $item=200; break;
case 'fak': $beg='fak'; $item=1; break;
case 'needle': $beg='needle'; $item=9; break;
case 'fuel': $beg='fuel'; $item=15; break;
case 'can': $beg='can'; $item=36; break;
case 'flare': $beg='flare'; $item=10; break;
//case 'candy': $beg='candy'; $item=50; break;
}

    if(strlen($beg)>0){
      $sql="SELECT * FROM BegItems WHERE tag='".$beg."'";
      $result=mysql_query($sql) or die(mysql_error()); //get them from the database
      while($row=mysql_fetch_array($result)){
        $itemname=$row['proper'];
        $itemtag=$row['tag'];
        $begname=$row['title'];
        $itemphrase=$row['phrase'];
      }
    }

    $sql="SELECT * FROM Begs WHERE DATE_ADD(at,INTERVAL 1 DAY)>NOW() AND item=".$item." AND fid=".$_SESSION['fid'];
    $result=mysql_query($sql) or die("sql1".mysql_error());
    if(mysql_num_rows($result)<1){

      $begurl='http://apps.facebook.com/deadtown/?senditem='.$itemtag.'&sendto='.$_SESSION['fid'];
      $begsrc='http://cursedtower.com/zombie/img/'.$itemtag.'.jpg';
      $begdesc='Help me out by sending me '.$itemphrase.' today!';
      $beglink='Send Free '.$itemname;

      $message="";
      $attachment='{name: "'.$begname.'", href: "'.$begurl.'", description: 
"'.$begdesc.'", "media":[{"type": "image","src": "'.$begsrc.'", "href": "'.$begurl.'"}]}';
      $action_links=array (array ( 'text' => $beglink, 'href' => $begurl ));
      $action_links=json_encode($action_links);
      try{
            $facebook->api_client->stream_publish($message,$attachment,$action_links);

            $sql="INSERT INTO Begs VALUES (".$_SESSION['fid'].",".$item.",NOW(),0,0,0,0,0)";
            $result=mysql_query($sql) or die("sql1".mysql_error());

            $_SESSION['action']='You ask your friends for '.$itemphrase.'.';
      } catch (Exception $e) {
            $_SESSION['action']="You need to <fb:prompt-permission perms='publish_stream,share_item' ";
            $_SESSION['action'].='next_fbjs="do_action';
            $_SESSION['action'].="('http://apps.facebook.com/deadtown')";
            $_SESSION['action'].='">grant stream permission to DeadTown</fb:prompt-permission> before you can request items from your Facebook Friends.<br><br><a href="index.php?beg='.$_GET['beg'].'" class=y>Ask again</a>';
      }
    }else{
      $_SESSION['action']="You've already asked for ".$itemphrase." today.";
    }
}

?>