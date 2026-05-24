(:insert membre :)
insert node
<membre id="M010" categorieRef="c1">
<nom>aloui</nom>
  <prenom>fahras</prenom>
  <email>alaoui@club.dz</email>
</membre>
into //membres

(:update:)
replace value of node //concour[@id="CO2"]/@coefficient
with "2.0"

(:Delete:)
delete node //concour[@id="CO1"]/participants/participant[@membreRef="M001"]