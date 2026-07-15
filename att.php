 <?php
 echo "Miau mundo <br>";

 $nome = "amanda";
 echo "O nome da gatinha é " . $nome;
 echo "<br>";
 $sachêspx = 3;
 $sachêsfg = 5;
 $total = $sachêsfg + $sachêspx ;
 echo "O total de sachês é: ". $total;
 echo"<br>";
 $PrimeiroNome = "lucas ";
$Sobrenoome = "Cavalcante";
echo "nome completo: $PrimeiroNome  $Sobrenoome <br>";
$estaComFome = "true";
if ($estaComFome) {
    echo"Hora de Miar <br>";
} else {
    echo"Hora de Tirar Soneca <br>";
}
$idadeDoGato = 8;
if ($idadeDoGato >= 7){
echo "Gatinha é senior ";} else {echo" Gatinha é jovem";}
echo"<br>";
$favoritos = array(
"ratinho de borracha<br>", 
"Caixa de papelão <br>", 
"cathip <br>"
); echo $favoritos[1];
 function fazercarinho($nome) {
    return $nome."esta ronronando purff... <br> ";
 } echo fazercarinho(" amanda");

 
 
 ?>