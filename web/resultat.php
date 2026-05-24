<html>
    <head></head>
    <body>
<?php
$xml=simplexml_load_file("../club.xml");
?>

<form method="get" action="">
    <h1>choisir concour</h1>
    <select name="concour" onchange="this.form.submit()">//onchange function line isset button
        <option value="">--select--</option>
       <?php
       foreach($xml->concours->concour as $c)
        {
            echo "<option value= ".$c['id'].">".$c->titre."</option>";
        }
       ?>
    </select>
</form>
<?php
if (isset($_GET['concour']) && $_GET['concour'] != "") 
    {
$selection = $_GET['concour']  ;
if($selection)
    {
foreach ($xml->concours->concour as $c) {
    if($c['id']==$selection)
        {
            $max=0;
             $winner="";
            echo "<h1>".$c->titre."</h1>";
            foreach($c->participants->participant as $p){
                $score=($p->complexite+$p->tempsExecution)*$c['coefficient'];
                echo "<p>member id: ".$p['membreRef']." a le score :".$score." </p>";
                if($max<$score)
                    {
                        $max=$score;
                            $winner = $p['membreRef'];

                    }
            }
            echo "le meilleur score est ".$max." de participane id: ".$winner;
        }

}
    }
}
?>
</body>
</html>
