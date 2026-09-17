<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0087
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1616-1641
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param  string  $type
 * @return string|null
 * @throws \ReflectionException
 */
protected function checkForCustomLaravelCasts(string $type): ?string
{
    if (!class_exists($type) || !interface_exists(CastsAttributes::class)) {
        return $type;
    }
    $reflection = new ReflectionClass($type);
    if (!$reflection->implementsInterface(CastsAttributes::class)) {
        return $type;
    }
    $methodReflection = new \ReflectionMethod($type, 'get');
    $reflectionType = $this->getReturnTypeFromReflection($methodReflection);
    if ($reflectionType === null) {
        $reflectionType = $this->getReturnTypeFromDocBlock($methodReflection);
    }
    if ($reflectionType === 'static' || $reflectionType === '$this') {
        $reflectionType = $type;
    }
    return $reflectionType;
}
