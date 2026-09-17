<?php
/**
 * api-platform_api-platform:SNIPPET_0028
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelConfigPatcher.php
 * Linhas ......: 94-115
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param array<string> $formats
 */
private function replaceFormats(Node\Expr\Array_ $root, array $formats): void
{
    $items = [];
    foreach ($formats as $f) {
        if (!isset(self::FORMAT_MAP[$f])) {
            continue;
        }
        $entry = self::FORMAT_MAP[$f];
        $items[] = new Node\ArrayItem(new Node\Expr\Array_([new Node\ArrayItem(new Node\Scalar\String_($entry['mime']))]), new Node\Scalar\String_($entry['key']));
    }
    $node = $this->findKey($root, 'formats');
    if (null === $node) {
        throw new RuntimeException('Could not find "formats" key in config.');
    }
    $node->value = new Node\Expr\Array_($items);
}
