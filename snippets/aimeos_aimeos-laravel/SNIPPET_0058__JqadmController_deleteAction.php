<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0058
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/JqadmController.php
 * Linhas ......: 127-140
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Type Inconsistency, Duplicate Code, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Deletes the resource object or a list of resource objects
 *
 * @return string Generated output
 */
public function deleteAction()
{
    if (config('shop.authorize', true)) {
        $this->authorize('admin', [JqadmController::class, config('shop.roles', ['admin', 'editor'])]);
    }
    $cntl = $this->createAdmin();
    if (($html = $cntl->delete()) == '') {
        return $cntl->response();
    }
    return $this->getHtml((string) $html);
}
