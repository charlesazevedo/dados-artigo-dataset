<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0041
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/PropertyWrite.php
 * Linhas ......: 48-67
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Duplicate Code, Unnecessary Else
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns a string representation for this tag.
 */
public function __toString(): string
{
    if ($this->description) {
        $description = $this->description->render();
    } else {
        $description = '';
    }
    if ($this->variableName) {
        $variableName = '$' . $this->variableName;
    } else {
        $variableName = '';
    }
    $type = (string) $this->type;
    return $type . ($variableName !== '' ? ($type !== '' ? ' ' : '') . $variableName : '') . ($description !== '' ? ($type !== '' || $variableName !== '' ? ' ' : '') . $description : '');
}
