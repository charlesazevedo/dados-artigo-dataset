<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0112
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Factory/AbstractPHPStanFactory.php
 * Linhas ......: 62-97
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Other
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function create(string $tagLine, ?TypeContext $context = null): Tag
{
    try {
        $tokens = $this->tokenizeLine($tagLine);
        $ast = $this->parser->parseTag($tokens);
        if (property_exists($ast->value, 'description') === true) {
            $ast->value->setAttribute('description', rtrim($ast->value->description . $tokens->joinUntil(Lexer::TOKEN_END), "\n"));
        }
    } catch (ParserException $e) {
        return InvalidTag::create($tagLine, '')->withError($e);
    }
    if ($context === null) {
        $context = new TypeContext('');
    }
    try {
        foreach ($this->factories as $factory) {
            if ($factory->supports($ast, $context)) {
                return $factory->create($ast, $context);
            }
        }
    } catch (RuntimeException $e) {
        return InvalidTag::create((string) $ast->value, 'method')->withError($e);
    } catch (ParserException $e) {
        return InvalidTag::create((string) $ast->value, $ast->name)->withError($e);
    }
    return InvalidTag::create((string) $ast->value, $ast->name);
}
