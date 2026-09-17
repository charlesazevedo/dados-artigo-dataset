<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0080
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/ResolveController.php
 * Linhas ......: 88-109
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the category page if the give path can be resolved to a category.
 *
 * @param \Aimeos\MShop\ContextIface $context Context object
 * @param string $path URL path to resolve
 * @return Response Response object
 */
protected function catalog(\Aimeos\MShop\ContextIface $context, string $path): ?\Illuminate\Http\Response
{
    $item = \Aimeos\Controller\Frontend::create($context, 'catalog')->resolve($path);
    $view = Shop::view();
    $params = (Route::current() ? Route::current()->parameters() : []) + Request::all();
    $params += ['path' => $path, 'f_name' => $path, 'f_catid' => $item->getId(), 'page' => 'page-catalog-tree'];
    $helper = new \Aimeos\Base\View\Helper\Param\Standard($view, $params);
    $view->addHelper('param', $helper);
    foreach (app('config')->get('shop.page.catalog-tree') as $name) {
        $client = Shop::get($name);
        $params['aiheader'][$name] = $client->header();
        $params['aibody'][$name] = $client->body();
    }
    return Response::view(Shop::template('catalog.tree'), $params)->header('Cache-Control', 'private, max-age=' . config('shop.cache_maxage', 30));
}
