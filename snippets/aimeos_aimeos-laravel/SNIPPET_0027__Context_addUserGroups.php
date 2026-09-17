<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0027
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Context.php
 * Linhas ......: 276-305
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Poor Naming, Static Coupling, High Method Complexity (HMC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Adds the user and groups if available
 *
 * @param \Aimeos\MShop\ContextIface $context Context object
 * @return \Aimeos\MShop\ContextIface Modified context object
 */
protected function addUserGroups(\Aimeos\MShop\ContextIface $context): \Aimeos\MShop\ContextIface
{
    $key = collect(config('shop.routes'))->where('prefix', optional(Route::getCurrentRoute())->getPrefix())->keys()->first();
    $gname = data_get(config('shop.guards'), $key, Auth::getDefaultDriver());
    if (($guard = Auth::guard($gname)) && $userid = $guard->id()) {
        $context->setUser(function () use ($context, $userid) {
            try {
                return \Aimeos\MShop::create($context, 'customer')->get($userid, ['group']);
            } catch (\Aimeos\MShop\Exception $e) {
                // avoid errors if user is assigned to another site
                return null;
            }
        });
        $context->setGroups(function () use ($context) {
            return $context->user()?->getGroups() ?? [];
        });
        $context->setEditor($guard->user()?->email ?: \Request::ip());
    } elseif ($ip = \Request::ip()) {
        $context->setEditor($ip);
    }
    return $context;
}
