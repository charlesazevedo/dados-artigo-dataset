<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0032
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Template.php
 * Linhas ......: 24-85
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Unnecessary Else, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Reflection class for a {@}template tag in a Docblock.
 */
final class Template extends BaseTag
{
    /** @var non-empty-string */
    private string $templateName;
    /** @var ?Type The real type */
    private ?Type $bound;
    private ?Type $default;
    /** @param non-empty-string $templateName */
    public function __construct(string $templateName, ?Type $bound = null, ?Type $default = null, ?Description $description = null)
    {
        $this->name = 'template';
        $this->templateName = $templateName;
        $this->bound = $bound;
        $this->default = $default;
        $this->description = $description;
    }
    /**
     * @deprecated Create using static factory is deprecated,
     *  this method should not be called directly by library consumers
     */
    public static function create(string $body): ?Tag
    {
        throw new CannotCreateTag('Template tag cannot be created');
    }
    public function getTemplateName(): string
    {
        return $this->templateName;
    }
    public function getBound(): ?Type
    {
        return $this->bound;
    }
    public function getDefault(): ?Type
    {
        return $this->default;
    }
    public function __toString(): string
    {
        $bound = $this->bound !== null ? ' of ' . $this->bound : '';
        $default = $this->default !== null ? ' = ' . $this->default : '';
        if ($this->description) {
            $description = $this->description->render();
        } else {
            $description = '';
        }
        return $this->templateName . $bound . $default . ($description !== '' ? ' ' . $description : '');
    }
}
