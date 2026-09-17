<?php
/**
 * filp_whoops:SNIPPET_0052
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Formatter.php
 * Linhas ......: 53-76
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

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
