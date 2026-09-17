<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0101
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/LaravelServiceProvider.php
 * Linhas ......: 60-69
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Alias the middleware.
 *
 * @return void
 */
protected function aliasMiddleware()
{
    $router = $this->app['router'];
    $method = method_exists($router, 'aliasMiddleware') ? 'aliasMiddleware' : 'middleware';
    foreach ($this->middlewareAliases as $alias => $middleware) {
        $router->{$method}($alias, $middleware);
    }
}
