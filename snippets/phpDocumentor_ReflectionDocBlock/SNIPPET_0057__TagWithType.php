<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0057
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/TagWithType.php
 * Linhas ......: 20-50
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

abstract class TagWithType extends BaseTag
{
    /** @var ?Type */
    protected ?Type $type = null;
    /**
     * Returns the type section of the variable.
     */
    public function getType(): ?Type
    {
        return $this->type;
    }
    final public static function create(string $body): Tag
    {
        throw new CannotCreateTag('Typed tag cannot be created');
    }
    public function __toString(): string
    {
        if ($this->description) {
            $description = $this->description->render();
        } else {
            $description = '';
        }
        $type = (string) $this->type;
        return $type . ($description !== '' ? ($type !== '' ? ' ' : '') . $description : '');
    }
}
