<?php
/**
 * filp_whoops:SNIPPET_0018
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Exception/FrameCollectionTest.php
 * Linhas ......: 54-61
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  array                            $frames
 * @return \Whoops\Exception\FrameCollection
 */
private function getFrameCollectionInstance($frames = null)
{
    if ($frames === null) {
        $frames = $this->getFrameDataList(10);
    }
    return new FrameCollection($frames);
}
