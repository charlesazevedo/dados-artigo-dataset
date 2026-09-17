<?php
/**
 * filp_whoops:SNIPPET_0021
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Exception/FrameCollectionTest.php
 * Linhas ......: 193-202
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @covers Whoops\Exception\FrameCollection::serialize
 * @covers Whoops\Exception\FrameCollection::unserialize
 */
public function testCollectionIsSerializable()
{
    $frames = $this->getFrameCollectionInstance();
    $serializedFrames = serialize($frames);
    $newFrames = unserialize($serializedFrames);
    foreach ($newFrames as $frame) {
        $this->assertInstanceOf('Whoops\Exception\Frame', $frame);
    }
}
