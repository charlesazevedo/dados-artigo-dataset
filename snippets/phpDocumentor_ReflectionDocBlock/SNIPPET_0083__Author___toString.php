<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0083
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Author.php
 * Linhas ......: 74-85
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns this tag in string form.
 */
public function __toString(): string
{
    if ($this->authorEmail) {
        $authorEmail = '<' . $this->authorEmail . '>';
    } else {
        $authorEmail = '';
    }
    $authorName = $this->authorName;
    return $authorName . ($authorEmail !== '' ? ($authorName !== '' ? ' ' : '') . $authorEmail : '');
}
