<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0100
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/MetaCommand.php
 * Linhas ......: 188-216
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Register an autoloader the throws exceptions when a class is not found.
 *
 * @return callable
 */
protected function registerClassAutoloadExceptions(): callable
{
    $aliases = array_filter([...$this->getAbstracts(), 'config'], fn($abstract) => !str_contains($abstract, '\\'));
    $autoloader = function ($class) use ($aliases) {
        // ignore aliases as they're meant to be resolved elsewhere
        if (in_array($class, $aliases, true)) {
            return;
        }
        // Don't throw when class existence is being checked via class_exists(),
        // interface_exists(), trait_exists(), or enum_exists(). These functions
        // expect the autoloader to return gracefully when the class doesn't exist.
        // Throwing here would break libraries that use class_exists() to check for
        // optional dependencies (e.g. Doctrine ORM checking for removed classes).
        $existsFunctions = ['class_exists', 'interface_exists', 'trait_exists', 'enum_exists'];
        foreach (debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 3) as $frame) {
            if (isset($frame['function']) && in_array($frame['function'], $existsFunctions, true)) {
                return;
            }
        }
        throw new \ReflectionException("Class '{$class}' not found.");
    };
    spl_autoload_register($autoloader);
    return $autoloader;
}
