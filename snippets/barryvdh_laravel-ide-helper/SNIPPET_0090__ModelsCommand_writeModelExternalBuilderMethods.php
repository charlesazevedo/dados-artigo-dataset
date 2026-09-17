<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0090
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1690-1718
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Dead Code, Poor Naming, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function writeModelExternalBuilderMethods(Model $model): void
{
    $fullBuilderClass = '\\' . get_class($model->newModelQuery());
    $newBuilderMethods = get_class_methods($fullBuilderClass);
    $originalBuilderMethods = get_class_methods('\Illuminate\Database\Eloquent\Builder');
    // diff the methods between the new builder and original one
    // and create helpers for the ones that are new
    $newMethodsFromNewBuilder = array_diff($newBuilderMethods, $originalBuilderMethods);
    if (!$newMethodsFromNewBuilder) {
        return;
    }
    // after we have retrieved the builder's methods
    // get the class of the builder based on the FQCN option
    $builderClassBasedOnFQCNOption = $this->getClassNameInDestinationFile($model, get_class($model->newModelQuery()));
    foreach ($newMethodsFromNewBuilder as $builderMethod) {
        $reflection = new \ReflectionMethod($fullBuilderClass, $builderMethod);
        $args = $this->getParameters($reflection);
        $this->setMethod($builderMethod, $builderClassBasedOnFQCNOption . '<static>|' . $this->getClassNameInDestinationFile($model, get_class($model)), $args);
    }
}
