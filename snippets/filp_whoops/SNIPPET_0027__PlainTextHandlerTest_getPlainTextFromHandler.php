<?php
/**
 * filp_whoops:SNIPPET_0027
 *
 * Repositório .: filp/whoops
 * Arquivo .....: tests/Whoops/Handler/PlainTextHandlerTest.php
 * Linhas ......: 46-73
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  bool $withTrace
 * @param  bool $withTraceArgs
 * @param  int $traceFunctionArgsOutputLimit
 * @param  bool $loggerOnly
 * @param bool $previousOutput
 * @param  null $exception
 * @return array
 */
private function getPlainTextFromHandler($withTrace = false, $withTraceArgs = false, $traceFunctionArgsOutputLimit = 1024, $loggerOnly = false, $previousOutput = false, $exception = null)
{
    $handler = $this->getHandler();
    $handler->addTraceToOutput($withTrace);
    $handler->addTraceFunctionArgsToOutput($withTraceArgs);
    $handler->setTraceFunctionArgsOutputLimit($traceFunctionArgsOutputLimit);
    $handler->addPreviousToOutput($previousOutput);
    $handler->loggerOnly($loggerOnly);
    $run = $this->getRunInstance();
    $run->pushHandler($handler);
    $run->register();
    $exception = $exception ?: $this->getException();
    try {
        ob_start();
        $run->handleException($exception);
    } finally {
        return ob_get_clean();
    }
}
