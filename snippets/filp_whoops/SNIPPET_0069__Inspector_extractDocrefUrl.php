<?php
/**
 * filp_whoops:SNIPPET_0069
 *
 * Repositório .: filp/whoops
 * Arquivo .....: src/Whoops/Exception/Inspector.php
 * Linhas ......: 106-127
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function extractDocrefUrl($message)
{
    $docref = ['message' => $message, 'url' => null];
    // php embbeds urls to the manual into the Exception message with the following ini-settings defined
    // http://php.net/manual/en/errorfunc.configuration.php#ini.docref-root
    if (!ini_get('html_errors') || !ini_get('docref_root')) {
        return $docref;
    }
    $pattern = "/\\[<a href='([^']+)'>(?:[^<]+)<\\/a>\\]/";
    if (preg_match($pattern, $message, $matches)) {
        // -> strip those automatically generated links from the exception message
        $docref['message'] = preg_replace($pattern, '', $message, 1);
        $docref['url'] = $matches[1];
    }
    return $docref;
}
