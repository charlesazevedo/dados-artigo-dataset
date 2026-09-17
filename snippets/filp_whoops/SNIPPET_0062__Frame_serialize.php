<?php
/**
 * filp_whoops:SNIPPET_0062
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 231-239
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Implements the Serializable interface, with special
 * steps to also save the existing comments.
 *
 * @see Serializable::serialize
 * @return string
 */
public function serialize()
{
    $frame = $this->frame;
    if (!empty($this->comments)) {
        $frame['_comments'] = $this->comments;
    }
    return serialize($frame);
}
