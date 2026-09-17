<?php
/**
 * api-platform_api-platform:SNIPPET_0064
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelScaffold.php
 * Linhas ......: 137-165
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

private function setupWelcomePage(string $projectDir): void
{
    $this->io->writeln('<info>Installing front-end welcome page</info>');
    $this->fs->copy(Templates::path('laravel-welcome.blade.php'), $projectDir . '/resources/views/welcome.blade.php', true);
    $this->fs->copy(Templates::path('laravel-resources.js'), $projectDir . '/resources/js/api-platform-resources.js', true);
    $appJs = $projectDir . '/resources/js/app.js';
    if (!is_file($appJs)) {
        throw new RuntimeException(sprintf('Could not find %s.', $appJs));
    }
    FileWriter::write($appJs, self::appendAppJsImport((string) file_get_contents($appJs), './api-platform-resources'));
    $this->io->writeln('<info>Installing JavaScript dependencies</info>');
    // `npm install <pkg>...` installs declared deps from package.json and
    // adds the new packages in a single dependency walk.
    $this->runner->run(['npm', 'install', ...self::JS_PACKAGES], $projectDir);
}
