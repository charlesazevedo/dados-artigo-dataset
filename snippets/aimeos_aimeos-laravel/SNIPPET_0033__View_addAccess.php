<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0033
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/View.php
 * Linhas ......: 92-111
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Other, Long Line, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the "access" helper to the view object
 *
 * @param \Aimeos\Base\View\Iface $view View object
 * @param \Aimeos\MShop\ContextIface $context Context object
 * @return \Aimeos\Base\View\Iface Modified view object
 */
protected function addAccess(\Aimeos\Base\View\Iface $view, \Aimeos\MShop\ContextIface $context): \Aimeos\Base\View\Iface
{
    if ($this->config->get('shop.accessControl', true) === false || ($user = \Illuminate\Support\Facades\Auth::user()) !== null && $user->superuser) {
        $helper = new \Aimeos\Base\View\Helper\Access\All($view);
    } else {
        $helper = new \Aimeos\Base\View\Helper\Access\Standard($view, function () use ($context) {
            $manager = \Aimeos\MShop::create($context, 'group');
            $filter = $manager->filter(true)->add('group.id', '==', $context->groups());
            return $manager->search($filter)->col('group.code')->all();
        });
    }
    $view->addHelper('access', $helper);
    return $view;
}
