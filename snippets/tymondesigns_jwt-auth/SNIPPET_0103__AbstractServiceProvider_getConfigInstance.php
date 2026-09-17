<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0103
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/AbstractServiceProvider.php
 * Linhas ......: 362-371
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Get an instantiable configuration instance.
 *
 * @param  string  $key
 * @return mixed
 */
protected function getConfigInstance($key)
{
    $instance = $this->config($key);
    if (is_string($instance)) {
        return $this->app->make($instance);
    }
    return $instance;
}
