<?php
/**
 * vlucas_phpdotenv:SNIPPET_0067
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/EntryParser.php
 * Linhas ......: 191-281
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Static Coupling, Long Line, Complex Method, Deep Nesting, Excessive Method Length (EML)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Process the given token.
 *
 * @param int    $state
 * @param string $token
 *
 * @return \GrahamCampbell\ResultType\Result<array{string, bool, int}, string>
 */
private static function processToken(int $state, string $token)
{
    switch ($state) {
        case self::INITIAL_STATE:
            if ($token === '\'') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::SINGLE_QUOTED_STATE]);
            } elseif ($token === '"') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::DOUBLE_QUOTED_STATE]);
            } elseif ($token === '#') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::COMMENT_STATE]);
            } elseif ($token === '$') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, true, self::UNQUOTED_STATE]);
            } else {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, false, self::UNQUOTED_STATE]);
            }
        case self::UNQUOTED_STATE:
            if ($token === '#') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::COMMENT_STATE]);
            } elseif (\ctype_space($token)) {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::WHITESPACE_STATE]);
            } elseif ($token === '$') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, true, self::UNQUOTED_STATE]);
            } else {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, false, self::UNQUOTED_STATE]);
            }
        case self::SINGLE_QUOTED_STATE:
            if ($token === '\'') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::WHITESPACE_STATE]);
            } else {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, false, self::SINGLE_QUOTED_STATE]);
            }
        case self::DOUBLE_QUOTED_STATE:
            if ($token === '"') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::WHITESPACE_STATE]);
            } elseif ($token === '\\') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::ESCAPE_SEQUENCE_STATE]);
            } elseif ($token === '$') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, true, self::DOUBLE_QUOTED_STATE]);
            } else {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, false, self::DOUBLE_QUOTED_STATE]);
            }
        case self::ESCAPE_SEQUENCE_STATE:
            if ($token === '"' || $token === '\\') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, false, self::DOUBLE_QUOTED_STATE]);
            } elseif ($token === '$') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create([$token, false, self::DOUBLE_QUOTED_STATE]);
            } else {
                $first = Str::substr($token, 0, 1);
                if (\in_array($first, ['f', 'n', 'r', 't', 'v'], true)) {
                    /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                    return Success::create([\stripcslashes('\\' . $first) . Str::substr($token, 1), false, self::DOUBLE_QUOTED_STATE]);
                } else {
                    /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                    return Error::create('an unexpected escape sequence');
                }
            }
        case self::WHITESPACE_STATE:
            if ($token === '#') {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::COMMENT_STATE]);
            } elseif (!\ctype_space($token)) {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Error::create('unexpected whitespace');
            } else {
                /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
                return Success::create(['', false, self::WHITESPACE_STATE]);
            }
        case self::COMMENT_STATE:
            /** @var \GrahamCampbell\ResultType\Result<array{string, bool, int}, string> */
            return Success::create(['', false, self::COMMENT_STATE]);
        default:
            throw new \Error('Parser entered invalid state.');
    }
}
