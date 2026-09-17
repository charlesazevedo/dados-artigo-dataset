<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0033
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Template.php
 * Linhas ......: 72-84
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __toString(): string
{
    $bound = $this->bound !== null ? ' of ' . $this->bound : '';
    $default = $this->default !== null ? ' = ' . $this->default : '';
    if ($this->description) {
        $description = $this->description->render();
    } else {
        $description = '';
    }
    return $this->templateName . $bound . $default . ($description !== '' ? ' ' . $description : '');
}
