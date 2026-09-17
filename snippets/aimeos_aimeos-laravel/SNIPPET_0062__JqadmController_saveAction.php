<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0062
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/JqadmController.php
 * Linhas ......: 211-224
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency, Duplicate Code, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Saves a new resource object
 *
 * @return string Generated output
 */
public function saveAction()
{
    if (config('shop.authorize', true)) {
        $this->authorize('admin', [JqadmController::class, config('shop.roles', ['admin', 'editor'])]);
    }
    $cntl = $this->createAdmin();
    if (($html = $cntl->save()) == '') {
        return $cntl->response();
    }
    return $this->getHtml((string) $html);
}
