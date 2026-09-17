<?php
/**
 * filp_whoops:SNIPPET_0002
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/RunTest.php
 * Linhas ......: 336-360
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testErrorCatching()
{
    $run = $this->getRunInstance();
    $run->register();
    $handler = $this->getHandler();
    $run->pushHandler($handler);
    $test = $this;
    $handler->shouldReceive('handle')->andReturnUsing(function () use ($test) {
        $test->fail('$handler should not be called error should be caught');
    });
    try {
        trigger_error('foo', E_USER_NOTICE);
        $this->fail('Should not continue after error thrown');
    } catch (\ErrorException $e) {
        // Do nothing
        $this->assertTrue(true);
        return;
    }
    $this->fail('Should not continue here, should have been caught.');
}
