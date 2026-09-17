<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0070
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/CatalogController.php
 * Linhas ......: 75-87
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Duplicate Code, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the html for the catalog home page.
 *
 * @return \Illuminate\Http\Response Response object with output and headers
 */
public function homeAction()
{
    $params = ['page' => 'page-catalog-home'];
    foreach (app('config')->get('shop.page.catalog-home') as $name) {
        $params['aiheader'][$name] = Shop::get($name)->header();
        $params['aibody'][$name] = Shop::get($name)->body();
    }
    return Response::view(Shop::template('catalog.home'), $params)->header('Cache-Control', 'private, max-age=' . config('shop.cache_maxage', 30));
}
