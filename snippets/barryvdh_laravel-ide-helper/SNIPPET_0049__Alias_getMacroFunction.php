<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0049
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 487-498
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Type Inconsistency, Poor Naming
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param $macro_func
 *
 * @return \ReflectionFunctionAbstract
 * @throws \ReflectionException
 */
protected function getMacroFunction($macro_func)
{
    if (is_array($macro_func) && is_callable($macro_func)) {
        return new \ReflectionMethod($macro_func[0], $macro_func[1]);
    }
    if (is_object($macro_func) && is_callable($macro_func) && !$macro_func instanceof Closure) {
        return new \ReflectionMethod($macro_func, '__invoke');
    }
    return new \ReflectionFunction($macro_func);
}
