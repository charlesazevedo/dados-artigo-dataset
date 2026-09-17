<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0079
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1451-1474
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Other, Dead Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function getDocBlockContext(\Reflector $reflector): Context
{
    if ($reflector instanceof \ReflectionMethod) {
        $key = $reflector->getDeclaringClass()->getName();
    } elseif ($reflector instanceof ReflectionClass) {
        $key = $reflector->getName();
    } else {
        $phpDocContext = (new ContextFactory())->createFromReflector($reflector);
        return new Context($phpDocContext->getNamespace(), $phpDocContext->getNamespaceAliases());
    }
    if (!isset($this->contextCache[$key])) {
        $phpDocContext = (new ContextFactory())->createFromReflector($reflector);
        $this->contextCache[$key] = new Context($phpDocContext->getNamespace(), $phpDocContext->getNamespaceAliases());
    }
    return $this->contextCache[$key];
}
