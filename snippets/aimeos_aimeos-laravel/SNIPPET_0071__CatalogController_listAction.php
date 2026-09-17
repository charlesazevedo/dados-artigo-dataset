<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0071
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/CatalogController.php
 * Linhas ......: 95-115
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Duplicate Code, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the html for the catalog list page.
 *
 * @return \Illuminate\Http\Response Response object with output and headers
 */
public function listAction()
{
    try {
        $params = ['page' => 'page-catalog-list'];
        foreach (app('config')->get('shop.page.catalog-list') as $name) {
            $params['aiheader'][$name] = Shop::get($name)->header();
            $params['aibody'][$name] = Shop::get($name)->body();
        }
        return Response::view(Shop::template('catalog.list'), $params)->header('Cache-Control', 'private, max-age=' . config('shop.cache_maxage', 30));
    } catch (\Exception $e) {
        if ($e->getCode() >= 400 && $e->getCode() < 600) {
            abort($e->getCode());
        }
        throw $e;
    }
}
