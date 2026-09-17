<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0049
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/PageController.php
 * Linhas ......: 20-44
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Aimeos controller for support page request.
 */
class PageController extends Controller
{
    /**
     * Returns the html for the content pages.
     *
     * @return \Psr\Http\Message\ResponseInterface Response object containing the generated output
     */
    public function indexAction()
    {
        $params = ['page' => 'page-index'];
        foreach (app('config')->get('shop.page.cms', ['cms/page', 'catalog/tree', 'basket/mini']) as $name) {
            $params['aiheader'][$name] = Shop::get($name)->header();
            $params['aibody'][$name] = Shop::get($name)->body();
        }
        if (empty($params['aibody']['cms/page'])) {
            abort(404);
        }
        return Response::view(Shop::template('page.index'), $params)->header('Cache-Control', 'private, max-age=10');
    }
}
