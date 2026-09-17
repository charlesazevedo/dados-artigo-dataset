<?php
/**
 * aimeos_aimeos-laravel:SNIPPET_0076
 *
 * Repositório .: aimeos/aimeos-laravel
 * Arquivo .....: src/Controller/JsonapiController.php
 * Linhas ......: 21-126
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Static Coupling, Duplicate Code, Type Inconsistency
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Aimeos controller for the JSON REST API
 */
class JsonapiController extends Controller
{
    /**
     * Deletes the resource object or a list of resource objects
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request Request object
     * @return \Psr\Http\Message\ResponseInterface Response object containing the generated output
     */
    public function deleteAction(ServerRequestInterface $request)
    {
        return $this->createClient()->delete($request, (new Psr17Factory())->createResponse());
    }
    /**
     * Returns the requested resource object or list of resource objects
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request Request object
     * @return \Psr\Http\Message\ResponseInterface Response object containing the generated output
     */
    public function getAction(ServerRequestInterface $request)
    {
        return $this->createClient()->get($request, (new Psr17Factory())->createResponse());
    }
    /**
     * Updates a resource object or a list of resource objects
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request Request object
     * @return \Psr\Http\Message\ResponseInterface Response object containing the generated output
     */
    public function patchAction(ServerRequestInterface $request)
    {
        return $this->createClient()->patch($request, (new Psr17Factory())->createResponse());
    }
    /**
     * Creates a new resource object or a list of resource objects
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request Request object
     * @return \Psr\Http\Message\ResponseInterface Response object containing the generated output
     */
    public function postAction(ServerRequestInterface $request)
    {
        return $this->createClient()->post($request, (new Psr17Factory())->createResponse());
    }
    /**
     * Creates or updates a single resource object
     *
     * @param \Psr\Http\Message\ServerRequestInterface $request Request object
     * @return \Psr\Http\Message\ResponseInterface Response object containing the generated output
     */
    public function putAction(ServerRequestInterface $request)
    {
        return $this->createClient()->put($request, (new Psr17Factory())->createResponse());
    }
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
    /**
     * Returns the JsonAdm client
     *
     * @return \Aimeos\Client\JsonApi\Iface JsonApi client
     */
    protected function createClient(): \Aimeos\Client\JsonApi\Iface
    {
        $resource = Route::input('resource');
        $related = Route::input('related', Request::get('related'));
        $aimeos = app('aimeos')->get();
        $context = app('aimeos.context')->get();
        $tmplPaths = $aimeos->getTemplatePaths('client/jsonapi/templates', $context->locale()->getSiteItem()->getTheme());
        $langid = $context->locale()->getLanguageId();
        $context->setView(app('aimeos.view')->create($context, $tmplPaths, $langid));
        return \Aimeos\Client\JsonApi::create($context, $resource . '/' . $related);
    }
}
