<?php
/**
 * api-platform_api-platform:SNIPPET_0002
 *
 * Repositório .: api-platform/api-platform
 * Arquivo .....: tests/InstallerCommandTest.php
 * Linhas ......: 49-69
 * Tipo ........: method
 * Label .......: clean (confiança: high, origem: manual)
 * Smells ......: nenhum
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

public function testRejectsExistingDirectory(): void
{
    $tmp = sys_get_temp_dir() . '/installer-test-' . bin2hex(random_bytes(4));
    mkdir($tmp);
    try {
        $cwd = getcwd();
        chdir(\dirname($tmp));
        $tester = $this->tester();
        $tester->execute(['name' => basename($tmp), '--framework' => 'symfony', '--with-docker' => false, '--with-pwa' => false], ['interactive' => false]);
        if (false !== $cwd) {
            chdir($cwd);
        }
        $this->assertSame(2, $tester->getStatusCode());
        $this->assertStringContainsString('already exists', $tester->getDisplay());
    } finally {
        rmdir($tmp);
    }
}
