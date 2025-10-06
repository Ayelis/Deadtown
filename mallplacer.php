<?php
$x=$_POST['x'];
$y=$_POST['y'];
$name=$_POST['name'];
$type=$_POST['type'];

if(strlen($name)>0){
include ('system_init.php');

if($type!=50){
  $sql="SELECT * FROM zombies.Map WHERE X in (".$x.",".($x+1).") AND Y in (".$y.",".($y+1).")";
  $result=mysql_query($sql) or die("a:".$sql." - ".mysql_error());
  While($row=mysql_fetch_array($result)){
    if($row['BuildingType']!=0){
      $error="<font color=red>A building is already placed here!</font>";
    }
  }
}

if(!$error){
  if($type==50){
    $sql='UPDATE zombies.Map SET Name="['.$x.','.$y.']", TilePiece="", BuildingType=0 WHERE X='.$x.' AND Y='.$y;
    $result=mysql_query($sql) or die("f:".mysql_error());
    $sql='UPDATE zombies.Map SET Name="['.($x+1).','.$y.']", TilePiece="", BuildingType=0 WHERE X='.($x+1).' AND Y='.$y;
    $result=mysql_query($sql) or die("g:".mysql_error());
    $sql='UPDATE zombies.Map SET Name="['.$x.','.($y+1).']", TilePiece="", BuildingType=0 WHERE X='.$x.' AND Y='.($y+1);
    $result=mysql_query($sql) or die("h:".mysql_error());
    $sql='UPDATE zombies.Map SET Name="['.($x+1).','.($y+1).']", TilePiece="", BuildingType=0 WHERE X='.($x+1).' AND Y='.($y+1);
    $result=mysql_query($sql) or die("i:".mysql_error());
$error="<font color=green>Building(s) removed successfully!</font>";
  }else{
    $sql='UPDATE zombies.Map SET Name="'.$name.'", BuildingType='.$type.' WHERE X='.$x.' AND Y='.$y;
    $result=mysql_query($sql) or die("b:".mysql_error());
    $sql='UPDATE zombies.Map SET Name="'.$name.'", TilePiece="b", BuildingType='.$type.' WHERE X='.($x+1).' AND Y='.$y;
    $result=mysql_query($sql) or die("c:".mysql_error());
    $sql='UPDATE zombies.Map SET Name="'.$name.'", TilePiece="c", BuildingType='.$type.' WHERE X='.$x.' AND Y='.($y+1);
    $result=mysql_query($sql) or die("d:".mysql_error());
    $sql='UPDATE zombies.Map SET Name="'.$name.'", TilePiece="d", BuildingType='.$type.' WHERE X='.($x+1).' AND Y='.($y+1);
    $result=mysql_query($sql) or die("e:".mysql_error());
$error="<font color=green>Building '".$name."' placed successfully!</font>";
  }
}//if no error

  $sql="update Users set X=".$x.", Y=".$y." where fid=1008137126";
  $result=mysql_query($sql) or die("d:".mysql_error());

}//strlen name
?>

<html><body>

<b>LargeBuilding Placement Script:</b><br>
<?php echo $error; ?><br>

<form action=mallplacer.php method=POST name=areaform>
<script type="text/JavaScript"><!--
function alter(){
  var x=areaform[0].value*1;
  var y=areaform[1].value*1;
  x=x+Math.floor(Math.random()*3)-1;
  y=y+Math.floor(Math.random()*3)-1;
  areaform[0].value=x;
  areaform[1].value=y;
}
--></script>

X:<input size=5 name=x value="<?php echo $x; ?>"> Y:<input size=5 name=y value="<?php echo $y; ?>"><input type=button value='Alter!' onclick='javascript:alter();'><br>
Name:<input name=name value="<?php echo $name; ?>"><br>

Type:<select name=type>
 <option value='9'<?php if($type==9){echo " SELECTED";} ?>>Mall</option>
<option value='10'<?php if($type==10){echo " SELECTED";} ?>>Mansion</option>
<option value='12'<?php if($type==12){echo " SELECTED";} ?>>Stadium</option>
 <option value='8'<?php if($type==8){echo " SELECTED";} ?>>Cathedral</option>
<option value='11'<?php if($type==11){echo " SELECTED";} ?>>PowerStation</option>
<option value='50'<?php if($type==50){echo " SELECTED";} ?>>Remove</option>
</select><br>

<input type=submit value="Place Building!">
</form>

</body></html>