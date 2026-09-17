<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0044
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/ShopServiceProvider.php
 * Linhas ......: 34-55
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Bootstrap the application events.
 *
 * @return void
 */
public function boot()
{
    $this->loadViewsFrom(dirname(__DIR__) . '/views', 'shop');
    $this->loadRoutesFrom(dirname(__DIR__) . '/routes/aimeos.php');
    $this->publishes([dirname(__DIR__) . '/config/shop.php' => config_path('shop.php')], 'config');
    $this->publishes([dirname(__DIR__) . '/public' => public_path('vendor/shop')], 'public');
    $class = '\Composer\InstalledVersions';
    if (class_exists($class) && method_exists($class, 'getInstalledPackagesByType')) {
        foreach (\Composer\InstalledVersions::getInstalledPackagesByType('aimeos-extension') as $package) {
            $path = realpath(\Composer\InstalledVersions::getInstallPath($package));
            if (file_exists($path . '/themes/client/html')) {
                $this->publishes([$path . '/themes/client/html' => public_path('vendor/shop/themes')], 'public');
            }
        }
    }
}
