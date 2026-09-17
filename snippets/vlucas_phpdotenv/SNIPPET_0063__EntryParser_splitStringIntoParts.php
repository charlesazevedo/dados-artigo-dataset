<?php
/**
 * vlucas_phpdotenv:SNIPPET_0063
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/EntryParser.php
 * Linhas ......: 69-83
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Split the compound string into parts.
 *
 * @param string $line
 *
 * @return \GrahamCampbell\ResultType\Result<array{string, string|null},string>
 */
private static function splitStringIntoParts(string $line)
{
    /** @var array{string, string|null} */
    $result = Str::pos($line, '=')->map(static function () use ($line) {
        return \array_map('trim', \explode('=', $line, 2));
    })->getOrElse([$line, null]);
    if ($result[0] === '') {
        /** @var \GrahamCampbell\ResultType\Result<array{string, string|null},string> */
        return Error::create(self::getErrorMessage('an unexpected equals', $line));
    }
    /** @var \GrahamCampbell\ResultType\Result<array{string, string|null},string> */
    return Success::create($result);
}
