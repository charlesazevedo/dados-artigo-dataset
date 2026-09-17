<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0082
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Author.php
 * Linhas ......: 41-49
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Initializes this tag with the author name and e-mail.
 */
public function __construct(string $authorName, string $authorEmail)
{
    if ($authorEmail && !filter_var($authorEmail, FILTER_VALIDATE_EMAIL)) {
        throw new InvalidArgumentException('The author tag does not have a valid e-mail address');
    }
    $this->authorName = $authorName;
    $this->authorEmail = $authorEmail;
}
