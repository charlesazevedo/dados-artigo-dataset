<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0075
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Middleware/RefreshToken.php
 * Linhas ......: 19-45
 * Tipo ........: class
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: High Coupling (HC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/** @deprecated */
class RefreshToken extends BaseMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     *
     * @throws \Symfony\Component\HttpKernel\Exception\UnauthorizedHttpException
     */
    public function handle($request, Closure $next)
    {
        $this->checkForToken($request);
        try {
            $token = $this->auth->parseToken()->refresh();
        } catch (JWTException $e) {
            throw new UnauthorizedHttpException('jwt-auth', $e->getMessage(), $e, $e->getCode());
        }
        $response = $next($request);
        // Send the refreshed token back to the client.
        return $this->setAuthenticationHeader($response, $token);
    }
}
