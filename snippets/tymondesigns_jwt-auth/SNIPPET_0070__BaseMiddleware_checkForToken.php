<?php
/**
 * tymondesigns_jwt-auth:SNIPPET_0070
 *
 * Repositório .: tymondesigns/jwt-auth
 * Arquivo .....: src/Http/Middleware/BaseMiddleware.php
 * Linhas ......: 48-53
 * Tipo ........: method
 * Label .......: smelly (confiança: medium, origem: manual)
 * Smells ......: Confusing Use Of Comments, High Coupling (HC)
 *
 * Trecho extraído do dataset anotado de code smells em PHP.
 * Metadados completos: output/fase5/dataset_final_multirepo.csv
 */

/**
 * Check the request for the presence of a token.
 *
 * @param  \Illuminate\Http\Request  $request
 * @return void
 *
 * @throws \Symfony\Component\HttpKernel\Exception\BadRequestHttpException
 */
public function checkForToken(Request $request)
{
    if (!$this->auth->parser()->setRequest($request)->hasToken()) {
        throw new UnauthorizedHttpException('jwt-auth', 'Token not provided');
    }
}
