<?php
/**
 * spatie_laravel-permission:SNIPPET_0114
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/PermissionRegistrar.php
 * Linhas ......: 398-417
 * Tipo ........: method
 * Label .......: smelly (confiança: low, origem: manual)
 * Smells ......: Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public static function isUid(mixed $value): bool
{
    if (!is_string($value) || empty(trim($value))) {
        return false;
    }
    // check if is UUID/GUID
    $uid = preg_match('/^[\da-f]{8}-[\da-f]{4}-[\da-f]{4}-[\da-f]{4}-[\da-f]{12}$/iD', $value) > 0;
    if ($uid) {
        return true;
    }
    // check if is ULID
    $ulid = strlen($value) === 26 && strspn($value, '0123456789ABCDEFGHJKMNPQRSTVWXYZabcdefghjkmnpqrstvwxyz') === 26 && $value[0] <= '7';
    if ($ulid) {
        return true;
    }
    return false;
}
