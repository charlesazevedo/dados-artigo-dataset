<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0064
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 647-908
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Unnecessary Else, Deep Nesting, Poor Naming, Dead Code, Static Coupling, Complex Method, Long Line, Long Method, Other, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param Model $model
 */
public function getPropertiesFromMethods($model)
{
    $reflectionClass = new ReflectionClass($model);
    $reflections = $reflectionClass->getMethods();
    if ($reflections) {
        // Filter out private methods because they can't be used to generate magic properties and HasAttributes'
        // methods that resemble mutators but aren't.
        $reflections = array_filter($reflections, function (\ReflectionMethod $methodReflection) {
            return !$methodReflection->isPrivate() && !($methodReflection->getDeclaringClass()->getName() === Model::class && ($methodReflection->getName() === 'setClassCastableAttribute' || $methodReflection->getName() === 'setEnumCastableAttribute'));
        });
        // https://github.com/barryvdh/laravel-ide-helper/issues/1664
        $reflections = array_filter($reflections, function (\ReflectionMethod $methodReflection) {
            return !($methodReflection->getName() === 'getUseFactoryAttribute');
        });
        sort($reflections);
        foreach ($reflections as $reflection) {
            $type = $this->getReturnTypeFromReflection($reflection);
            $isAttribute = is_a($type, '\Illuminate\Database\Eloquent\Casts\Attribute', true);
            $method = $reflection->getName();
            if (Str::startsWith($method, 'get') && Str::endsWith($method, 'Attribute') && $method !== 'getAttribute') {
                //Magic get<name>Attribute
                $name = Str::snake(substr($method, 3, -9));
                if (!empty($name)) {
                    $type = $this->getReturnType($reflection);
                    $type = $this->getTypeInModel($model, $type);
                    $comment = $this->getCommentFromDocBlock($reflection);
                    $this->setProperty($name, $type, true, null, $comment);
                }
            } elseif ($isAttribute) {
                $types = $this->getAttributeTypes($model, $reflection);
                $type = $this->getTypeInModel($model, $types->get('get') ?: $types->get('set')) ?: null;
                $this->setProperty(Str::snake($method), $type, $types->has('get') ?: null, $types->has('set') ?: null, $this->getCommentFromDocBlock($reflection));
            } elseif (Str::startsWith($method, 'set') && Str::endsWith($method, 'Attribute') && $method !== 'setAttribute') {
                //Magic set<name>Attribute
                $name = Str::snake(substr($method, 3, -9));
                if (!empty($name)) {
                    $comment = $this->getCommentFromDocBlock($reflection);
                    $this->setProperty($name, null, null, true, $comment);
                }
            } elseif (!empty($reflection->getAttributes('Illuminate\Database\Eloquent\Attributes\Scope')) || Str::startsWith($method, 'scope') && $method !== 'scopeQuery' && $method !== 'scope' && $method !== 'scopes') {
                $scopeUsingAttribute = !empty($reflection->getAttributes('Illuminate\Database\Eloquent\Attributes\Scope'));
                //Magic scope<name>Attribute
                $name = $scopeUsingAttribute ? $method : Str::camel(substr($method, 5));
                if (!empty($name)) {
                    $comment = $this->getCommentFromDocBlock($reflection);
                    $args = $this->getParameters($reflection);
                    //Remove the first ($query) argument
                    array_shift($args);
                    $builder = $this->getClassNameInDestinationFile($reflection->getDeclaringClass(), get_class($model->newModelQuery()));
                    $modelName = $this->getClassNameInDestinationFile(new ReflectionClass($model), get_class($model));
                    $this->setMethod($name, $builder . '<static>|' . $modelName, $args, $comment);
                }
            } elseif (in_array($method, ['query', 'newQuery', 'newModelQuery'])) {
                if ($this->laravel['config']->get('ide-helper.write_query_methods', true)) {
                    $builder = $this->getClassNameInDestinationFile($model, get_class($model->newModelQuery()));
                    $this->setMethod($method, $builder . '<static>|' . $this->getClassNameInDestinationFile($model, get_class($model)));
                }
                if ($this->write_model_external_builder_methods) {
                    $this->writeModelExternalBuilderMethods($model);
                }
            } elseif (!method_exists('Illuminate\Database\Eloquent\Model', $method) && !Str::startsWith($method, 'get')) {
                //Use reflection to inspect the code, based on Illuminate/Support/SerializableClosure.php
                if ($returnType = $reflection->getReturnType()) {
                    $type = $returnType instanceof ReflectionNamedType ? $returnType->getName() : (string) $returnType;
                } else {
                    // php 7.x type or fallback to docblock
                    $type = (string) $this->getReturnTypeFromDocBlock($reflection);
                }
                $fileName = $reflection->getFileName();
                if (!isset($this->fileCache[$fileName])) {
                    $this->fileCache[$fileName] = new \SplFileObject($fileName);
                }
                $file = $this->fileCache[$fileName];
                $file->seek($reflection->getStartLine() - 1);
                $lines = [];
                while ($file->key() < $reflection->getEndLine()) {
                    $lines[] = $file->current();
                    $file->next();
                }
                $code = implode('', $lines);
                $code = trim(preg_replace('/\s\s+/', '', $code));
                $begin = strpos($code, 'function(');
                $code = substr($code, $begin, strrpos($code, '}') - $begin + 1);
                foreach ($this->getRelationTypes() as $relation => $impl) {
                    $search = '$this->' . $relation . '(';
                    if (stripos($code, $search) || ltrim($impl, '\\') === ltrim((string) $type, '\\')) {
                        //Resolve the relation's model to a Relation object.
                        if ($reflection->getNumberOfParameters()) {
                            continue;
                        }
                        $comment = $this->getCommentFromDocBlock($reflection);
                        // Adding constraints requires reading model properties which
                        // can cause errors. Since we don't need constraints we can
                        // disable them when we fetch the relation to avoid errors.
                        $relationObj = Relation::noConstraints(function () use ($model, $reflection) {
                            try {
                                $methodName = $reflection->getName();
                                return $model->{$methodName}();
                            } catch (Throwable $e) {
                                $this->warn(sprintf('Error resolving relation model of %s:%s() : %s', get_class($model), $reflection->getName(), $e->getMessage()));
                                return null;
                            }
                        });
                        if ($relationObj instanceof Relation) {
                            $relatedModel = $this->getClassNameInDestinationFile($model, get_class($relationObj->getRelated()));
                            $relationReturnType = $this->getRelationReturnTypes()[$relation] ?? false;
                            if ($relationReturnType === 'many' || !$relationReturnType && str_contains(get_class($relationObj), 'Many')) {
                                if ($relationObj instanceof BelongsToMany) {
                                    $pivot = get_class($relationObj->newPivot());
                                    if (!in_array($pivot, [Pivot::class, MorphPivot::class])) {
                                        $pivot = $this->getClassNameInDestinationFile($model, $pivot);
                                        if ($existingPivot = $this->properties[$relationObj->getPivotAccessor()] ?? null) {
                                            $existingClasses = explode('|', $existingPivot['type']);
                                            if (!in_array($pivot, $existingClasses)) {
                                                array_unshift($existingClasses, $pivot);
                                            }
                                        } else {
                                            // No existing pivot property, so we need to add a null type
                                            $existingClasses = [$pivot, 'null'];
                                        }
                                        // create a union type of all pivot classes
                                        $unionType = implode('|', $existingClasses);
                                        $this->setProperty($relationObj->getPivotAccessor(), $unionType, true, false);
                                    }
                                }
                                //Collection or array of models (because Collection is Arrayable)
                                $relatedClass = '\\' . get_class($relationObj->getRelated());
                                $collectionClass = $this->getCollectionClass($relatedClass);
                                $collectionClassNameInModel = $this->getClassNameInDestinationFile($model, $collectionClass);
                                $collectionTypeHint = $this->getCollectionTypeHint($collectionClassNameInModel, $relatedModel);
                                $this->setProperty($method, $collectionTypeHint, true, null, $comment);
                                if ($this->write_model_relation_count_properties) {
                                    $this->setProperty(Str::snake($method) . '_count', 'int|null', true, false);
                                }
                                if ($this->write_model_relation_exists_properties) {
                                    $this->setProperty(Str::snake($method) . '_exists', 'bool|null', true, false);
                                }
                            } elseif ($relationReturnType === 'morphTo' || !$relationReturnType && $relation === 'morphTo') {
                                $matches = [];
                                $returnType = $this->getReturnTypeFromDocBlock($reflection);
                                if ($returnType !== null) {
                                    preg_match('/MorphTo<(?:contravariant\s+)?(.+?)(?:,|>)/i', $returnType, $matches);
                                }
                                // Model isn't specified because relation is polymorphic
                                $this->setProperty($method, $matches[1] ?? $this->getClassNameInDestinationFile($model, Model::class) . '|\Eloquent', true, null, $comment, $this->isMorphToRelationNullable($relationObj));
                            } else {
                                //Single model is returned
                                $this->setProperty($method, $relatedModel, true, null, $comment, $this->isRelationNullable($relation, $relationObj));
                            }
                        }
                    }
                }
            }
        }
    }
}
