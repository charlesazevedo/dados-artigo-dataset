<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0023
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Shop.php
 * Linhas ......: 79-83
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** Returns the view template for the given name
 *
 * @param string $name View name, e.g. "account.index"
 * @return string Template name, e.g. "shop::account.indx"
 */
public function template(string $name): string
{
    $theme = $this->context->locale()->getSiteItem()->getTheme();
    return \Illuminate\Support\Facades\View::exists($theme . '::' . $name) ? $theme . '::' . $name : 'shop::' . $name;
}
