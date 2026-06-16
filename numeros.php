<?php

echo "<p>1. number_format()</p>";
echo "Formata um número com milhares separados e casas decimais. É excelente para exibir preços ou valores monetários.";
echo "Parâmetros: (numero, [casas_decimais], [separador_decimal], [separador_milhar])";
echo "Exemplo:</p>";
$preco = 1250.75;

// Formato brasileiro (2 casas, vírgula decimal, ponto milhar)
echo number_format($preco, 2, ',', '.');
// Saída: 1.250,75

// Formato simples (sem casas decimais)
echo number_format($preco);
// Saída: 1,251 (arredonda)

echo"<br> ===============================================================<br>";





 echo "<p> 2. round()</p>";
echo "Arredonda um número de ponto flutuante (float) para o inteiro mais próximo.";
echo "Exemplo:</p>";
echo round(4.3);
// Saída: 4

echo round(4.7);
// Saída: 5

// Arredondando para 2 casas decimais
echo round(2.3456, 2);
// Saída: 2.35
echo"<br> ===============================================================<br>";
echo "<p>3. ceil()</p>";
echo "Arredonda um número para cima (teto), para o próximo inteiro.";
echo "Exemplo:</p>";
echo ceil(4.3);
// Saída: 5

echo ceil(4.0);
// Saída: 4
echo"<br> ===============================================================<br>";
echo "<p>4. floor()</p>";
echo "Arredonda um número para baixo (piso), para o inteiro anterior.";
echo "Exemplo:</p>";
echo floor(4.7);
// Saída: 4

echo floor(4.0);
// Saída: 4




echo"<br> ===============================================================<br>";

echo "<p>5. abs()</p>";
echo "Retorna o valor absoluto (módulo) de um número. Basicamente, remove o sinal negativo.";
echo "Exemplo:</p>";
$diferenca = 10 - 25; // -15
echo abs($diferenca);
// Saída: 15
echo"<br> ===============================================================<br>";
echo "<p>6. rand() ou mt_rand()</p>";
echo "Gera um número inteiro aleatório. mt_rand() é considerado mais rápido e mais aleatório, sendo geralmente preferido.";
echo "Parâmetros: (min, max)";
echo "Exemplo:</p>";
// Gera um número aleatório entre 1 e 10
echo mt_rand(1, 10);
// Saída: (um número aleatório, ex: 7)
echo"<br> ===============================================================<br>";
echo "<p>7. max()</p>";
echo "Retorna o maior valor de uma lista de argumentos ou de um array.";
echo "Exemplo:</p>";

echo max(5, 10, 2, 8);
// Saída: 10

$notas = [7.5, 9.0, 6.2];
echo max($notas);
// Saída: 9.0






echo"<br> ===============================================================<br>";

echo "<p>8. min()</p>";
echo "Retorna o menor valor de uma lista de argumentos ou de um array.";
echo "Exemplo:</p>";
echo min(5, 10, 2, 8);
// Saída: 2

$precos = [19.99, 15.50, 22.00];
echo min($precos);
// Saída: 15.50
echo"<br> ===============================================================<br>";
echo "<p>9. pow()</p>";
echo "Calcula uma potência (exponenciação). Retorna a base elevada ao expoente.";
echo "Parâmetros: (base, expoente)";
echo "Exemplo:</p>";
// 2 elevado à potência 3 (2 * 2 * 2)
echo pow(2, 3);
// Saída: 8
echo"<br> ===============================================================<br>";
echo "<p>10. sqrt()</p>";
echo "Calcula a raiz quadrada de um número.";
echo "Exemplo:</p>";
echo sqrt(9);
// Saída: 3

echo sqrt(100);
// Saída: 10

?>