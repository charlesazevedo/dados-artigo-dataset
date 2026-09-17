<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0029
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 381-402
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Type Inconsistency, Long Line, Unconditional If (Useless Condition)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param \ReflectionMethod $reflectionMethod
 * @return DocBlock
 */
protected function getInheritDoc($reflectionMethod)
{
    $parentClass = $reflectionMethod->getDeclaringClass()->getParentClass();
    //Get either a parent or the interface
    if ($parentClass) {
        $method = $parentClass->getMethod($reflectionMethod->getName());
    } else {
        $method = $reflectionMethod->getPrototype();
    }
    if ($method) {
        $namespace = $method->getDeclaringClass()->getNamespaceName();
        $phpdoc = new DocBlock($method, new Context($namespace, $this->classAliases, generics: $this->templateNames));
        if (strpos($phpdoc->getText(), '{@inheritdoc}') !== false) {
            //Not at the end yet, try another parent/interface..
            return $this->getInheritDoc($method);
        }
        return $phpdoc;
    }
}
