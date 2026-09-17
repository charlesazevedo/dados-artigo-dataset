<?php
/**
 * filp_whoops:SNIPPET_0042
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Util/HtmlDumperOutput.php
 * Linhas ......: 18-25
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __invoke($line, $depth)
{
    // A negative depth means "end of dump"
    if ($depth >= 0) {
        // Adds a two spaces indentation to the line
        $this->output .= str_repeat('  ', $depth) . $line . "\n";
    }
}
