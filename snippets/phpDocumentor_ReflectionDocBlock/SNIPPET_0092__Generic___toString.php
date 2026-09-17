<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0092
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Generic.php
 * Linhas ......: 66-75
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the tag as a serialized string
 */
public function __toString(): string
{
    if ($this->description) {
        $description = $this->description->render();
    } else {
        $description = '';
    }
    return $description;
}
