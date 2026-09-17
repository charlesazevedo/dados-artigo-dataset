<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0054
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/JqadmController.php
 * Linhas ......: 30-56
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Null Safety, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the JS file content
 *
 * @return \Illuminate\Http\Response Response object containing the generated output
 */
public function fileAction()
{
    if (config('shop.authorize', true)) {
        $this->authorize('admin', [JqadmController::class, config('shop.roles', ['admin', 'editor'])]);
    }
    $files = [];
    $aimeos = app('aimeos')->get();
    $name = Route::input('name', Request::get('name'));
    foreach ($aimeos->getCustomPaths('admin/jqadm') as $base => $paths) {
        foreach ($paths as $path) {
            $files[] = $base . '/' . $path;
        }
    }
    $response = response(\Aimeos\Admin\JQAdm\Bundle::get($files, $name));
    if (str_ends_with($name, 'js')) {
        $response->header('Content-Type', 'application/javascript');
    } elseif (str_ends_with($name, 'css')) {
        $response->header('Content-Type', 'text/css');
    }
    return $response->header('Cache-Control', 'public, max-age=3600');
}
