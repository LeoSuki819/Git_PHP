<?php
$Rec = 0;
$Nota1 = readline("Informe a primeira nota: ");
$Nota2 = readline("Informe a segunda nota: ");
$Nota3 = readline("Informe a terceira nota: ");
$Nota4 = readline("Informe a quarta nota: ");

$Media = ($Nota1 + $Nota2 + $Nota3 + $Nota4)/4;
$Frequencia = readline("Informe a frequencia do aluno(0-100): ");

if($Frequencia < 75){
    echo "Reprovado por falta";
}
elseif($Frequencia >= 75){
    if($Media >= 6){
        echo "Aprovado";
    }
    else{
        $Rec = readline("Digite a nota da recuperação: ");
    }
}

$MediaFinal = ($Media + $Rec)/2;

if($MediaFinal >= 5){
    echo "Aprovado na recuperação";
}
else{
    echo "Reprovado, nos vemos ano que vem";
}

?>