<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0064
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/JqadmController.php
 * Linhas ......: 287-299
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Code Security Guidelines, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the generated HTML code
 *
 * @param string $content Content from admin client
 * @return \Illuminate\Contracts\View\View View for rendering the output
 */
protected function getHtml(string $content)
{
    $site = Route::input('site', Request::get('site', config('shop.mshop.locale.site', 'default')));
    $lang = Request::get('locale', config('app.locale', 'en'));
    return View::make('shop::jqadm.index', ['content' => $content, 'site' => $site, 'locale' => $lang, 'localeDir' => in_array($lang, ['ar', 'az', 'dv', 'fa', 'he', 'ku', 'ur']) ? 'rtl' : 'ltr', 'theme' => ($_COOKIE['aimeos_backend_theme'] ?? '') == 'dark' ? 'dark' : 'light']);
}
