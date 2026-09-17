<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0035
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/View.php
 * Linhas ......: 179-186
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the "param" helper to the view object
 *
 * @param \Aimeos\Base\View\Iface $view View object
 * @return \Aimeos\Base\View\Iface Modified view object
 */
protected function addParam(\Aimeos\Base\View\Iface $view): \Aimeos\Base\View\Iface
{
    $params = (Route::current() ? Route::current()->parameters() : array()) + Request::all();
    $helper = new \Aimeos\Base\View\Helper\Param\Standard($view, $params);
    $view->addHelper('param', $helper);
    return $view;
}
