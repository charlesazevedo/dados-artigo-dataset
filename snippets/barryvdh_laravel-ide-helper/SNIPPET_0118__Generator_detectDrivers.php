<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0118
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Generator.php
 * Linhas ......: 135-188
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Complex Method, Static Coupling, Empty Block, Type Inconsistency, Duplicate Code, Empty Catch Block
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

protected function detectDrivers()
{
    $defaultUserModel = config('auth.providers.users.model', config('auth.model', 'App\User'));
    $this->interfaces['\Illuminate\Contracts\Auth\Authenticatable'] = $defaultUserModel;
    try {
        if (class_exists('Auth') && is_a('Auth', '\Illuminate\Support\Facades\Auth', true) && app()->bound('auth')) {
            $class = get_class(\Auth::guard());
            $this->extra['Auth'] = [$class];
            $this->interfaces['\Illuminate\Auth\UserProviderInterface'] = $class;
        }
    } catch (\Exception $e) {
    }
    try {
        if (class_exists('DB') && is_a('DB', '\Illuminate\Support\Facades\DB', true)) {
            $class = get_class(\DB::connection());
            $this->extra['DB'] = [$class];
            $this->interfaces['\Illuminate\Database\ConnectionInterface'] = $class;
        }
    } catch (\Exception $e) {
    }
    try {
        if (class_exists('Cache') && is_a('Cache', '\Illuminate\Support\Facades\Cache', true)) {
            $driver = get_class(\Cache::driver());
            $store = get_class(\Cache::getStore());
            $this->extra['Cache'] = [$driver, $store];
            $this->interfaces['\Illuminate\Cache\StoreInterface'] = $store;
        }
    } catch (\Exception $e) {
    }
    try {
        if (class_exists('Queue') && is_a('Queue', '\Illuminate\Support\Facades\Queue', true)) {
            $class = get_class(\Queue::connection());
            $this->extra['Queue'] = [$class];
            $this->interfaces['\Illuminate\Queue\QueueInterface'] = $class;
        }
    } catch (\Exception $e) {
    }
    try {
        if (class_exists('Storage') && is_a('Storage', '\Illuminate\Support\Facades\Storage', true)) {
            $class = get_class(\Storage::disk());
            $this->extra['Storage'] = [$class];
            $this->interfaces['\Illuminate\Contracts\Filesystem\Filesystem'] = $class;
        }
    } catch (\Exception $e) {
    }
}
