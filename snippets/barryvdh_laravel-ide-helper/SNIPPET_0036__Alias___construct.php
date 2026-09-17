<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0036
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Alias.php
 * Linhas ......: 65-111
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Type Inconsistency, Dead Code, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param ConfigRepository $config
 * @param string           $alias
 * @psalm-param class-string $facade
 * @param string           $facade
 * @param array            $magicMethods
 * @param array            $interfaces
 */
public function __construct($config, $alias, $facade, $magicMethods = [], $interfaces = [])
{
    $this->alias = $alias;
    $this->magicMethods = $magicMethods;
    $this->interfaces = $interfaces;
    $this->config = $config;
    // Make the class absolute
    $facade = '\\' . ltrim($facade, '\\');
    $this->facade = $facade;
    $this->detectRoot();
    if (!$this->root || $this->isTrait()) {
        return;
    }
    $this->valid = true;
    $this->addClass($this->root);
    $this->detectFake();
    $this->detectNamespace();
    $this->detectClassType();
    $this->detectExtendsNamespace();
    $this->detectParentClass();
    if (!empty($this->namespace)) {
        try {
            $this->classAliases = (new ContextFactory())->createFromReflector(new ReflectionClass($this->root))->getNamespaceAliases();
        } catch (Throwable $e) {
            $this->classAliases = [];
        }
        //Create a DocBlock and serializer instance
        $this->phpdoc = new DocBlock(new ReflectionClass($alias), new Context($this->namespace, $this->classAliases));
    }
    if ($facade === '\Illuminate\Database\Eloquent\Model') {
        $this->usedMethods = ['decrement' => true, 'decrementEach' => true, 'increment' => true, 'incrementEach' => true];
    }
}
