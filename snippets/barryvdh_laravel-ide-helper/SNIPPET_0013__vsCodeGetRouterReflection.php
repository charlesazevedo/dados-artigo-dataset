<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0013
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: php-templates/routes.php
 * Linhas ......: 3-24
 * Tipo ........: function
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

function vsCodeGetRouterReflection(Illuminate\Routing\Route $route)
{
    if ($route->getActionName() === 'Closure') {
        return new ReflectionFunction($route->getAction()['uses']);
    }
    if (!str_contains($route->getActionName(), '@')) {
        return new ReflectionClass($route->getActionName());
    }
    try {
        return new ReflectionMethod($route->getControllerClass(), $route->getActionMethod());
    } catch (Throwable $e) {
        $namespace = app(Illuminate\Routing\UrlGenerator::class)->getRootControllerNamespace() ?? app()->getNamespace() . 'Http\Controllers';
        return new ReflectionMethod($namespace . '\\' . ltrim($route->getControllerClass(), '\\'), $route->getActionMethod());
    }
}
