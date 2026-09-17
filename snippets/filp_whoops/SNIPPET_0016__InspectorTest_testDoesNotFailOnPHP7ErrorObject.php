<?php
/**
 * filp_whoops:SNIPPET_0016
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Exception/InspectorTest.php
 * Linhas ......: 50-63
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @covers Whoops\Exception\Inspector::getFrames
 */
public function testDoesNotFailOnPHP7ErrorObject()
{
    if (!class_exists('Error')) {
        $this->markTestSkipped('PHP 5.x, the Error class is not available.');
    }
    $inner = new \Error('inner');
    $outer = $this->getException('outer', 0, $inner);
    $inspector = $this->getInspectorInstance($outer);
    $frames = $inspector->getFrames();
    $this->assertSame($outer->getLine(), $frames[0]->getLine());
}
