<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0089
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1656-1673
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Dead Code, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getClassNameInDestinationFile(object $model, string $className): string
{
    $reflection = $model instanceof ReflectionClass ? $model : new ReflectionObject($model);
    $className = trim($className, '\\');
    $writingToExternalFile = !$this->write || $this->write_mixin;
    $classIsNotInExternalFile = $reflection->getName() !== $className;
    $forceFQCN = $this->laravel['config']->get('ide-helper.force_fqn', false);
    if ($writingToExternalFile && $classIsNotInExternalFile || $forceFQCN) {
        return '\\' . $className;
    }
    $usedClassNames = $this->getUsedClassNames($reflection);
    return $usedClassNames[$className] ?? '\\' . $className;
}
