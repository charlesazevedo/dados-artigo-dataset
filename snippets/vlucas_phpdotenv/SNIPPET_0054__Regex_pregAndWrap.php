<?php
/**
 * vlucas_phpdotenv:SNIPPET_0054
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Util/Regex.php
 * Linhas ......: 100-111
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Perform a preg operation, wrapping up the result.
 *
 * @template V
 *
 * @param callable(string): V $operation
 * @param string              $subject
 *
 * @return \GrahamCampbell\ResultType\Result<V, string>
 */
private static function pregAndWrap(callable $operation, string $subject)
{
    $result = $operation($subject);
    if (\preg_last_error() !== \PREG_NO_ERROR) {
        /** @var \GrahamCampbell\ResultType\Result<V,string> */
        return Error::create(\preg_last_error_msg());
    }
    /** @var \GrahamCampbell\ResultType\Result<V,string> */
    return Success::create($result);
}
