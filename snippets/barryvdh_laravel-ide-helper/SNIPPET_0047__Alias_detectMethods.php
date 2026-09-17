<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0047
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 410-464
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Poor Naming, Complex Method, Type Inconsistency, Deep Nesting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get the methods for one or multiple classes.
 *
 */
protected function detectMethods()
{
    foreach ($this->classes as $class) {
        $reflection = new ReflectionClass($class);
        $methods = $reflection->getMethods(\ReflectionMethod::IS_PUBLIC);
        if ($methods) {
            foreach ($methods as $method) {
                if (!isset($this->usedMethods[$method->name])) {
                    // Only add the methods to the output when the root is not the same as the class.
                    // And don't add the __*() methods
                    if ($this->extends !== $class && substr($method->name, 0, 2) !== '__') {
                        $this->methods[] = new Method($method, $reflection, $method->name, $this->interfaces, $this->classAliases, $this->getReturnTypeNormalizers($reflection), $this->getTemplateNames());
                    }
                    $this->usedMethods[$method->name] = true;
                }
            }
        }
        // Check if the class is macroable
        // (Eloquent\Builder is also macroable but doesn't use Macroable trait)
        if ($class === EloquentBuilder::class || in_array(Macroable::class, $reflection->getTraitNames())) {
            $properties = $reflection->getStaticProperties();
            $macros = isset($properties['macros']) ? $properties['macros'] : [];
            foreach ($macros as $macro_name => $macro_func) {
                if (!isset($this->usedMethods[$macro_name])) {
                    try {
                        $method = $this->getMacroFunction($macro_func);
                    } catch (Throwable $e) {
                        // Invalid method, skip
                        continue;
                    }
                    // Add macros
                    $this->methods[] = new Macro($method, $reflection, $macro_name, $this->interfaces, $this->classAliases, $this->getReturnTypeNormalizers($reflection));
                    $this->usedMethods[$macro_name] = true;
                }
            }
        }
    }
}
