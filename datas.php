<?php
echo"<p>1. new DateTime()
Cria um objeto DateTime. Pode ser usado para obter a data e hora atuais ou para especificar uma data.
<p>Exemplo:</p>";
// Data e hora atuais
$agora = new DateTime();

// Uma data específica
$natal = new DateTime('2025-12-25');

echo"<br> ===============================================================<br>";

echo"<p>2. format() (Método de DateTime)
Formata o objeto DateTime em uma string legível.
Caracteres comuns de formatação:
Y: Ano com 4 dígitos (ex: 2025)
m: Mês com 2 dígitos (01 a 12)
d: Dia do mês com 2 dígitos (01 a 31)
H: Hora no formato 24h (00 a 23)
i: Minutos (00 a 59)
s: Segundos (00 a 59)
Exemplo:</P>";
$agora = new DateTime();

// Formato Brasileiro
echo $agora->format('d/m/Y H:i:s');
// Saída: 29/10/2025 20:14:15 (ou a hora atual)

// Formato de Banco de Dados (ISO 8601)
echo $agora->format('Y-m-d H:i:s');
// Saída: 2025-10-29 20:14:15

echo"<br> ===============================================================<br>";

echo"<p>3. modify() (Método de DateTime)
Altera a data do objeto DateTime (adiciona ou subtrai tempo).
Exemplo:</p>";
$hoje = new DateTime();
echo "<p>Hoje é: " . $hoje->format('d/m/Y') . "</p>";

// Adiciona 10 dias
$hoje->modify('+10 days');
echo "<p>Daqui a 10 dias será: " . $hoje->format('d/m/Y') . "</p>";

// Subtrai 1 mês
$hoje->modify('-1 month');
echo "<p>Um mês atrás era: " . $hoje->format('d/m/Y') . "</p>";

echo"<br> ===============================================================<br>";

echo"<p>4. diff() (Método de DateTime)
Calcula a diferença (intervalo) entre duas datas.
Exemplo:</p>";
$data_nascimento = new DateTime('1990-05-15');
$hoje = new DateTime();

$intervalo = $hoje->diff($data_nascimento);

// O $intervalo é um objeto DateInterval
echo "Você tem " . $intervalo->y . " anos.";
// Saída: Você tem 35 anos.

// Você também pode ver a diferença total em dias
echo "<p>Diferença total de dias: " . $intervalo->days . "</p>";

echo"<br> ===============================================================<br>";

echo"<p>5. DateTime::createFromFormat()
Cria um objeto DateTime a partir de uma string que não está em um formato padrão (como uma data em formato brasileiro).
Exemplo:</p>";

$data_string = '20/03/2026';
$formato = 'd/m/Y'; // Informa ao PHP como a string está formatada

$data_obj = DateTime::createFromFormat($formato, $data_string);

echo "<p>O ano é: " . $data_obj->format('Y') . "</p>";
// Saída: O ano é: 2026




?>