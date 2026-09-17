<?php
/**
 * vlucas_phpdotenv:SNIPPET_0053
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Util/Regex.php
 * Linhas ......: 67-72
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Type Inconsistency, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Perform a preg replace callback, wrapping up the result.
 *
 * @param string                     $pattern
 * @param callable(string[]): string $callback
 * @param string                     $subject
 * @param int|null                   $limit
 *
 * @return \GrahamCampbell\ResultType\Result<string, string>
 */
public static function replaceCallback(string $pattern, callable $callback, string $subject, ?int $limit = null)
{
    return self::pregAndWrap(static function (string $subject) use ($pattern, $callback, $limit) {
        return (string) @\preg_replace_callback($pattern, $callback, $subject, $limit ?? -1);
    }, $subject);
}
