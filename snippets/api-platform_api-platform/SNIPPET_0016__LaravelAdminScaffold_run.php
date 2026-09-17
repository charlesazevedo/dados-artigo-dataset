<?php
/**
 * api-platform_api-platform:SNIPPET_0016
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/LaravelAdminScaffold.php
 * Linhas ......: 42-66
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function run(string $projectDir): void
{
    $this->io->writeln('<info>Installing React-admin SPA</info>');
    $adminJsDir = $projectDir . '/resources/js/admin';
    $this->fs->mkdir($adminJsDir);
    $this->fs->copy(Templates::path('admin-app.tsx'), $adminJsDir . '/App.tsx', true);
    $this->fs->copy(Templates::path('admin-main.tsx'), $adminJsDir . '/main.tsx', true);
    $this->fs->copy(Templates::path('laravel-admin.blade.php'), $projectDir . '/resources/views/admin.blade.php', true);
    $this->patchViteConfig($projectDir);
    $this->patchRoutes($projectDir);
    $this->patchEnv($projectDir);
    $missing = self::filterInstalledPackages($projectDir, self::JS_PACKAGES);
    if ([] !== $missing) {
        $this->io->writeln('<info>Installing admin JavaScript dependencies</info>');
        $this->runner->run(['npm', 'install', ...$missing], $projectDir);
    }
}
