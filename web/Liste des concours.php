<html>
    <head><link rel="stylesheet" href="style.css"></head>
    <body>
<?php
$xml = simplexml_load_file("../club.xml");//return the root <club>

foreach($xml->concours->concour as $c){//$m nomming member node $m
    echo " <h1>le concour</h1><br><table>
    <tr>
   <td>  titre </td> <td>" . $c->titre . "
     </td></tr>
     <tr>
      <td> la date  </td>  <td> " . $c['date'] . "
      </td> </tr>
     <tr>
     <td> coefficient  </td> <td>  " . $c['coefficient'] . "
     </td> </tr>
    <tr>
     <td> categorie </td>  <td>  " . $c['categorieRef'] . " 
     </td> </tr>
    </table>";
}
?>
</body>
</html>