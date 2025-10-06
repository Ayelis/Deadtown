<?php
for($x=0;$x<35;$x++){
  if($x==8||$x==11){
  }else if($x==34){
    echo ("<img src='building_c".$x.".gif'><img src='building_c".$x."b.gif'><img src='building_c".$x."c.gif'><br>");
    echo ("<img src='building_c".$x."d.gif'><img src='building_c".$x."e.gif'><img src='building_c".$x."f.gif'><br>");
    echo ("<img src='building_c".$x."g.gif'><img src='building_c".$x."h.gif'><img src='building_c".$x."i.gif'><br>");
  }else if($x>7&&$x<13){
    echo ("<img src='building_c".$x.".gif'><img src='building_c".$x."b.gif'><br><img src='building_c".$x."c.gif'><img src='building_c".$x."d.gif'><br>");
  }else
    echo ("<img src='building_c".$x.".gif'><br>");
}
?>