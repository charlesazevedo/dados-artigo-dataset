<?php
/**
 * filp_whoops:SNIPPET_0096
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Handler/PrettyPageHandler.php
 * Linhas ......: 308-324
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the stack trace frames of the exception currently being handled.
 *
 * @return \Whoops\Exception\FrameCollection
 */
protected function getExceptionFrames()
{
    $frames = $this->getInspector()->getFrames($this->getRun()->getFrameFilters());
    if ($this->getApplicationPaths()) {
        foreach ($frames as $frame) {
            foreach ($this->getApplicationPaths() as $path) {
                if (strpos($frame->getFile(), $path) === 0) {
                    $frame->setApplication(true);
                    break;
                }
            }
        }
    }
    return $frames;
}
