<?php
/**
 * filp_whoops:SNIPPET_0009
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/TestCase.php
 * Linhas ......: 28-35
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  string $class
 * @return void
 */
protected function expectExceptionOfType($class)
{
    if (method_exists($this, 'expectException')) {
        $this->expectException($class);
    } else {
        $this->setExpectedException($class);
    }
}
