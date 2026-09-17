<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0077
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Example.php
 * Linhas ......: 67-81
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function getContent(): string
{
    if ($this->content === null || $this->content === '') {
        $filePath = $this->filePath;
        if ($this->isURI) {
            $filePath = $this->isUriRelative($this->filePath) ? str_replace('%2F', '/', rawurlencode($this->filePath)) : $this->filePath;
        }
        return trim($filePath);
    }
    return $this->content;
}
