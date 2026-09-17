<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0074
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/CatalogController.php
 * Linhas ......: 164-177
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Duplicate Code, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the view for the XHR response with the product information for the search suggestion.
 *
 * @return \Illuminate\Http\Response Response object with output and headers
 */
public function suggestAction()
{
    $params = ['page' => 'page-catalog-suggest'];
    foreach (app('config')->get('shop.page.catalog-suggest') as $name) {
        $params['aiheader'][$name] = Shop::get($name)->header();
        $params['aibody'][$name] = Shop::get($name)->body();
    }
    return Response::view(Shop::template('catalog.suggest'), $params)->header('Cache-Control', 'private, max-age=' . config('shop.cache_maxage', 30))->header('Content-Type', 'application/json');
}
