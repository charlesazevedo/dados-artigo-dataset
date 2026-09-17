<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0025
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/InvalidTag.php
 * Linhas ......: 79-108
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Removes all complex types from backtrace
 *
 * Not all objects are serializable. So we need to remove them from the
 * stored exception to be sure that we do not break existing library usage.
 */
private function flattenExceptionBacktrace(Throwable $exception): void
{
    $traceProperty = (new ReflectionClass(Exception::class))->getProperty('trace');
    if (PHP_VERSION_ID < 80100) {
        $traceProperty->setAccessible(true);
    }
    do {
        $trace = $exception->getTrace();
        if (isset($trace[0]['args'])) {
            $trace = array_map(function (array $call): array {
                $call['args'] = array_map([$this, 'flattenArguments'], $call['args'] ?? []);
                return $call;
            }, $trace);
        }
        $traceProperty->setValue($exception, $trace);
        $exception = $exception->getPrevious();
    } while ($exception !== null);
    if (PHP_VERSION_ID >= 80100) {
        return;
    }
    $traceProperty->setAccessible(false);
}
