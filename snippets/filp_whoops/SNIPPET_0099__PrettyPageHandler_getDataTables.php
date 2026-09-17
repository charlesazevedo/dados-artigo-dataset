<?php
/**
 * filp_whoops:SNIPPET_0099
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 413-421
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns all the extra data tables registered with this handler.
 *
 * Optionally accepts a 'label' parameter, to only return the data table
 * under that label.
 *
 * @param string|null $label
 *
 * @return array[]|callable
 */
public function getDataTables($label = null)
{
    if ($label !== null) {
        return isset($this->extraTables[$label]) ? $this->extraTables[$label] : [];
    }
    return $this->extraTables;
}
