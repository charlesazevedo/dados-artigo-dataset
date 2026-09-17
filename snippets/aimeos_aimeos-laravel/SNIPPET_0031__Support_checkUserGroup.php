<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0031
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Support.php
 * Linhas ......: 56-86
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Checks if the user is in the specified group and associatied to the site
 *
 * @param \Illuminate\Foundation\Auth\User $user Authenticated user
 * @param string|array $groupcodes Unique user/customer group codes that are allowed
 * @return bool True if user is part of the group, false if not
 */
public function checkUserGroup(\Illuminate\Foundation\Auth\User $user, $groupcodes): bool
{
    $groups = is_array($groupcodes) ? implode(',', $groupcodes) : $groupcodes;
    if (isset($this->access[$user->id][$groups])) {
        return $this->access[$user->id][$groups];
    }
    $this->access[$user->id][$groups] = false;
    $context = $this->context->get(false);
    $siteid = current(array_reverse(explode('.', trim($user->siteid, '.'))));
    if ($siteid) {
        $site = \Aimeos\MShop::create($context, 'locale/site')->get($siteid)->getCode();
    } else {
        $site = config('shop.mshop.locale.site', 'default');
    }
    $site = Route::current() ? Route::input('site', Request::get('site', $site)) : $site;
    $context->setLocale($this->locale->getBackend($context, $site));
    foreach (array_reverse($context->locale()->getSitePath()) as $siteid) {
        if ($user->siteid === '' || $user->siteid === $siteid) {
            $this->access[$user->id][$groups] = $this->checkGroups($context, $user->id, $groupcodes);
        }
    }
    return $this->access[$user->id][$groups];
}
