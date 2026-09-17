<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0040
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Aimeos.php
 * Linhas ......: 66-80
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Poor Error Reporting, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the version of the Aimeos package
 *
 * @return string Version string
 */
public function getVersion(): string
{
    if (($content = @file_get_contents(base_path('composer.lock'))) !== false && ($content = json_decode($content, true)) !== null && isset($content['packages'])) {
        foreach ((array) $content['packages'] as $item) {
            if ($item['name'] === 'aimeos/aimeos-laravel') {
                return $item['version'];
            }
        }
    }
    return '';
}
