<?php
/**
 * api-platform_api-platform:SNIPPET_0066
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: src/Scaffold/SymfonyAdminScaffold.php
 * Linhas ......: 39-57
 * Tipo ........: method
 * Label .......: smelly (confiança: high, origem: manual)
 * Smells ......: Other, Static Coupling
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function run(string $projectDir, string $apiEntrypoint): void
{
    $adminDir = $projectDir . '/admin';
    $this->io->writeln('<info>Creating React-admin SPA</info>');
    $this->fs->mkdir($adminDir . '/src');
    foreach (self::TEMPLATE_FILES as $template => $relativePath) {
        $this->fs->copy(Templates::path($template), $adminDir . '/' . $relativePath, true);
    }
    $envFile = $adminDir . '/.env';
    $existing = is_file($envFile) ? (string) file_get_contents($envFile) : '';
    FileWriter::write($envFile, self::appendEntrypointEnv($existing, $apiEntrypoint));
    $this->printEntrypointHint($apiEntrypoint);
    $this->io->writeln('<info>Installing admin JavaScript dependencies</info>');
    $this->runner->run(['npm', 'install'], $adminDir);
}
