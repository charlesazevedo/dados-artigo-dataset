<?php
/**
 * filp_whoops:SNIPPET_0065
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 269-277
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __unserialize($frame)
{
    if (!empty($frame['_comments'])) {
        $this->comments = $frame['_comments'];
        unset($frame['_comments']);
    }
    $this->frame = $frame;
}
