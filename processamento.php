<!-- Sorteio MegaSena -->
 <!-- 
 Sorteio de 6 numeros a partir do mt_rand
 Teste 
 $Numeros em array
 enquanto $numeros for menor ou igual a 6, adicione mais um 
 mt_rand = posição do array
 Checagem de repetição
 -->
 <?php
 $numeros = [];

 
 for ($i = 1; $i <= 6; ++$i) {
    $novo_num = mt_rand(1, 60);
    // Se (!=não) tiver o novo num ja na lista numeros, pode adiciona-lo
    // Para não repetir
    if (!in_array($novo_num, $numeros))
        $numeros [] = $novo_num;
    else --$i;
 }
 echo "Números da sorte: \n";
 
echo implode(" - ", $numeros);

 ?>