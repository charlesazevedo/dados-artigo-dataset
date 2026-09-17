<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0077
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/JsonapiController.php
 * Linhas ......: 89-103
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Returns the available HTTP verbs and the resource URLs
 *
 * @param \Psr\Http\Message\ServerRequestInterface $request Request object
 * @return \Psr\Http\Message\ResponseInterface Response object containing the generated output
 */
public function optionsAction(ServerRequestInterface $request)
{
    $response = $this->createClient()->options($request, (new Psr17Factory())->createResponse())->withHeader('access-control-allow-headers', 'authorization,content-type')->withHeader('access-control-allow-methods', 'DELETE, GET, OPTIONS, PATCH, POST, PUT');
    $origin = $request->getHeaderLine('origin');
    $allowed = config('cors.allowed_origins', []);
    if ($origin && (in_array('*', $allowed) || in_array($origin, $allowed))) {
        $response = $response->withHeader('access-control-allow-origin', $origin);
    }
    return $response;
}
