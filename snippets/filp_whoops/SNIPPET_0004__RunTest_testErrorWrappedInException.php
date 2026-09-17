<?php
/**
 * filp_whoops:SNIPPET_0004
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/RunTest.php
 * Linhas ......: 434-447
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @covers Whoops\Run::handleError
 * @see https://github.com/filp/whoops/issues/267
 */
public function testErrorWrappedInException()
{
    try {
        $run = $this->getRunInstance();
        $run->handleError(E_WARNING, 'my message', 'my file', 99);
        $this->fail("missing expected exception");
    } catch (\ErrorException $e) {
        $this->assertSame(E_WARNING, $e->getSeverity());
        $this->assertSame(E_WARNING, $e->getCode(), "For BC reasons getCode() should match getSeverity()");
        $this->assertSame('my message', $e->getMessage());
        $this->assertSame('my file', $e->getFile());
        $this->assertSame(99, $e->getLine());
    }
}
