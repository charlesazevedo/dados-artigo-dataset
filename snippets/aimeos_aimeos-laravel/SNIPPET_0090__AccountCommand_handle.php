<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0090
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Command/AccountCommand.php
 * Linhas ......: 47-85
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
    $site = $this->argument('site') ?: config('shop.mshop.locale.site', 'default');
    if (($email = $this->argument('email')) === null) {
        $email = $this->ask('E-Mail');
    }
    if (($password = $this->option('password')) === null) {
        $password = $this->secret('Password');
    }
    $context = $this->getLaravel()->make('aimeos.context')->get(false, 'command');
    $context->setEditor('aimeos:account');
    $localeManager = \Aimeos\MShop::create($context, 'locale');
    $localeItem = $localeManager->bootstrap($site, '', '', false, null, true);
    $context->setLocale($localeItem);
    $manager = \Aimeos\MShop::create($context, 'customer');
    try {
        $item = $manager->find($email);
    } catch (\Aimeos\MShop\Exception $e) {
        $item = $manager->create();
    }
    $item = $item->setCode($email)->setLabel($email)->setPassword($password)->setStatus(1);
    $item->getPaymentAddress()->setEmail($email);
    $item = $manager->save($this->addGroups($context, $item));
    \Illuminate\Foundation\Auth\User::findOrFail($item->getId())->forceFill(['siteid' => $this->option('super') ? '' : $item->getSiteId(), 'superuser' => $this->option('super') ? 1 : 0, 'email_verified_at' => now()])->save();
}
