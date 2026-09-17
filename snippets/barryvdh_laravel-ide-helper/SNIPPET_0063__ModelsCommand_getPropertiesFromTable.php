<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0063
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 580-642
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Dead Code, Complex Method, Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Load the properties from the database table.
 *
 * @param Model $model
 *
 */
public function getPropertiesFromTable($model)
{
    $table = $model->getTable();
    $schema = $model->getConnection()->getSchemaBuilder();
    $columns = $schema->getColumns($table);
    $driverName = $model->getConnection()->getDriverName();
    if (!$columns) {
        return;
    }
    $this->setForeignKeys($schema, $table);
    foreach ($columns as $column) {
        $name = $column['name'];
        if (in_array($name, $model->getDates())) {
            $type = $this->dateClass;
        } else {
            // Match types to php equivalent
            $type = match ($column['type_name']) {
                'tinyint', 'bit', 'integer', 'int', 'int4', 'smallint', 'int2', 'mediumint', 'bigint', 'int8' => 'int',
                'boolean', 'bool' => 'bool',
                'float', 'real', 'float4', 'double', 'float8' => 'float',
                'decimal', 'numeric' => 'numeric',
                default => 'string',
            };
        }
        if ($column['nullable']) {
            $this->nullableColumns[$name] = true;
        }
        $this->setProperty($name, $this->getTypeInModel($model, $type), true, true, $column['comment'], $column['nullable']);
        if ($this->write_model_magic_where) {
            $builderClass = $this->write_model_external_builder_methods ? get_class($model->newModelQuery()) : '\Illuminate\Database\Eloquent\Builder';
            $this->setMethod(Str::camel('where_' . $name), $this->getClassNameInDestinationFile($model, $builderClass) . '<static>|' . $this->getClassNameInDestinationFile($model, get_class($model)), ['$value']);
        }
    }
}
