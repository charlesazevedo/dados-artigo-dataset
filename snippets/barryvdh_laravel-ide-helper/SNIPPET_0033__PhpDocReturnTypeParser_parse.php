<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0033
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Parsers/PhpDocReturnTypeParser.php
 * Linhas ......: 32-47
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return string|null
 */
public function parse(): string|null
{
    $matches = [];
    preg_match('/(\w+)(<.*>)/', $this->typeAlias, $matches);
    $matchCount = count($matches);
    if ($matchCount === 0 || $matchCount === 1) {
        return null;
    }
    if (empty($this->namespaceAliases[$matches[1]])) {
        return null;
    }
    return $this->namespaceAliases[$matches[1]] . $this->parseTemplate($matches[2] ?? null);
}
