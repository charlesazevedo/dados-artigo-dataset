<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0088
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1643-1654
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getTypeInModel(object $model, ?string $type): ?string
{
    if ($type === null) {
        return null;
    }
    if (class_exists($type)) {
        $type = $this->getClassNameInDestinationFile($model, $type);
    }
    return $type;
}
