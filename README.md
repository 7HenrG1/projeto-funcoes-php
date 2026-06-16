# Projeto: Funcoes Essenciais em PHP

Este projeto foi criado para praticar funçôes nativas do PHP aplicadas a strings, números, arrays e datas. Os exemplos foram baseados na apostila da atividade, mas usam dados de entrada diferentes para testar novos cenários.

## Como executar

Requisito: ter o PHP instalado e disponível no terminal pelo comando `php`.

Abra o terminal na pasta do projeto e rode um arquivo por vez:
Confira se o PHP está funcionando:

php -v

```bash
php strings.php
php numeros.php
php arrays.php
php datas.php
php relatorio_cliente.php
```

Tambem é possível (e mais fácil) executar tudo em sequência:

```bash
php index.php
```

## Organizacao

- `strings.php`: exemplos de manipulação de textos com `strlen`, `str_replace`, `substr`, `strtolower`, `strtoupper`, `ucfirst`, `trim`, `explode`, `implode`, `strpos` e `sprintf`.
- `numeros.php`: exemplos de formatação, arredondamento, sorteio, potência, raiz quadrada e verificação de tipos numéricos.
- `arrays.php`: exemplos de contagem, inserção, remoção, busca, mesclagem, chaves e valores em arrays.
- `datas.php`: exemplos com `DateTime`, `format`, `modify`, `diff` e `DateTime::createFromFormat`.
- `relatorio_cliente.php`: projeto integrador que limpa dados brutos de um cliente, calcula idade, processa compras e gera um relatório formatado.
- `index.php`: arquivo opcional para executar todos os exemplos.

## O que aprendi


### Strings

Aprendi que funções de string ajudam a limpar entradas de usuários, padronizar textos, separar informações e montar mensagens formatadas. Isso é útil em formulários, emails, relatórios e validações simples.

### Numeros

Aprendi a formatar valores monetários, arredondar resultados, calcular diferenças, gerar números aleatórios e verificar se um valor realmente pode ser tratado como número.

### Arrays

Aprendi que arrays organizam listas e mapas de dados, permitindo adicionar, remover, contar, procurar e juntar informações de forma simples.

### Datas

Aprendi que `DateTime` facilita trabalhar com datas reais, como calcular idade, formatar datas para exibição, somar ou subtrair periodos e converter datas brasileiras para objetos de data.

### Projeto integrador

No relatorio de cliente, combinei as categorias acima para resolver um caso prático: limpar dados sujos, calcular idade e processar compras. Tambem adicionei uma funcionalidade extra de desconto por cupom e cálculo de dias até o próximo aniversário.
