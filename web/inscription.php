<?php
if(isset($_POST['sub']))
    {

        $id=$_POST['id'];
        $nom=$_POST['nom'];
        $prenom=$_POST['prenom'];
        $email=$_POST['mail'];
        $categorie=$_POST['cat'];

    
    $query="insert node
    <membre id='$id' categorieRef='$categorie'> 
      <nom>$nom</nom> 
      <prenom>$prenom</prenom>
       <email>$email</email> 
    </membre> 

    into doc('club.xml')//membres";

   $ch = curl_init();//open session with server
curl_setopt($ch, CURLOPT_URL, "http://localhost:8080/rest");
    curl_setopt($ch, CURLOPT_POST, 1);//set data with post method
   curl_setopt($ch, CURLOPT_POSTFIELDS, $query);//set insert node to base x
   curl_exec($ch);//execut
   curl_close($ch);//ferme la ssession


    
    }
?>
<html>
    <head><link rel=stylesheet href="inscription.css"></head>
<body>
    <form method="POST">
<input type="text" name="id" placeholder="id membre" required><br>
 <input type="text" name="nom" placeholder="Nom" required><br>
    <input type="text" name="prenom" placeholder="Prenom" required ><br>
    <input type="email" name="mail" placeholder="Email" required ><br>
        <input type="text" name="cat" placeholder="categorie" required ><br>

    <select name="concours">
        <option value="CO1">Concours 1</option>
        <option value="CO2">Concours 2</option>
    </select><br>
    <input type="submit" name="sub" value="envoyer">
    </form>
</body>
</html>