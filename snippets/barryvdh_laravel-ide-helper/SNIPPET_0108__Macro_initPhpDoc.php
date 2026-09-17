<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0108
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Macro.php
 * Linhas ......: 42-90
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Null Safety, Complex Method, Long Line, Static Coupling, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param \ReflectionFunctionAbstract $method
 */
protected function initPhpDoc($method)
{
    $this->phpdoc = new DocBlock($method);
    $this->addLocationToPhpDoc();
    // Add macro parameters if they are missed in original docblock
    if (!$this->phpdoc->hasTag('param')) {
        foreach ($method->getParameters() as $parameter) {
            $reflectionType = $parameter->getType();
            $type = $this->concatReflectionTypes($reflectionType);
            /** @psalm-suppress UndefinedClass */
            if ($reflectionType && !$reflectionType instanceof \ReflectionUnionType && $reflectionType->allowsNull()) {
                $type .= '|null';
            }
            $type = $type ?: 'mixed';
            $name = $parameter->isVariadic() ? '...' : '';
            $name .= '$' . $parameter->getName();
            $this->phpdoc->appendTag(Tag::createInstance("@param {$type} {$name}"));
        }
    }
    // Add macro return type if it missed in original docblock
    if ($method->hasReturnType() && !$this->phpdoc->hasTag('return')) {
        $builder = EloquentBuilder::class;
        $return = $method->getReturnType();
        $type = $this->concatReflectionTypes($return);
        if (!$return instanceof \ReflectionUnionType) {
            /** @phpstan-ignore method.notFound */
            $type .= $this->root === "\\{$builder}" && $return->getName() === $builder ? '|static' : '';
            $type .= $return->allowsNull() ? '|null' : '';
        }
        $this->phpdoc->appendTag(Tag::createInstance("@return {$type}"));
    }
    $class = ltrim($this->declaringClassName, '\\');
    if (!$this->phpdoc->hasTag('return') && isset(static::$macroDefaults[$class])) {
        $type = static::$macroDefaults[$class];
        $this->phpdoc->appendTag(Tag::createInstance("@return {$type}"));
    }
}
