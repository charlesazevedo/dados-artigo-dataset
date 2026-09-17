<?php
/**
 * filp_whoops:SNIPPET_0010
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/TestCase.php
 * Linhas ......: 42-49
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  string $a
 * @param  string $b
 * @return void
 */
protected function assertStringContains($a, $b)
{
    if (method_exists($this, 'assertStringContainsString')) {
        $this->assertStringContainsString($a, $b);
    } else {
        $this->assertContains($a, $b);
    }
}
