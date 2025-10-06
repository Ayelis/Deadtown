<?php
//Connect to the database
$connection = mysql_connect("localhost", "root", "Vlada11*") or die("Error connecting to sql server".mysql_error());
mysql_select_db('accursed', $connection) or die("Error selecting database".mysql_error());

/*

//Suburbs
$array[0] = array("Burlington","Sauvie Island","Blurock Landing","Carter Park","Vancouver","McLoughlin","Bella Vista","Northfield","Fisher's Creek","Camas");
$array[1] = array("North Plains","Forest Park","St Johns","Hayden Island","Jantzen Beach","Faloma","Sunderland","Parkrose","Argay Wilkes","Troutdale");
$array[2] = array("West Union","Bethany","Linnton","Portsmouth","Piedmont","Woodlawn","Roseway","Maywood Park","Russell","Fairview");
$array[3] = array("Tanasbourne","Oak Hills","West Haven","Northwest Industrial","Eliot","Alameda","Hollywood District","Woodland Park","Parkrose Heights","Wood Village");
$array[4] = array("Hillsboro","Orenco","Cedar Hills","Arlington Heights","Pearl District","Rose Quarter Lloyd District","Sullivan's Gulch","Montavilla","Russellville","Mt Hood");
$array[5] = array("Tualatin Valley","Aloha","Beaverton","Goose Hollow","Downtown","Kerns","Laurelhurst","Mt Tabor","Hazelwood","Gresham");
$array[6] = array("Farmington","Sexton Mountain","Highland","Maplewood","Healy Heights","Hawthorne","Sunnyside","Foster Powell","Pleasant Valley","Springwater Trail");
$array[7] = array("Cooper Mountain","Bull Mountain","Tigard","Metzger","Burlingame","Brooklyn","Reed","Errol Heights","Happy Valley","Hillsview");
$array[8] = array("Kinton","King City","Durham","Englewood","Briarwood","Milwaukie","Linwood","Clackamas","Sunnyside","Rock Creek");
$array[9] = array("Middleton","Sherwood","Tualatin","Rivergrove","Lake Oswego","Oak Grove","Jennings Lodge","Gladstone","West Linn Oregon City","Damascus");

for($x=0;$x<10;$x++){
  $sql="INSERT INTO zombies.Suburbs VALUES";
  for($y=0;$y<10;$y++){
    if($y>0){$sql.=",";}
    $sql.='('.$x.','.$y.',"'.$array[$y][$x].'")';
  }
  echo $sql.";<br>";
  mysql_query($sql) or die(mysql_error());
  $sql="";
}

//main map
for($x=0;$x<100;$x++){
  $sql="INSERT INTO zombies.Map VALUES";
  for($y=0;$y<100;$y++){
    if($y>0){$sql.=",";}
    $sql.="('[".$x.",".$y."]',0,0,0,0,'','',0,0,0,".$x.",".$y.")";
  }
  echo $sql.";<br>";
  mysql_query($sql) or die(mysql_error());
  $sql="";
}
*/
?>