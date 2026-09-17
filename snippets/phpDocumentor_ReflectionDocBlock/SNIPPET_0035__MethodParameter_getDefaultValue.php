<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0035
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/MethodParameter.php
 * Linhas ......: 70-77
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getDefaultValue(): ?string
{
    if ($this->defaultValue === self::NO_DEFAULT_VALUE) {
        return null;
    }
    return (new MethodParameterFactory())->format($this->defaultValue);
}
