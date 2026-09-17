<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0086
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1584-1609
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function checkForCastableCasts(string $type, array $params = []): string
{
    if (!class_exists($type) || !interface_exists(Castable::class)) {
        return $type;
    }
    $reflection = new ReflectionClass($type);
    if (!$reflection->implementsInterface(Castable::class)) {
        return $type;
    }
    $cast = call_user_func([$type, 'castUsing'], $params);
    if (is_string($cast) && !is_object($cast)) {
        return $cast;
    }
    $castReflection = new ReflectionObject($cast);
    $methodReflection = $castReflection->getMethod('get');
    return $this->getReturnTypeFromReflection($methodReflection) ?? $this->getReturnTypeFromDocBlock($methodReflection, $reflection) ?? $type;
}
