<?php
/**
 * filp_whoops:SNIPPET_0111
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/JsonResponseHandler.php
 * Linhas ......: 56-81
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Unnecessary Else, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return int
 */
public function handle()
{
    if ($this->jsonApi === true) {
        $response = ['errors' => [Formatter::formatExceptionAsDataArray($this->getInspector(), $this->addTraceToOutput(), $this->getRun()->getFrameFilters())]];
    } else {
        $response = ['error' => Formatter::formatExceptionAsDataArray($this->getInspector(), $this->addTraceToOutput(), $this->getRun()->getFrameFilters())];
    }
    echo json_encode($response, defined('JSON_PARTIAL_OUTPUT_ON_ERROR') ? JSON_PARTIAL_OUTPUT_ON_ERROR : 0);
    return Handler::QUIT;
}
