<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0097
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1885-1892
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param Builder $schema
 * @param string $table
 */
protected function setForeignKeys($schema, $table)
{
    foreach ($schema->getForeignKeys($table) as $foreignKeyConstraint) {
        foreach ($foreignKeyConstraint['columns'] as $columnName) {
            $this->foreignKeyConstraintsColumns[] = $columnName;
        }
    }
}
