<?php
/**
 * filp_whoops:SNIPPET_0051
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Formatter.php
 * Linhas ......: 21-51
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Long Line, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns all basic information about the exception in a simple array
 * for further convertion to other languages
 * @param  InspectorInterface $inspector
 * @param  bool               $shouldAddTrace
 * @param  array<callable>    $frameFilters
 * @return array
 */
public static function formatExceptionAsDataArray(InspectorInterface $inspector, $shouldAddTrace, array $frameFilters = [])
{
    $exception = $inspector->getException();
    $response = ['type' => get_class($exception), 'message' => $exception->getMessage(), 'code' => $exception->getCode(), 'file' => $exception->getFile(), 'line' => $exception->getLine()];
    if ($shouldAddTrace) {
        $frames = $inspector->getFrames($frameFilters);
        $frameData = [];
        foreach ($frames as $frame) {
            /** @var Frame $frame */
            $frameData[] = ['file' => $frame->getFile(), 'line' => $frame->getLine(), 'function' => $frame->getFunction(), 'class' => $frame->getClass(), 'args' => $frame->getArgs()];
        }
        $response['trace'] = $frameData;
    }
    return $response;
}
