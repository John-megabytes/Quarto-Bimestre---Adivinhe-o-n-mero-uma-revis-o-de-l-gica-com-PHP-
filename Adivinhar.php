
<?php

$int1 = (int) readline ("Por onde começar ?:  ");
$int2 = (int) readline ("E por onde terminar ? : ");
$num_aleatorio = mt_rand($int1, $int2);
$num_tent = 0;

do {
    $chute = (int) readline ("\n Digite um número: " );
    $num_tent++;
   
    if ($chute == $num_aleatorio){
        print("Correto! ");

    } else {
        print(" Incorreto ");

        if ($chute > $num_aleatorio){
            print(" Numero maior do que o esperado. ");
            print(" foi $num_tent no total ");

        }
        else {
            print(" O numero estava menor do que o esperado ");
        }

    }
 

} while($chute != $num_aleatorio);

print ("$num_tent tentativas para acertar o numero $num_aleatorio \n\n");
