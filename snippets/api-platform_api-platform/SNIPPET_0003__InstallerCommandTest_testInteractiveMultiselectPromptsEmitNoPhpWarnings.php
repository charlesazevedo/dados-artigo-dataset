<?php
/**
 * api-platform_api-platform:SNIPPET_0003
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: tests/InstallerCommandTest.php
 * Linhas ......: 227-261
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testInteractiveMultiselectPromptsEmitNoPhpWarnings(): void
{
    $tmp = sys_get_temp_dir() . '/installer-test-' . bin2hex(random_bytes(4));
    mkdir($tmp);
    $errors = [];
    set_error_handler(static function (int $severity, string $message, string $file, int $line) use (&$errors): bool {
        $errors[] = ['severity' => $severity, 'message' => $message, 'file' => $file, 'line' => $line];
        return true;
    });
    try {
        $cwd = getcwd();
        chdir(\dirname($tmp));
        $tester = $this->tester();
        // Accept defaults for the two multiselect prompts (formats, docs).
        $tester->setInputs(['', '']);
        $tester->execute(['name' => basename($tmp), '--framework' => 'symfony', '--with-docker' => false, '--with-pwa' => false, '--with-admin' => false], ['interactive' => true]);
        if (false !== $cwd) {
            chdir($cwd);
        }
    } finally {
        restore_error_handler();
        rmdir($tmp);
    }
    $warnings = array_values(array_filter($errors, static fn(array $e): bool => \E_WARNING === $e['severity']));
    $this->assertSame([], $warnings, 'Expected no PHP warnings from interactive prompts, got: ' . json_encode($warnings));
    $this->assertStringContainsString('API documentation (comma-separated)', $tester->getDisplay());
    $this->assertStringNotContainsString('empty for none', $tester->getDisplay());
}
