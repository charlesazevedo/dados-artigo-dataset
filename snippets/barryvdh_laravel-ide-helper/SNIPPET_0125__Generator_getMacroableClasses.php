<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0125
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 375-398
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Static Coupling, Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get all loaded macroable classes which are not loaded as an alias.
 *
 * @param Collection $aliases
 * @return Collection
 */
protected function getMacroableClasses(Collection $aliases)
{
    return (new Collection(get_declared_classes()))->filter(function ($class) {
        $reflection = new ReflectionClass($class);
        // Filter out internal classes and class aliases
        return !$reflection->isInternal() && $reflection->getName() === $class;
    })->filter(function ($class) {
        $traits = class_uses_recursive($class);
        // Filter only classes with the macroable trait
        return isset($traits[Macroable::class]);
    })->filter(function ($class) use ($aliases) {
        $class = Str::start($class, '\\');
        // Filter out aliases
        return !$aliases->first(function (Alias $alias) use ($class) {
            return $alias->getExtends() === $class;
        });
    });
}
