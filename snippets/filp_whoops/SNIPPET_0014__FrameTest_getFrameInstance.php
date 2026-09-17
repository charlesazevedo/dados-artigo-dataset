<?php
/**
 * filp_whoops:SNIPPET_0014
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Exception/FrameTest.php
 * Linhas ......: 31-38
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  array $data
 * @return Frame
 */
private function getFrameInstance($data = null)
{
    if ($data === null) {
        $data = $this->getFrameData();
    }
    return new Frame($data);
}
