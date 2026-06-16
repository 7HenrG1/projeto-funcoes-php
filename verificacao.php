<?php
echo "<p>11. is_numeric()</p>";
echo '<p>Verifica se uma variável é um número ou uma string numérica.</p>';
echo '<p>Exemplo:</p>';

var_dump(is_numeric(123));     // Saída: bool(true)
var_dump(is_numeric("123.45")); // Saída: bool(true)
var_dump(is_numeric("Olá"));   // Saída: bool(false)

echo"<br> ===============================================================<br>";
echo"<p>12. is_int() (ou is_integer())</p>";
echo '<p>Verifica se uma variável é um número inteiro.</p>';
echo '<p>Exemplo:</p>';

var_dump(is_int(123));     // Saída: bool(true)
var_dump(is_int(123.45));  // Saída: bool(false)
var_dump(is_int("123"));   // Saída: bool(false) - É uma string!

echo"<br> ===============================================================<br>";
echo"<p>13. is_float() (ou is_double())</p>";
echo '<p>Verifica se uma variável é um número de ponto flutuante (decimal).</p>';
echo '<p>Exemplo:</p>';

var_dump(is_float(123.45)); // Saída: bool(true)
var_dump(is_float(123));    // Saída: bool(false)
?>