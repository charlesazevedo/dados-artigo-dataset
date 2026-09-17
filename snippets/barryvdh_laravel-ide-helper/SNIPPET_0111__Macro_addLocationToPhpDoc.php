<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0111
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Macro.php
 * Linhas ......: 136-159
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Static Coupling, Type Inconsistency, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function addLocationToPhpDoc()
{
    if ($this->method->name === '__invoke') {
        $enclosingClass = $this->method->getDeclaringClass();
    } else {
        $enclosingClass = $this->method->getClosureScopeClass();
    }
    if (!$enclosingClass) {
        return;
    }
    /** @var \ReflectionMethod $enclosingMethod */
    $enclosingMethod = Collection::make($enclosingClass->getMethods())->first(function (\ReflectionMethod $method) {
        return $method->getStartLine() <= $this->method->getStartLine() && $method->getEndLine() >= $this->method->getEndLine();
    });
    if ($enclosingMethod) {
        $this->phpdoc->appendTag(Tag::createInstance('@see \\' . $enclosingClass->getName() . '::' . $enclosingMethod->getName() . '()'));
    }
}
