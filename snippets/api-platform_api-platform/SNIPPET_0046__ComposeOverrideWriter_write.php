<?php
/**
 * api-platform_api-platform:SNIPPET_0046
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/ComposeOverrideWriter.php
 * Linhas ......: 30-45
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function write(string $apiDir): void
{
    $file = $apiDir . '/compose.yaml';
    if (!is_file($file)) {
        throw new RuntimeException(sprintf('Could not find %s.', $file));
    }
    $contents = (string) file_get_contents($file);
    $patched = str_contains($contents, self::START_MARKER) ? $this->rewriteBlock($contents) : $this->insertBlock($contents, $file);
    if ($patched !== $contents) {
        FileWriter::write($file, $patched);
    }
}
