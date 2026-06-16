<?php

/*
 * EXEMPLO REAL: Processamento e Relatório de Cliente
 */

$dados_brutos = [
    'nome'    => '   josé da silva   ',
    'email'   => 'JOSE.SILVA@EMAIL.COM',
    'nasc'    => '15/05/1990',
    'compras' => '120.50, 80.00, 15.75, 250.00, 99.90'
];


/* =========================
   DADOS BRUTOS
========================= */

echo "<h3>--- DADOS BRUTOS ---</h3>";

echo "<pre>";
print_r($dados_brutos);
echo "</pre>";

echo "<br>";
echo "<h3>--- INICIANDO PROCESSAMENTO ---</h3>";


/* =========================
   PROCESSAMENTO DAS STRINGS
========================= */

$nome_limpo     = trim($dados_brutos['nome']);
$nome_lower     = strtolower($nome_limpo);
$nome_formatado = ucwords($nome_lower);

$email_limpo = strtolower($dados_brutos['email']);

$compras_array = explode(',', $dados_brutos['compras']);


/* =========================
   DATA E HORA
========================= */

$hoje = new DateTime();

$data_nascimento = DateTime::createFromFormat(
    'd/m/Y',
    $dados_brutos['nasc']
);

$intervalo = $hoje->diff($data_nascimento);

$idade = $intervalo->y;


/* =========================
   ESTATÍSTICAS DE COMPRAS
========================= */

$total_de_compras = count($compras_array);

$valor_total_gasto = array_sum($compras_array);

$maior_compra = max($compras_array);

$menor_compra = min($compras_array);

$media_gasto = 0;

if ($total_de_compras > 0) {
    $media_gasto = round(
        $valor_total_gasto / $total_de_compras,
        2
    );
}


/* =========================
   RELATÓRIO
========================= */

echo "<h3>--- RELATÓRIO DO CLIENTE GERADO EM "
    . $hoje->format('d/m/Y H:i:s')
    . " ---</h3>";

$relatorio_pessoal = sprintf(
    "Nome: %s<br>E-mail: %s<br>Idade: %d anos<br><br>",
    $nome_formatado,
    $email_limpo,
    $idade
);

echo $relatorio_pessoal;

echo "<h3>--- ESTATÍSTICAS DE COMPRAS ---</h3>";

echo "Total de pedidos: " . $total_de_compras . "<br>";

echo "Valor total gasto: R$ "
    . number_format($valor_total_gasto, 2, ',', '.')
    . "<br>";

echo "Média por pedido: R$ "
    . number_format($media_gasto, 2, ',', '.')
    . "<br>";

echo "Maior compra: R$ "
    . number_format($maior_compra, 2, ',', '.')
    . "<br>";

echo "Menor compra: R$ "
    . number_format($menor_compra, 2, ',', '.')
    . "<br>";

?>