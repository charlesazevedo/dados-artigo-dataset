<?php
/**
 * filp_whoops:SNIPPET_0088
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PlainTextHandler.php
 * Linhas ......: 335-350
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Null Safety, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @return int
 */
public function handle()
{
    $response = $this->generateResponse();
    if ($this->getLogger()) {
        $this->getLogger()->error($response);
    }
    if (!$this->canOutput()) {
        return Handler::DONE;
    }
    echo $response;
    return Handler::QUIT;
}
