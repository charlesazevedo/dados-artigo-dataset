<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0113
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/AbstractPHPStanFactory.php
 * Linhas ......: 106-129
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Solve the issue with the lexer not tokenizing the line correctly
 *
 * This method is a workaround for the lexer that includes newline tokens with spaces. For
 * phpstan this isn't an issue, as it doesn't do a lot of things with the indentation of descriptions.
 * But for us is important to keep the indentation of the descriptions, so we need to fix the lexer output.
 */
private function tokenizeLine(string $tagLine): TokenIterator
{
    // Prefix continuation lines with "* ", which is consumed by the phpstan parser as TOKEN_PHPDOC_EOL.
    $tagLine = str_replace("\n", "\n* ", $tagLine);
    $tokens = $this->lexer->tokenize($tagLine . "\n");
    $fixed = [];
    foreach ($tokens as $token) {
        if ($token[Lexer::TYPE_OFFSET] === Lexer::TOKEN_PHPDOC_EOL) {
            // Strip "* " prefix (and other horizontal whitespace) again so it doesn't and up in the
            // description when we joinUntil() in create().
            $fixed[] = [Lexer::VALUE_OFFSET => trim($token[Lexer::VALUE_OFFSET], "* \t"), Lexer::TYPE_OFFSET => $token[Lexer::TYPE_OFFSET], Lexer::LINE_OFFSET => $token[Lexer::LINE_OFFSET] ?? 0];
            continue;
        }
        $fixed[] = $token;
    }
    return new TokenIterator($fixed);
}
