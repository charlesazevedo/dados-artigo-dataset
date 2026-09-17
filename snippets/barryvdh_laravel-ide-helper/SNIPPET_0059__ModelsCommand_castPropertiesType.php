<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0059
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 399-510
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Static Coupling, Complex Method, Long Method, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * cast the properties's type from $casts.
 *
 * @param Model $model
 */
public function castPropertiesType($model)
{
    $casts = $model->getCasts();
    foreach ($casts as $name => $type) {
        if (Str::startsWith($type, 'decimal:')) {
            $type = 'decimal';
        } elseif (Str::startsWith($type, 'custom_datetime:')) {
            $type = 'date';
        } elseif (Str::startsWith($type, 'date:')) {
            $type = 'date';
        } elseif (Str::startsWith($type, 'datetime:')) {
            $type = 'date';
        } elseif (Str::startsWith($type, 'immutable_custom_datetime:')) {
            $type = 'immutable_date';
        } elseif (Str::startsWith($type, 'immutable_date:')) {
            $type = 'immutable_date';
        } elseif (Str::startsWith($type, 'immutable_datetime:')) {
            $type = 'immutable_datetime';
        } elseif (Str::startsWith($type, 'encrypted:')) {
            $type = Str::after($type, ':');
        }
        $params = [];
        switch ($type) {
            case 'boolean':
            case 'bool':
                $realType = 'bool';
                break;
            case 'decimal':
                $realType = 'numeric';
                break;
            case 'encrypted':
            case 'string':
            case 'hashed':
                $realType = 'string';
                break;
            case 'array':
            case 'json':
                $realType = 'array<array-key, mixed>';
                break;
            case 'object':
                $realType = 'object';
                break;
            case 'int':
            case 'integer':
            case 'timestamp':
                $realType = 'int';
                break;
            case 'real':
            case 'double':
            case 'float':
                $realType = 'float';
                break;
            case 'date':
            case 'datetime':
                $realType = $this->dateClass;
                break;
            case 'immutable_date':
            case 'immutable_datetime':
                $realType = '\Carbon\CarbonImmutable';
                break;
            case 'collection':
                $realType = '\Illuminate\Support\Collection<array-key, mixed>';
                break;
            case AsArrayObject::class:
                $realType = '\Illuminate\Database\Eloquent\Casts\ArrayObject<array-key, mixed>';
                break;
            default:
                // In case of an optional custom cast parameter , only evaluate
                // the `$type` until the `:`
                $type = strtok($type, ':');
                $realType = class_exists($type) ? '\\' . $type : 'mixed';
                $this->setProperty($name, null, true, true);
                $params = strtok(':');
                $params = $params ? explode(',', $params) : [];
                break;
        }
        if (!isset($this->properties[$name])) {
            continue;
        }
        if ($this->isInboundCast($realType)) {
            continue;
        }
        if (Str::startsWith($type, AsCollection::class)) {
            $realType = $this->getTypeInModel($model, $params[0] ?? null) ?: '\Illuminate\Support\Collection';
            $relatedModel = $this->getTypeInModel($model, $params[1] ?? null);
            if ($relatedModel) {
                $realType = $this->getCollectionTypeHint($realType, $relatedModel);
            }
        }
        if (Str::startsWith($type, AsEnumCollection::class)) {
            $realType = '\Illuminate\Support\Collection';
            $relatedModel = $this->getTypeInModel($model, $params[0] ?? null);
            if ($relatedModel) {
                $realType = $this->getCollectionTypeHint($realType, $relatedModel);
            }
        }
        $realType = $this->checkForCastableCasts($realType, $params);
        $realType = $this->checkForCustomLaravelCasts($realType);
        $realType = $this->getTypeOverride($realType);
        $realType = $this->getTypeInModel($model, $realType);
        $realType = $this->applyNullability($realType, isset($this->nullableColumns[$name]));
        $this->properties[$name]['type'] = $realType;
    }
}
