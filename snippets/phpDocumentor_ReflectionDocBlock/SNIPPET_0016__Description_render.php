<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0016
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Description.php
 * Linhas ......: 93-109
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Renders this description as a string where the provided formatter will format the tags in the expected string
 * format.
 */
public function render(?Formatter $formatter = null): string
{
    if ($this->tags === []) {
        return vsprintf($this->bodyTemplate, []);
    }
    if ($formatter === null) {
        $formatter = new PassthroughFormatter();
    }
    $tags = [];
    foreach ($this->tags as $tag) {
        $tags[] = '{' . $formatter->format($tag) . '}';
    }
    return vsprintf($this->bodyTemplate, $tags);
}
