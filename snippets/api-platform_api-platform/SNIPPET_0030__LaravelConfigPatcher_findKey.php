<?php
/**
 * api-platform_api-platform:SNIPPET_0030
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelConfigPatcher.php
 * Linhas ......: 129-140
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Unconditional If (Useless Condition)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function findKey(Node\Expr\Array_ $array, string $key): ?Node\ArrayItem
{
    foreach ($array->items as $item) {
        if ($item instanceof Node\ArrayItem && $item->key instanceof Node\Scalar\String_ && $item->key->value === $key) {
            return $item;
        }
    }
    return null;
}
