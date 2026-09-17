<?php
/**
 * filp_whoops:SNIPPET_0064
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 257-267
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency, Poor Naming, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Unserializes the frame data, while also preserving
 * any existing comment data.
 *
 * @see Serializable::unserialize
 * @param string $serializedFrame
 */
public function unserialize($serializedFrame)
{
    $frame = unserialize($serializedFrame);
    if (!empty($frame['_comments'])) {
        $this->comments = $frame['_comments'];
        unset($frame['_comments']);
    }
    $this->frame = $frame;
}
