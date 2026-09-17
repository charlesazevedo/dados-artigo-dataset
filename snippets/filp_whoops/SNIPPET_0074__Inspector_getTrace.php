<?php
/**
 * filp_whoops:SNIPPET_0074
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Inspector.php
 * Linhas ......: 260-283
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Gets the backtrace from an exception.
 *
 * If xdebug is installed
 *
 * @param \Throwable $e
 * @return array
 */
protected function getTrace($e)
{
    $traces = $e->getTrace();
    // Get trace from xdebug if enabled, failure exceptions only trace to the shutdown handler by default
    if (!$e instanceof \ErrorException) {
        return $traces;
    }
    if (!Misc::isLevelFatal($e->getSeverity())) {
        return $traces;
    }
    if (!extension_loaded('xdebug') || !function_exists('xdebug_is_enabled') || !xdebug_is_enabled()) {
        return $traces;
    }
    // Use xdebug to get the full stack trace and remove the shutdown handler stack trace
    $stack = array_reverse(xdebug_get_function_stack());
    $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
    $traces = array_diff_key($stack, $trace);
    return $traces;
}
