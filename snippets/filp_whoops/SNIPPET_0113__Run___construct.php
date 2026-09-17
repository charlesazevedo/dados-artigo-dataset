<?php
/**
 * filp_whoops:SNIPPET_0113
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Run.php
 * Linhas ......: 84-88
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __construct(?SystemFacade $system = null)
{
    $this->system = $system ?: new SystemFacade();
    $this->inspectorFactory = new InspectorFactory();
}
