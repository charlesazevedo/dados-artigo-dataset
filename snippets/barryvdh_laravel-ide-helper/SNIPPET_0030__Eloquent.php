<?php
/**
 * barryvdh_laravel-ide-helper:SNIPPET_0030
 *
 * Repositório .: barryvdh/laravel-ide-helper
 * Arquivo .....: src/Eloquent.php
 * Linhas ......: 18-113
 * Tipo ........: class
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Dead Code, Complex Method, Static Coupling, Type Inconsistency, Excessive Method Length (EML), Unnecessary Code
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

class Eloquent
{
    /**
     * Write mixin helper to the Eloquent\Model
     * This is needed since laravel/framework v5.4.29
     *
     * @param Command    $command
     * @param Filesystem $files
     *
     * @return void
     */
    public static function writeEloquentModelHelper(Command $command, Filesystem $files)
    {
        $class = 'Illuminate\Database\Eloquent\Model';
        $reflection = new \ReflectionClass($class);
        $namespace = $reflection->getNamespaceName();
        $originalDoc = $reflection->getDocComment();
        if (!$originalDoc) {
            $command->info('Unexpected no document on ' . $class);
        }
        $phpdoc = new DocBlock($reflection, new Context($namespace));
        $mixins = $phpdoc->getTagsByName('mixin');
        $expectedMixins = ['\Eloquent' => false, '\Illuminate\Database\Eloquent\Builder' => false, '\Illuminate\Database\Query\Builder' => false];
        foreach ($mixins as $m) {
            $mixin = $m->getContent();
            if (isset($expectedMixins[$mixin])) {
                $command->info('Tag Exists: @mixin ' . $mixin . ' in ' . $class);
                $expectedMixins[$mixin] = true;
            }
        }
        $changed = false;
        foreach ($expectedMixins as $expectedMixin => $present) {
            if ($present === false) {
                $phpdoc->appendTag(Tag::createInstance('@mixin ' . $expectedMixin, $phpdoc));
                $changed = true;
            }
        }
        // If nothing's changed, stop here.
        if (!$changed) {
            return;
        }
        $serializer = new DocBlockSerializer();
        $serializer->getDocComment($phpdoc);
        $docComment = $serializer->getDocComment($phpdoc);
        /*
            The new DocBlock is appended to the beginning of the class declaration.
            Since there is no DocBlock, the declaration is used as a guide.
        */
        if (!$originalDoc) {
            $originalDoc = 'abstract class Model implements';
            $docComment .= "\nabstract class Model implements";
        }
        $filename = $reflection->getFileName();
        if (!$filename) {
            $command->error('Filename not found ' . $class);
            return;
        }
        $contents = $files->get($filename);
        if (!$contents) {
            $command->error('No file contents found ' . $filename);
            return;
        }
        $count = 0;
        $contents = str_replace($originalDoc, $docComment, $contents, $count);
        if ($count <= 0) {
            $command->error('Content did not change ' . $contents);
            return;
        }
        if (!$files->put($filename, $contents)) {
            $command->error('File write failed to ' . $filename);
            return;
        }
        $command->info('Wrote expected docblock to ' . $filename);
    }
}
