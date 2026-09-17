<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0121
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 244-260
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency, Null Safety
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getFullyQualifiedClassNameInFile(string $path)
{
    $contents = file_get_contents($path);
    // Match namespace
    preg_match('/namespace\s+([^;]+);/', $contents, $namespaceMatch);
    $namespace = isset($namespaceMatch[1]) ? $namespaceMatch[1] : '';
    // Match class name
    preg_match('/class\s+([a-zA-Z0-9_]+)/', $contents, $classMatch);
    $className = isset($classMatch[1]) ? $classMatch[1] : '';
    // Combine namespace and class name
    if ($namespace && $className) {
        return $namespace . '\\' . $className;
    }
}
