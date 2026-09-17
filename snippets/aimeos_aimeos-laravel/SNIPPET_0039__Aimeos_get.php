<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0039
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Base/Aimeos.php
 * Linhas ......: 43-58
 * Tipo ........: method
 * Label .......: clean (confiança: medium, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the Aimeos object.
 *
 * @return \Aimeos\Bootstrap Aimeos bootstrap object
 */
public function get(): \Aimeos\Bootstrap
{
    if ($this->object === null) {
        $dir = base_path('ext');
        if (!is_dir($dir)) {
            $dir = dirname(__DIR__, 4) . DIRECTORY_SEPARATOR . 'ext';
        }
        $extDirs = (array) $this->config->get('shop.extdir', $dir);
        $this->object = new \Aimeos\Bootstrap($extDirs, false);
    }
    return $this->object;
}
