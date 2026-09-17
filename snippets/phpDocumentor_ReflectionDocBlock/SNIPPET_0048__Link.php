<?php
/**
 * phpDocumentor_ReflectionDocBlock:SNIPPET_0048
 *
 * Repositório .: phpDocumentor/ReflectionDocBlock
 * Arquivo .....: src/DocBlock/Tags/Link.php
 * Linhas ......: 25-76
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Unnecessary Else, Duplicate Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Reflection class for a {@}link tag in a Docblock.
 */
final class Link extends BaseTag
{
    protected string $name = 'link';
    private string $link;
    /**
     * Initializes a link to a URL.
     */
    public function __construct(string $link, ?Description $description = null)
    {
        $this->link = $link;
        $this->description = $description;
    }
    public static function create(string $body, ?DescriptionFactory $descriptionFactory = null, ?TypeContext $context = null): self
    {
        Assert::notNull($descriptionFactory);
        $parts = Utils::pregSplit('/\s+/Su', $body, 2);
        $description = isset($parts[1]) ? $descriptionFactory->create($parts[1], $context) : null;
        return new static($parts[0], $description);
    }
    /**
     * Gets the link
     */
    public function getLink(): string
    {
        return $this->link;
    }
    /**
     * Returns a string representation for this tag.
     */
    public function __toString(): string
    {
        if ($this->description) {
            $description = $this->description->render();
        } else {
            $description = '';
        }
        $link = $this->link;
        return $link . ($description !== '' ? ($link !== '' ? ' ' : '') . $description : '');
    }
}
