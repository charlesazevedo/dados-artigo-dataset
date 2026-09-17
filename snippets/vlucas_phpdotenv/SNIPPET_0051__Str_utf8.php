<?php
/**
 * vlucas_phpdotenv:SNIPPET_0051
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Util/Str.php
 * Linhas ......: 36-67
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Convert a string to UTF-8 from the given encoding.
 *
 * @param string      $input
 * @param string|null $encoding
 *
 * @return \GrahamCampbell\ResultType\Result<string, string>
 */
public static function utf8(string $input, ?string $encoding = null)
{
    if ($encoding !== null && !\in_array($encoding, \mb_list_encodings(), true)) {
        /** @var \GrahamCampbell\ResultType\Result<string, string> */
        return Error::create(\sprintf('Illegal character encoding [%s] specified.', $encoding));
    }
    $converted = $encoding === null ? @\mb_convert_encoding($input, 'UTF-8') : @\mb_convert_encoding($input, 'UTF-8', $encoding);
    if (!is_string($converted)) {
        /** @var \GrahamCampbell\ResultType\Result<string, string> */
        return Error::create(\sprintf('Conversion from encoding [%s] failed.', $encoding ?? 'NULL'));
    }
    /**
     * this is for support UTF-8 with BOM encoding
     * @see https://en.wikipedia.org/wiki/Byte_order_mark
     * @see https://github.com/vlucas/phpdotenv/issues/500
     */
    if (\substr($converted, 0, 3) == "﻿") {
        $converted = \substr($converted, 3);
    }
    /** @var \GrahamCampbell\ResultType\Result<string, string> */
    return Success::create($converted);
}
