(:Q1:)
for $m in //membre (:variable m in membre noeud:)
return 
<result>
<nom>{$m/nom}</nom>
<prenom>{$m/prenom}</prenom>(:prenom of this membre :)
<email>{$m/email}</email>
</result>

(:Q2:)
for $c in //concour
order by xs:date($c/@date) ascending (:order with date small date to big date :)
return 
<result>
<titre>{$c/titre}</titre>
 <date>{$c/@date}</date>
 <coefficient>{$c/@coefficient}</coefficient>
    <categorie>{$c/@libelle}</categorie>
</result>

(:Q3:)
for $c in //concour
for $p in $c//participant
let $coeuf:=xs:decimal($c/@coefficient)
let $comp:=xs:decimal($p/complexite)
let $temp:=xs:decimal($p/tempsExecution)(:transfert to decimal number for calcul :)
let $score:=($comp+$temp)*$coeuf
return
<result>
 <membr>{$p/@membreRef}</membr>
 <score>{$score }</score>
</result>

(:Q4:)
for $c in //concour
let $sc:=
for $p in $c//participant
let $coeuf:=xs:decimal($c/@coefficient)
let $comp:=xs:decimal($p/complexite)
let $temp:=xs:decimal($p/tempsExecution)
return ($comp+$temp)*$coeuf
let $max:=max($sc)
return 
<result>{$max}</result>

(:Q5:)
let $categorie:="Intelligence Artificielle"
let $cat:=//categorie[@libelle=$categorie]
for $m in //membre[@categorieRef=$cat/@id]
order by $m/nom,$m/prenom
return
<membre>
 <nom>{$m/nom}</nom>
 <prenom>{$m/prenom}</prenom>
 </membre>