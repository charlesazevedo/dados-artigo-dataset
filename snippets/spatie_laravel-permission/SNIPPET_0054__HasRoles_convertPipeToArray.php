<?php
/**
 * spatie_laravel-permission:SNIPPET_0054
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Traits/HasRoles.php
 * Linhas ......: 476-496
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function convertPipeToArray(string $pipeString): array
{
    $pipeString = trim($pipeString);
    if (strlen($pipeString) <= 2) {
        return [str_replace('|', '', $pipeString)];
    }
    $quoteCharacter = substr($pipeString, 0, 1);
    $endCharacter = substr($quoteCharacter, -1, 1);
    if ($quoteCharacter !== $endCharacter) {
        return explode('|', $pipeString);
    }
    if (!in_array($quoteCharacter, ["'", '"'])) {
        return explode('|', $pipeString);
    }
    return explode('|', trim($pipeString, $quoteCharacter));
}
