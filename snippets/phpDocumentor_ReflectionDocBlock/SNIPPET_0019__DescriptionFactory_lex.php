<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0019
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/DescriptionFactory.php
 * Linhas ......: 92-131
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Strips the contents from superfluous whitespace and splits the description into a series of tokens.
 *
 * @return string[] A series of tokens of which the description text is composed.
 */
private function lex(string $contents): array
{
    $contents = $this->removeSuperfluousStartingWhitespace($contents);
    // performance optimalization; if there is no inline tag, don't bother splitting it up.
    if (strpos($contents, '{@') === false) {
        return [$contents];
    }
    return Utils::pregSplit('/\{
                # "{@}" and "{@*}" are not a valid inline tags. This ensures that we do not treat them as one, but treat
                # them literally.
                (?!(?:@\}|@\*\}) )
                # We want to capture the whole tag line, but without the inline tag delimiters.
                (\@
                    # Match everything up to the next delimiter.
                    [^{}]*
                    # Nested inline tag content should not be captured, or it will appear in the result separately.
                    (?:
                        # Match nested inline tags.
                        (?:
                            # Because we did not catch the tag delimiters earlier, we must be explicit with them here.
                            # Notice that this also matches "{}", as a way to later introduce it as an escape sequence.
                            \{(?1)?\}
                            |
                            # Make sure we match hanging "{".
                            \{
                        )
                        # Match content after the nested inline tag.
                        [^{}]*
                    )* # If there are more inline tags, match them as well. We use "*" since there may not be any
                       # nested inline tags.
                )
            \}/Sux', $contents, 0, PREG_SPLIT_DELIM_CAPTURE);
}
