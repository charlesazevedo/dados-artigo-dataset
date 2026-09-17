<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0098
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/JobsCommand.php
 * Linhas ......: 43-67
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Execute the console command.
 *
 * @return mixed
 */
public function handle()
{
    $jobs = $this->argument('jobs');
    $jobs = !is_array($jobs) ? explode(' ', (string) $jobs) : $jobs;
    $fcn = function (\Aimeos\MShop\ContextIface $lcontext, \Aimeos\Bootstrap $aimeos) use ($jobs) {
        $jobfcn = function ($context, $aimeos, $jobname) {
            \Aimeos\Controller\Jobs::create($context, $aimeos, $jobname)->run();
        };
        $process = $lcontext->process();
        $site = $lcontext->locale()->getSiteItem()->getCode();
        foreach ($jobs as $jobname) {
            $this->info(sprintf('Executing Aimeos jobs "%s" for "%s"', $jobname, $site), 'v');
            $process->start($jobfcn, [$lcontext, $aimeos, $jobname], false);
        }
        $process->wait();
    };
    $this->exec($this->context(), $fcn, $this->argument('site'));
}
