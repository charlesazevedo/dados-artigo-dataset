<?php
/**
 * spatie_laravel-permission:SNIPPET_0121
 *
 * Repositório .: spatie/laravel-permission
 * Arquivo .....: src/Models/Permission.php
 * Linhas ......: 37-45
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function __construct(array $attributes = [])
{
    $attributes['guard_name'] ??= Guard::getDefaultName(static::class);
    parent::__construct($attributes);
    $this->guarded[] = $this->primaryKey;
    $this->table = Config::permissionsTable() ?: parent::getTable();
}
