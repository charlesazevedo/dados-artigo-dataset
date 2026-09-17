<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0140
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/StandardTagFactory.php
 * Linhas ......: 243-265
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Creates a new tag object with the given name and body or returns null if the tag name was recognized but the
 * body was invalid.
 */
private function createTag(string $body, string $name, TypeContext $context): Tag
{
    $handlerClassName = $this->findHandlerClassName($name, $context);
    $arguments = $this->getArgumentsForParametersFromWiring($this->fetchParametersForHandlerFactoryMethod($handlerClassName), $this->getServiceLocatorWithDynamicParameters($context, $name, $body));
    if (array_key_exists('tagLine', $arguments)) {
        $arguments['tagLine'] = sprintf('@%s %s', $name, $body);
    }
    try {
        $callable = [$handlerClassName, 'create'];
        Assert::isCallable($callable);
        /** @phpstan-var callable(string): ?Tag $callable */
        $tag = call_user_func_array($callable, $arguments);
        return $tag ?? InvalidTag::create($body, $name);
    } catch (InvalidArgumentException $e) {
        return InvalidTag::create($body, $name)->withError($e);
    }
}
