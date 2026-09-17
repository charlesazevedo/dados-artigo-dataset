<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0079
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/ResolveController.php
 * Linhas ......: 60-78
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Dead Code, Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the html of the resolved URLs.
 *
 * @param \Illuminate\Http\Request $request Laravel request object
 * @return \Illuminate\Http\Response Laravel response object containing the generated output
 */
public function indexAction(\Illuminate\Http\Request $request)
{
    if (($path = $request->route('path', $request->input('path'))) === null) {
        abort(404);
    }
    $context = app('aimeos.context')->get(true);
    foreach (array_reverse(self::$fcn) as $name => $fcn) {
        try {
            return call_user_func_array($fcn->bindTo($this, static::class), [$context, $path]);
        } catch (\Exception $e) {
            if ($e->getCode() !== 404) {
                throw $e;
            }
        }
    }
    abort(404);
}
