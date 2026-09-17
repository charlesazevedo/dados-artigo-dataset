<?php
/**
 * filp_whoops:SNIPPET_0050
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Formatter.php
 * Linhas ......: 11-77
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Long Line, Type Inconsistency, Boolean Parameter
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class Formatter
{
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
    public static function formatExceptionPlain(InspectorInterface $inspector)
    {
        $message = $inspector->getException()->getMessage();
        $frames = $inspector->getFrames();
        $plain = $inspector->getExceptionName();
        $plain .= ' thrown with message "';
        $plain .= $message;
        $plain .= '"' . "\n\n";
        $plain .= "Stacktrace:\n";
        foreach ($frames as $i => $frame) {
            $plain .= "#" . (count($frames) - $i - 1) . " ";
            $plain .= $frame->getClass() ?: '';
            $plain .= $frame->getClass() && $frame->getFunction() ? ":" : "";
            $plain .= $frame->getFunction() ?: '';
            $plain .= ' in ';
            $plain .= $frame->getFile() ?: '<#unknown>';
            $plain .= ':';
            $plain .= (int) $frame->getLine() . "\n";
        }
        return $plain;
    }
}
