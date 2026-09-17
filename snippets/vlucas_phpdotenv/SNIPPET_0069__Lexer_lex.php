<?php
/**
 * vlucas_phpdotenv:SNIPPET_0069
 *
 * Repositório .: vlucas/phpdotenv
 * Arquivo .....: src/Parser/Lexer.php
 * Linhas ......: 38-57
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Convert content into a token stream.
 *
 * Multibyte string processing is not needed here, and nether is error
 * handling, for performance reasons.
 *
 * @param string $content
 *
 * @return \Generator<string>
 */
public static function lex(string $content)
{
    static $regex;
    if ($regex === null) {
        $regex = '((' . \implode(')|(', self::PATTERNS) . '))A';
    }
    $offset = 0;
    while (isset($content[$offset])) {
        if (!\preg_match($regex, $content, $matches, 0, $offset)) {
            throw new \Error(\sprintf('Lexer encountered unexpected character [%s].', $content[$offset]));
        }
        $offset += \strlen($matches[0]);
        yield $matches[0];
    }
}
