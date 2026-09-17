<?php
/**
 * vlucas_phpdotenv:SNIPPET_0064
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/EntryParser.php
 * Linhas ......: 95-112
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Parse the given variable name.
 *
 * That is, strip the optional quotes and leading "export" from the
 * variable name. We wrap the answer in a result type.
 *
 * @param string $name
 *
 * @return \GrahamCampbell\ResultType\Result<string, string>
 */
private static function parseName(string $name)
{
    if (Str::len($name) > 8 && Str::substr($name, 0, 6) === 'export' && \ctype_space(Str::substr($name, 6, 1))) {
        $name = \ltrim(Str::substr($name, 6));
    }
    if (self::isQuotedName($name)) {
        $name = Str::substr($name, 1, -1);
    }
    if (!self::isValidName($name)) {
        /** @var \GrahamCampbell\ResultType\Result<string, string> */
        return Error::create(self::getErrorMessage('an invalid name', $name));
    }
    /** @var \GrahamCampbell\ResultType\Result<string, string> */
    return Success::create($name);
}
