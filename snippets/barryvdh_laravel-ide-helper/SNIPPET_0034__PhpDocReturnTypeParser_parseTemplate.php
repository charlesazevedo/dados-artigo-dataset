<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0034
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Parsers/PhpDocReturnTypeParser.php
 * Linhas ......: 53-78
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param string|null $template
 * @return string
 */
private function parseTemplate(string|null $template): string
{
    if ($template === null || $template === '') {
        return '';
    }
    $type = '';
    $result = '';
    foreach (str_split($template) as $char) {
        $match = preg_match('/[A-z]/', $char);
        if (!$match) {
            $type = $this->namespaceAliases[$type] ?? $type;
            $result .= $type;
            $result .= $char;
            $type = '';
            continue;
        }
        $type .= $char;
    }
    return $result;
}
