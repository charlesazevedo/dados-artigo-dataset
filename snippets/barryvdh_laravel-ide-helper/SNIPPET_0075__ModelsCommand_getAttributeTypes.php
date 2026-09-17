<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0075
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1351-1391
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @psalm-suppress NoValue
 */
protected function getAttributeTypes(Model $model, \ReflectionMethod $reflectionMethod): Collection
{
    /** @var Attribute $attribute */
    $attribute = $reflectionMethod->invoke($model);
    $methods = new Collection();
    if ($attribute->get) {
        $methods['get'] = optional(new \ReflectionFunction($attribute->get))->getReturnType();
    }
    if ($attribute->set) {
        $function = optional(new \ReflectionFunction($attribute->set));
        if ($function->getNumberOfParameters() === 0) {
            $methods['set'] = null;
        } else {
            $methods['set'] = $function->getParameters()[0]->getType();
        }
    }
    return $methods->map(function ($type) {
        if ($type === null) {
            $types = collect([]);
        } elseif ($type instanceof \ReflectionUnionType) {
            $types = collect($type->getTypes())->map(function ($reflectionType) {
                return collect($this->extractReflectionTypes($reflectionType));
            })->flatten();
        } else {
            $types = collect($this->extractReflectionTypes($type));
        }
        if ($type && $type->allowsNull()) {
            $types->push('null');
        }
        return $types->join('|');
    });
}
