<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0040
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 244-273
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Detect class returned by ::fake()
 */
protected function detectFake()
{
    $facade = $this->facade;
    if (!is_subclass_of($facade, Facade::class)) {
        return;
    }
    if (!method_exists($facade, 'fake')) {
        return;
    }
    $reflection = new \ReflectionMethod($facade, 'fake');
    if ($reflection->getNumberOfRequiredParameters() > 0) {
        return;
    }
    $real = $facade::getFacadeRoot();
    try {
        $facade::fake();
        $fake = $facade::getFacadeRoot();
        if ($fake !== $real) {
            $this->addClass(get_class($fake));
        }
    } finally {
        $facade::swap($real);
    }
}
