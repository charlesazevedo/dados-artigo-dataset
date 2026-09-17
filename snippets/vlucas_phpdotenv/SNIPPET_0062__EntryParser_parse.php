<?php
/**
 * vlucas_phpdotenv:SNIPPET_0062
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/EntryParser.php
 * Linhas ......: 46-60
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Type Inconsistency, Static Coupling, Dead Code, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Parse a raw entry into a proper entry.
 *
 * That is, turn a raw environment variable entry into a name and possibly
 * a value. We wrap the answer in a result type.
 *
 * @param string $entry
 *
 * @return \GrahamCampbell\ResultType\Result<\Dotenv\Parser\Entry, string>
 */
public static function parse(string $entry)
{
    return self::splitStringIntoParts($entry)->flatMap(static function (array $parts) {
        [$name, $value] = $parts;
        return self::parseName($name)->flatMap(static function (string $name) use ($value) {
            /** @var Result<Value|null, string> */
            $parsedValue = $value === null ? Success::create(null) : self::parseValue($value);
            return $parsedValue->map(static function (?Value $value) use ($name) {
                return new Entry($name, $value);
            });
        });
    });
}
