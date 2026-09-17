<?php
/**
 * filp_whoops:SNIPPET_0003
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/RunTest.php
 * Linhas ......: 415-428
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @covers Whoops\Run::handleError
 * @requires PHP < 8
 */
public function testGetSilencedError()
{
    $run = $this->getRunInstance();
    $run->register();
    $handler = $this->getHandler();
    $run->pushHandler($handler);
    @strpos();
    $error = error_get_last();
    $this->assertTrue($error && strpos($error['message'], 'strpos()') !== false);
}
