<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0071
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Console/ModelsCommand.php
 * Linhas ......: 1062-1236
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Poor Naming, Complex Method, Long Method, Long Line, Unnecessary Else, Static Coupling, Deep Nesting
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * @param string $class
 * @return string
 */
protected function createPhpDocs($class)
{
    $reflection = new ReflectionClass($class);
    $namespace = $reflection->getNamespaceName();
    $classname = $reflection->getShortName();
    $originalDoc = $reflection->getDocComment();
    $keyword = $this->getClassKeyword($reflection);
    $interfaceNames = array_diff_key($reflection->getInterfaceNames(), $reflection->getParentClass()->getInterfaceNames());
    $phpdoc = new DocBlock($reflection, new Context($namespace));
    if ($this->reset) {
        $phpdoc->setText((new DocBlock($reflection, new Context($namespace)))->getText());
        foreach ($phpdoc->getTags() as $tag) {
            if (in_array($tag->getName(), ['property', 'property-read', 'property-write', 'method', 'mixin']) || $tag->getName() === 'noinspection' && in_array($tag->getContent(), ['PhpUnnecessaryFullyQualifiedNameInspection', 'PhpFullyQualifiedNameUsageInspection'])) {
                $phpdoc->deleteTag($tag);
            }
        }
    }
    $properties = [];
    $methods = [];
    foreach ($phpdoc->getTags() as $tag) {
        $name = $tag->getName();
        if ($name == 'property' || $name == 'property-read' || $name == 'property-write') {
            $properties[] = $tag->getVariableName();
        } elseif ($name == 'method') {
            $methods[] = $tag->getMethodName();
        }
    }
    foreach ($this->properties as $name => $property) {
        $name = "\${$name}";
        if ($this->hasCamelCaseModelProperties()) {
            $name = Str::camel($name);
        }
        if (in_array($name, $properties)) {
            continue;
        }
        if ($property['read'] && $property['write']) {
            $attr = 'property';
        } elseif ($property['write']) {
            $attr = 'property-write';
        } else {
            $attr = 'property-read';
        }
        $tagLine = trim("@{$attr} {$property['type']} {$name} {$property['comment']}");
        $tag = Tag::createInstance($tagLine, $phpdoc);
        $phpdoc->appendTag($tag);
    }
    ksort($this->methods);
    foreach ($this->methods as $name => $method) {
        if (in_array($name, $methods)) {
            continue;
        }
        $arguments = implode(', ', $method['arguments']);
        $tagLine = "@method static {$method['type']} {$name}({$arguments})";
        if ($method['comment'] !== '') {
            $tagLine .= " {$method['comment']}";
        }
        $tag = Tag::createInstance($tagLine, $phpdoc);
        $phpdoc->appendTag($tag);
    }
    if ($this->write) {
        $eloquentClassNameInModel = $this->getClassNameInDestinationFile($reflection, 'Eloquent');
        // remove the already existing tag to prevent duplicates
        foreach ($phpdoc->getTagsByName('mixin') as $tag) {
            if ($tag->getContent() === $eloquentClassNameInModel) {
                $phpdoc->deleteTag($tag);
            }
        }
        $phpdoc->appendTag(Tag::createInstance('@mixin ' . $eloquentClassNameInModel, $phpdoc));
    }
    if ($this->phpstorm_noinspections) {
        /**
         * Facades, Eloquent API
         * @see https://www.jetbrains.com/help/phpstorm/php-fully-qualified-name-usage.html
         */
        $phpdoc->appendTag(Tag::createInstance('@noinspection PhpFullyQualifiedNameUsageInspection', $phpdoc));
        /**
         * Relations, other models in the same namespace
         * @see https://www.jetbrains.com/help/phpstorm/php-unnecessary-fully-qualified-name.html
         */
        $phpdoc->appendTag(Tag::createInstance('@noinspection PhpUnnecessaryFullyQualifiedNameInspection', $phpdoc));
    }
    $serializer = new DocBlockSerializer();
    $docComment = $serializer->getDocComment($phpdoc);
    $mixinClassName = null;
    if ($this->write_mixin) {
        $phpdocMixin = new DocBlock($reflection, new Context($namespace));
        // remove all mixin tags prefixed with IdeHelper
        foreach ($phpdocMixin->getTagsByName('mixin') as $tag) {
            if (Str::startsWith($tag->getContent(), 'IdeHelper')) {
                $phpdocMixin->deleteTag($tag);
            }
        }
        $mixinClassName = "IdeHelper{$classname}";
        $phpdocMixin->appendTag(Tag::createInstance("@mixin {$mixinClassName}", $phpdocMixin));
        $mixinDocComment = $serializer->getDocComment($phpdocMixin);
        // remove blank lines if there's no text
        if (!$phpdocMixin->getText()) {
            $mixinDocComment = preg_replace("/\\s\\*\\s*\n/", '', $mixinDocComment);
        }
        foreach ($phpdoc->getTagsByName('mixin') as $tag) {
            if (Str::startsWith($tag->getContent(), 'IdeHelper')) {
                $phpdoc->deleteTag($tag);
            }
        }
        $docComment = $serializer->getDocComment($phpdoc);
    }
    if ($this->write) {
        $modelDocComment = $this->write_mixin ? $mixinDocComment : $docComment;
        $filename = $reflection->getFileName();
        $contents = $this->files->get($filename);
        if ($originalDoc) {
            $contents = str_replace($originalDoc, $modelDocComment, $contents);
        } else {
            $replace = "{$modelDocComment}\n";
            $pos = strpos($contents, "final class {$classname}") ?: strpos($contents, "class {$classname}");
            if ($pos !== false) {
                // If PHP 8 attributes (e.g. #[ObservedBy(...)]) precede the class
                // declaration, insert the docblock before the first attribute so that
                // the resulting order is: docblock → attributes → class.
                $before = substr($contents, 0, $pos);
                if (preg_match('/((?:#\[.+?\]\s*)+)$/s', $before, $matches)) {
                    $pos -= strlen($matches[1]);
                    $replace = "{$modelDocComment}\n";
                }
                $contents = substr_replace($contents, $replace, $pos, 0);
            }
        }
        if ($this->files->put($filename, $contents)) {
            $this->info('Written new phpDocBlock to ' . $filename);
        }
    }
    $classname = $this->write_mixin ? $mixinClassName : $classname;
    $allowDynamicAttributes = $this->write_mixin ? "#[\\AllowDynamicProperties]\n\t" : '';
    $output = "namespace {$namespace}{\n{$docComment}\n\t{$allowDynamicAttributes}{$keyword}class {$classname} ";
    if (!$this->write_mixin) {
        $output .= "extends \\Eloquent ";
        if ($interfaceNames) {
            $interfaces = implode(', \\', $interfaceNames);
            $output .= "implements \\{$interfaces} ";
        }
    }
    return $output . "{}\n}\n\n";
}
