<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0034
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/MethodParameter.php
 * Linhas ......: 18-91
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Boolean Parameter, Long Line
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

final class MethodParameter
{
    private Type $type;
    private bool $isReference;
    private bool $isVariadic;
    private string $name;
    /** @var mixed */
    private $defaultValue;
    public const NO_DEFAULT_VALUE = '__NO_VALUE__';
    /**
     * @param mixed $defaultValue
     */
    public function __construct(string $name, Type $type, bool $isReference = false, bool $isVariadic = false, $defaultValue = self::NO_DEFAULT_VALUE)
    {
        $this->type = $type;
        $this->isReference = $isReference;
        $this->isVariadic = $isVariadic;
        $this->name = $name;
        $this->defaultValue = $defaultValue;
    }
    public function getName(): string
    {
        return $this->name;
    }
    public function getType(): Type
    {
        return $this->type;
    }
    public function isReference(): bool
    {
        return $this->isReference;
    }
    public function isVariadic(): bool
    {
        return $this->isVariadic;
    }
    public function getDefaultValue(): ?string
    {
        if ($this->defaultValue === self::NO_DEFAULT_VALUE) {
            return null;
        }
        return (new MethodParameterFactory())->format($this->defaultValue);
    }
    public function __toString(): string
    {
        return $this->getType() . ' ' . ($this->isReference() ? '&' : '') . ($this->isVariadic() ? '...' : '') . '$' . $this->getName() . ($this->defaultValue !== self::NO_DEFAULT_VALUE ? ' = ' . (new MethodParameterFactory())->format($this->defaultValue) : '');
    }
}
