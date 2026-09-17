<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0100
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Providers/LaravelServiceProvider.php
 * Linhas ......: 42-53
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * {@inheritdoc}
 */
protected function registerStorageProvider()
{
    $this->app->singleton('tymon.jwt.provider.storage', function () {
        $instance = $this->getConfigInstance('providers.storage');
        if (method_exists($instance, 'setLaravelVersion')) {
            $instance->setLaravelVersion($this->app->version());
        }
        return $instance;
    });
}
