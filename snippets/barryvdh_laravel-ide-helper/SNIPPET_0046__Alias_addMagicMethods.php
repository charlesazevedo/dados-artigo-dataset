<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0046
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 379-404
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency, Unconditional If (Useless Condition)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Add magic methods, as defined in the configuration files
 */
protected function addMagicMethods()
{
    foreach ($this->magicMethods as $magic => $real) {
        [$className, $name] = explode('::', $real);
        if (!class_exists($className) && !interface_exists($className) || !method_exists($className, $name)) {
            continue;
        }
        $method = new \ReflectionMethod($className, $name);
        $class = new ReflectionClass($className);
        if (!isset($this->usedMethods[$magic])) {
            if ($class !== $this->root) {
                $this->methods[] = new Method($method, $class, $magic, $this->interfaces, $this->classAliases, $this->getReturnTypeNormalizers($class), $this->getTemplateNames());
            }
            $this->usedMethods[$magic] = true;
        }
    }
}
