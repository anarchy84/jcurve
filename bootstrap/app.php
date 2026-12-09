<?php

use App\Http\Middleware\CaptureContactUtm;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\PreservePublicUrls;
use App\Http\Responses\RankfreeConnectionError;
use App\Models\LegacyRedirect;
use App\Services\Seo\Publishing\PreservedPaths;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function (): void {
            Route::middleware('web')->group(base_path('routes/seo.php'));
            Route::middleware('web')->group(base_path('routes/rankfree-connections.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // 공개 주소 301 은 예전 그대로 전역 맨 앞에서 한다(세션·쿠키를 만들기 전, 라우트에 안 걸리는 주소도 포함).
        // 이동은 쿼리를 그대로 들고 가므로, 유입 정보(utm)는 도착한 주소의 GET 에서 담으면 충분하다 — 301 응답에서 세션을 열 필요가 없다.
        $middleware->prepend(PreservePublicUrls::class);
        // 어느 화면으로 들어와도 utm 을 세션에 담아 문의까지 따라가게 한다(SEO-SVC-01).
        $middleware->web(append: [CaptureContactUtm::class]);
        $middleware->appendToPriorityList(StartSession::class, CaptureContactUtm::class);
        $middleware->alias(['admin' => EnsureUserIsAdmin::class]);
        // 모델을 찾기 전에 관리자부터 가린다(회원이 없는 id 를 찔러도 404 가 아니라 403).
        $middleware->prependToPriorityList(SubstituteBindings::class, EnsureUserIsAdmin::class);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->dontFlash(['api_key', 'credential_ciphertext', 'current_password']);
        $exceptions->report(function (Throwable $exception): ?bool {
            if (app()->bound('request') && RankfreeConnectionError::handles(request())) {
                Log::warning('rankfree_connection_request_failed', ['exception_type' => $exception::class]);

                return false;
            }

            return null;
        });
        $exceptions->render(function (Throwable $exception, Request $request): ?Response {
            return RankfreeConnectionError::handles($request) ? RankfreeConnectionError::render($exception) : null;
        });
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );

        // PDF 받기 주소를 비로그인으로 바로 열면 로그인·가입 뒤 파일 응답이 아니라 자료실 목록으로 돌아오게 한다.
        $exceptions->render(function (AuthenticationException $e, Request $request): ?Response {
            if (! $request->routeIs('resources.download') || $request->expectsJson()) {
                return null;
            }

            redirect()->setIntendedUrl(route('resources.index'));

            return redirect()->route('login');
        });

        // 라우트 매칭 실패(404) 시에만 레거시 URL 리다이렉트 조회.
        // 정상 트래픽에는 오버헤드 0 (404에서만 DB 1회 조회).
        $exceptions->render(function (NotFoundHttpException $e, Request $request): ?Response {
            try {
                $redirect = LegacyRedirect::resolveFor($request);
            } catch (Throwable) {
                // DB 미가동(마이그레이션 전 등)이면 조용히 기본 404 유지.
                return null;
            }

            if ($redirect === null) {
                return null;
            }

            $redirect->increment('hit_count');

            if ($redirect->status_code === 410) {
                return response()->view('errors.410', [], 410)->header('X-Robots-Tag', 'noindex');
            }

            return redirect(PreservedPaths::encode(PreservedPaths::path($redirect->to_path)), $redirect->status_code);
        });
    })->create();
