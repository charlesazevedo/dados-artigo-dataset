<?php
/**
 * filp_whoops:SNIPPET_0019
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Exception/FrameCollectionTest.php
 * Linhas ......: 155-164
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @covers Whoops\Exception\FrameCollection::getArray
 */
public function testGetArray()
{
    $frames = $this->getFrameCollectionInstance();
    $frames = $frames->getArray();
    $this->assertCount(10, $frames);
    foreach ($frames as $frame) {
        $this->assertInstanceOf('Whoops\Exception\Frame', $frame);
    }
}
