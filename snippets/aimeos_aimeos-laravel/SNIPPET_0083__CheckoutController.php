<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0083
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/CheckoutController.php
 * Linhas ......: 19-79
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Duplicate Code, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Aimeos controller for checkout related functionality.
 */
class CheckoutController extends Controller
{
    /**
     * Returns the html for the checkout confirmation page.
     *
     * @return \Illuminate\Http\Response Response object with output and headers
     */
    public function confirmAction()
    {
        $params = ['page' => 'page-checkout-confirm'];
        foreach (app('config')->get('shop.page.checkout-confirm') as $name) {
            $params['aiheader'][$name] = Shop::get($name)->header();
            $params['aibody'][$name] = Shop::get($name)->body();
        }
        return Response::view(Shop::template('checkout.confirm'), $params)->header('Cache-Control', 'no-store, max-age=0');
    }
    /**
     * Returns the html for the standard checkout page.
     *
     * @return \Illuminate\Http\Response Response object with output and headers
     */
    public function indexAction()
    {
        $params = ['page' => 'page-checkout-index'];
        foreach (app('config')->get('shop.page.checkout-index') as $name) {
            $params['aiheader'][$name] = Shop::get($name)->header();
            $params['aibody'][$name] = Shop::get($name)->body();
        }
        return Response::view(Shop::template('checkout.index'), $params)->header('Cache-Control', 'no-store, max-age=0');
    }
    /**
     * Returns the view for the order update page.
     *
     * @return \Illuminate\Http\Response Response object with output and headers
     */
    public function updateAction()
    {
        $params = ['page' => 'page-checkout-update'];
        foreach (app('config')->get('shop.page.checkout-update') as $name) {
            $params['aiheader'][$name] = Shop::get($name)->header();
            $params['aibody'][$name] = Shop::get($name)->body();
        }
        return Response::view(Shop::template('checkout.update'), $params)->header('Cache-Control', 'no-store, max-age=0');
    }
}
