<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0101
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/helpers.php
 * Linhas ......: 19-31
 * Tipo ........: function
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter, Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Generate the URL to a named route.
 *
 * @param  array|string  $name
 * @param  mixed  $parameters
 * @param  bool  $absolute
 * @return string
 */
function airoute($name, $parameters = [], $absolute = true)
{
    if ($current = Route::current()) {
        $site = config('app.shop_multishop') ? config('shop.mshop.locale.site', 'default') : null;
        $parameters['site'] ??= $current->parameter('site', Request::get('site', $site));
        $parameters['locale'] ??= $current->parameter('locale', Request::get('locale'));
        $parameters['currency'] ??= $current->parameter('currency', Request::get('currency'));
    }
    return app('url')->route($name, array_filter($parameters), $absolute);
}
