<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0091
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1720-1800
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Other, Dead Code, Complex Method
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getParamType(\ReflectionMethod $method, \ReflectionParameter $parameter): ?string
{
    if ($paramType = $parameter->getType()) {
        $types = $this->extractReflectionTypes($paramType);
        $type = implode('|', $types);
        if ($paramType->allowsNull()) {
            // Use ?Type syntax only for single named types, not for intersection types
            if (count($types) == 1 && !str_starts_with($type, '(')) {
                $type = '?' . $type;
            } else {
                $type .= '|null';
            }
        }
        return $type;
    }
    $docComment = $method->getDocComment();
    if (!$docComment) {
        return null;
    }
    preg_match('/@param ((?:(?:[\w?|\\\\<>])+(?:\[])?)+)/', $docComment, $matches);
    $type = $matches[1] ?? '';
    if (strpos($type, '|') !== false) {
        $types = explode('|', $type);
        // if we have more than 2 types
        // we return null as we cannot use unions in php yet
        if (count($types) > 2) {
            return null;
        }
        $hasNull = false;
        foreach ($types as $currentType) {
            if ($currentType === 'null') {
                $hasNull = true;
                continue;
            }
            // if we didn't find null assign the current type to the type we want
            $type = $currentType;
        }
        // if we haven't found null type set
        // we return null as we cannot use unions with different types yet
        if (!$hasNull) {
            return null;
        }
        $type = '?' . $type;
    }
    // convert to proper type hint types in php
    $type = str_replace(['boolean', 'integer'], ['bool', 'int'], $type);
    $allowedTypes = ['int', 'bool', 'string', 'float'];
    // we replace the ? with an empty string so we can check the actual type
    if (!in_array(str_replace('?', '', $type), $allowedTypes)) {
        return null;
    }
    // if we have a match on index 1
    // then we have found the type of the variable if not we return null
    return $type;
}
