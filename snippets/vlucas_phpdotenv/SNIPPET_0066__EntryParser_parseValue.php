<?php
/**
 * vlucas_phpdotenv:SNIPPET_0066
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/EntryParser.php
 * Linhas ......: 157-181
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Type Inconsistency, Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Parse the given variable value.
 *
 * This has the effect of stripping quotes and comments, dealing with
 * special characters, and locating nested variables, but not resolving
 * them. Formally, we run a finite state automaton with an output tape: a
 * transducer. We wrap the answer in a result type.
 *
 * @param string $value
 *
 * @return \GrahamCampbell\ResultType\Result<\Dotenv\Parser\Value, string>
 */
private static function parseValue(string $value)
{
    if (\trim($value) === '') {
        /** @var \GrahamCampbell\ResultType\Result<\Dotenv\Parser\Value, string> */
        return Success::create(Value::blank());
    }
    return \array_reduce(\iterator_to_array(Lexer::lex($value)), static function (Result $data, string $token) {
        return $data->flatMap(static function (array $data) use ($token) {
            return self::processToken($data[1], $token)->map(static function (array $val) use ($data) {
                return [$data[0]->append($val[0], $val[1]), $val[2]];
            });
        });
    }, Success::create([Value::blank(), self::INITIAL_STATE]))->flatMap(static function (array $result) {
        if (in_array($result[1], self::REJECT_STATES, true)) {
            /** @var \GrahamCampbell\ResultType\Result<\Dotenv\Parser\Value, string> */
            return Error::create('a missing closing quote');
        }
        /** @var \GrahamCampbell\ResultType\Result<\Dotenv\Parser\Value, string> */
        return Success::create($result[0]);
    })->mapError(static function (string $err) use ($value) {
        return self::getErrorMessage($err, $value);
    });
}
