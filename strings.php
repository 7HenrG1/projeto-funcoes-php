<?php
echo"<p>1. strlen()</p>";
echo"<p>Conta o número de caracteres em uma string.</p>";
echo"<p> Exemplo:</p>";
$texto = "Olá, mundo!";
echo strlen($texto);
// Saída: 11

echo"<br> ===============================================================<br>";

echo"<p>2. str_replace()</p>";
echo"<p>Substitui todas as ocorrências de uma string por outra, dentro de uma string principal.</p>";
echo"<p>Parâmetros: (o_que_procurar, pelo_que_substituir, onde_procurar)</p>";
echo"<p>Exemplo:</p>";
$frase = "Eu gosto de maçã.";
$nova_frase = str_replace("maçã", "banana", $frase);
echo $nova_frase;
// Saída: Eu gosto de banana.

echo"<br> ===============================================================<br>";

echo"<p>3. substr()</p>";
echo"<p>Retorna uma parte (uma substring) de uma string.</p>";
echo"<p>Parâmetros: (string, inicio, [comprimento])</p>";
echo"<p>Exemplo:</p>";
$email = "contato@exemplo.com";
$dominio = substr($email, 8); // Pega tudo a partir do índice 8
echo $dominio;
// Saída: exemplo.com

$usuario = substr($email, 0, 7); // Pega 7 caracteres a partir do índice 0
echo $usuario;
// Saída: contato

echo"<br> ===============================================================<br>";

echo"<p>4. strtolower()</p>";
echo"<p>Converte uma string para letras minúsculas.</p>";
echo"<p>Exemplo:</p>";
$texto = "Isso É Um TESTE";
echo strtolower($texto);
// Saída: isso é um teste

echo"<br> ===============================================================<br>";

echo"<p>5. strtoupper()</p>";
echo"<p>Converte uma string para letras maiúsculas.</p>";
echo"<p>Exemplo:</p>";
$texto = "Isso É Um TESTE";
echo strtoupper($texto);
// Saída: ISSO É UM TESTE

echo"<br> ===============================================================<br>";

echo"<p>6. ucfirst()</p>";
echo"<p>Converte o primeiro caractere de uma string para maiúsculo.</p>";
echo"<p>Exemplo:</p>";
$nome = "joão";
echo ucfirst($nome);
// Saída: João

echo"<br> ===============================================================<br>";


echo"<p>7. trim()</p>";
echo"<p>Remove espaços em branco (ou outros caracteres) do início e do fim de uma string.</p>";
echo"<p>Exemplo:</p>";
$entrada = "   olá   ";
$limpo = trim($entrada);
echo $limpo;
// Saída: olá

echo"<br> ===============================================================<br>";

echo"<p>8. explode()</p>";
echo"<p>Divide uma string em um array, usando um delimitador.</p>";
echo"<p>Parâmetros: (delimitador, string)</p>";
echo"<p>Exemplo:</p>";
$data = "29-10-2025";
$partes = explode("-", $data);
// $partes agora é um array: ["29", "10", "2025"]
echo $partes[0]; // Dia
// Saída: 29

echo"<br> ===============================================================<br>";

echo"<p>9. implode() (ou join())</p>";
echo"<p>Junta os elementos de um array em uma única string, usando um \"separador\".</p>";
echo"<p>Parâmetros: (separador, array)</p>";
echo"<p>Exemplo:";
$array = ["Maçã", "Banana", "Laranja"];
$lista_compras = implode(", ", $array);
echo $lista_compras;
// Saída: Maçã, Banana, Laranja

echo"<br> ===============================================================<br>";

echo"<p>10. strpos()</p>";
echo"<p>Encontra a posição da primeira ocorrência de uma substring em uma string. É muito usado para verificar se um texto contém outro.</p>";
echo"<p>Nota: Esta função retorna a posição (índice) ou false se não encontrar. É importante usar a comparação !== false (diferente) ou === false (igual).</p>";
echo"<p>Exemplo:</p>";
$frase = "O gato subiu no telhado.";
$posicao = strpos($frase, "gato");

if ($posicao !== false) {
    echo "A palavra 'gato' foi encontrada na posição: " . $posicao;
} else {
    echo "A palavra 'gato' não foi encontrada.";
}
// Saída: A palavra 'gato' foi encontrada na posição: 2

echo"<br> ===============================================================<br>";

echo"<p>11. sprintf()</p>";
echo"<p>Retorna uma string formatada, substituindo \"coringas\" (como %s para string, %d para número) por variáveis.</p>";
echo"<p>Exemplo:</p>";
$nome = "Maria";
$idade = 30;
$texto = sprintf("O nome dela é %s e ela tem %d anos.", $nome, $idade);
echo $texto;
// Saída: O nome dela é Maria e ela tem 30 anos.

echo"<br> ===============================================================<br>";

?>