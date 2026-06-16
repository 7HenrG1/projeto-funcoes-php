<?php
echo"<p><br> 1. count() (ou sizeof())</p>";
echo '<p>Retorna o número de elementos em um array.</p>';
echo '<p>Exemplo:</p>';
$frutas = ["Maçã", "Banana", "Laranja"];
echo count($frutas);
// Saída: 3

echo"<br> =============================================================== <br>";

echo"<p><br> 2. array_push()</p>";
echo '<p>Adiciona um ou mais elementos ao final de um array. (Nota: Muitos desenvolvedores preferem a sintaxe $array[] = $valor; por ser ligeiramente mais rápida).</p>';
echo '<p>Exemplo:</p>';
$lista = ["Arroz", "Feijão"];
array_push($lista, "Macarrão", "Óleo");
// $lista agora é: ["Arroz", "Feijão", "Macarrão", "Óleo"]
print_r($lista);

echo"<br> =============================================================== <br>";

echo"<p><br> 3. array_pop()</p>";
echo '<p>Remove e retorna o último elemento de um array.</p>';
echo '<p>Exemplo:</p>';
$lista = ["Arroz", "Feijão", "Macarrão"];
$ultimo_item = array_pop($lista);

echo $ultimo_item;
// Saída: Macarrãos
// $lista agora é: ["Arroz", "Feijão"]

echo"<br> =============================================================== <br>";

echo"<p><br> 4. array_shift()</p>";
echo '<p>Remove e retorna o primeiro elemento de um array.</p>';
echo '<p>Exemplo:</p>';
$lista = ["Arroz", "Feijão", "Macarrão"];
$primeiro_item = array_shift($lista);

echo $primeiro_item;
// Saída: Arroz
// $lista agora é: ["Feijão", "Macarrão"]

echo"<br> =============================================================== <br>";

echo"<p><br> 5. array_key_exists()</p>";
echo '<p>Verifica se uma chave (índice ou chave associativa) existe em um array.</p>';
echo '<p>Exemplo:</p>';
$config = [
    'usuario' => 'admin',
    'senha'   => '123'
];

if (array_key_exists('usuario', $config)) {
    echo "A chave 'usuario' existe.";
}
// Saída: A chave 'usuario' existe.

echo"<br> =============================================================== <br>";

echo"<p><br> 6. in_array()</p>";
echo '<p>Verifica se um valor existe em um array.</p>';
echo '<p>Exemplo:</p>';
$permissoes = ['ler', 'escrever', 'executar'];

if (in_array('escrever', $permissoes)) {
    echo "O usuário pode escrever.";
}
// Saída: O usuário pode escrever.

echo"<br> =============================================================== <br>";

echo"<p><br>7. array_merge()</p>";
echo '<p>Mescla (junta) dois ou mais arrays em um só.</p>';
echo '<p>Exemplo:</p>';
$array1 = ["a", "b"];
$array2 = ["c", "d"];
$resultado = array_merge($array1, $array2);
// $resultado é: ["a", "b", "c", "d"]
print_r($resultado);

echo"<br> =============================================================== <br>";

echo"<p><br> 8. array_keys()</p>";
echo '<p>Retorna todas as chaves (índices) de um array.</p>';
echo '<p>Exemplo:</p>';
$capitais = [
    'Brasil'  => 'Brasília',
    'Portugal' => 'Lisboa'
];
$paises = array_keys($capitais);
// $paises é: ["Brasil", "Portugal"]
print_r($paises);

echo"<br> =============================================================== <br>";

echo"<p><br> 9. array_values()</p>";
echo '<p>Retorna todos os valores de um array, reindexando as chaves numericamente.</p>';
echo '<p>Exemplo:</p>';
$capitais = [
    'Brasil'  => 'Brasília',
    'Portugal' => 'Lisboa'
];
$cidades = array_values($capitais);
// $cidades é: ["Brasília", "Lisboa"]
print_r($cidades);
?>