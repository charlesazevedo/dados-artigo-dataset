<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0018
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Method.php
 * Linhas ......: 54-84
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Poor Naming, Long Line, Static Coupling, Empty Block, Type Inconsistency, Empty Catch Block, Excessive Parameter List (EPL)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param \ReflectionMethod|\ReflectionFunctionAbstract $method
 * @param \ReflectionClass $class
 * @param string|null $methodName
 * @param array $interfaces
 * @param array $classAliases
 * @param array $returnTypeNormalizers
 * @param string[] $templateNames
 */
public function __construct($method, $class, $methodName = null, $interfaces = [], array $classAliases = [], array $returnTypeNormalizers = [], array $templateNames = [])
{
    $this->method = $method;
    $this->interfaces = $interfaces;
    $this->classAliases = $classAliases;
    $this->returnTypeNormalizers = $returnTypeNormalizers;
    $this->name = $methodName ?: $method->name;
    $this->real_name = $method->isClosure() ? $this->name : $method->name;
    $this->templateNames = $templateNames;
    $this->initClassDefinedProperties($method, $class);
    //Reference the 'real' function in the declaring class
    $this->root = '\\' . ltrim($method->name === '__invoke' ? $method->getDeclaringClass()->getName() : $class->getName(), '\\');
    //Create a DocBlock and serializer instance
    $this->initPhpDoc($method);
    //Normalize the description and inherit the docs from parents/interfaces
    try {
        $this->normalizeParams($this->phpdoc);
        $this->normalizeReturn($this->phpdoc);
        $this->normalizeDescription($this->phpdoc);
    } catch (\Exception $e) {
    }
    //Get the parameters, including formatted default values
    $this->getParameters($method);
    //Make the method static
    $this->phpdoc->appendTag(Tag::createInstance('@static', $this->phpdoc));
}
