<?php
/**
 * spatie_laravel-permission:SNIPPET_0134
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Role.php
 * Linhas ......: 182-202
 * Tipo ........: method
 * Label .......: clean (confiança: low, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Finds a role based on an array of parameters.
 *
 * @return RoleContract|Role|null
 */
protected static function findByParam(array $params = []): ?RoleContract
{
    $query = static::query();
    $registrar = app(PermissionRegistrar::class);
    if ($registrar->teams) {
        $teamsKey = $registrar->teamsKey;
        $query->where(fn($q) => $q->whereNull($teamsKey)->orWhere($teamsKey, $params[$teamsKey] ?? getPermissionsTeamId()));
        unset($params[$teamsKey]);
    }
    foreach ($params as $key => $value) {
        $query->where($key, $value);
    }
    return $query->first();
}
