<?php
/**
 * filp_whoops:SNIPPET_0066
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Frame.php
 * Linhas ......: 284-290
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Compares Frame against one another
 * @param  Frame $frame
 * @return bool
 */
public function equals(Frame $frame)
{
    if (!$this->getFile() || $this->getFile() === 'Unknown' || !$this->getLine()) {
        return false;
    }
    return $frame->getFile() === $this->getFile() && $frame->getLine() === $this->getLine();
}
