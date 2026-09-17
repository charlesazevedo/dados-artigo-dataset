<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0009
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: tests/unit/PregSplitTest.php
 * Linhas ......: 19-26
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function tearDown(): void
{
    if ($this->errorHandler === null) {
        return;
    }
    set_error_handler($this->errorHandler, E_WARNING);
}
