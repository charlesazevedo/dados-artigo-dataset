<?php
/**
 * api-platform_api-platform:SNIPPET_0029
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelConfigPatcher.php
 * Linhas ......: 117-127
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function disableSection(Node\Expr\Array_ $root, string $name): void
{
    $section = $this->findKey($root, $name);
    if (null === $section || !$section->value instanceof Node\Expr\Array_) {
        return;
    }
    $enabled = $this->findKey($section->value, 'enabled');
    if (null !== $enabled) {
        $enabled->value = new Node\Expr\ConstFetch(new Node\Name('false'));
    }
}
