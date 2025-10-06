<?php
//========================
// SQL Initialize
//========================

//Connect to the database
$connection = mysql_connect("localhost", "root", "Vlada11*") or die("Error connecting to sql server".mysql_error());
mysql_select_db('zombies', $connection) or die("Error selecting database".mysql_error());

echo "<html><body><small><Table>";
$sql="SELECT * FROM Suburbs ORDER BY Yoverten, Xoverten ASC";
        $result=mysql_query($sql) or die(mysql_error());
        while($row=mysql_fetch_array($result)){
              if($row['Xoverten']==0) echo('<tr>');
              echo('<td>'.$row['Name'].'</td>');
              if($row['Xoverten']==9) echo('</tr>');
        }
        echo "</table></small></body></html>";
?>
