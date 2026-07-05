<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $path = ltrim($request->getUri()->getPath(), '/');

        if (!session()->get('isLoggedIn')) {
            $this->pdfEndpointLog('warn', 'Blocked by auth filter: session is not logged in, redirecting to login.', [
                'path' => $path,
                'uri' => (string) $request->getUri(),
                'host' => $request->getUri()->getHost(),
                'base_url' => config('App')->baseURL,
                'has_ci_session_cookie' => $request->getCookie(config('Session')->cookieName) !== null,
                'session_user_id' => session()->get('userId'),
                'session_is_logged_in' => session()->get('isLoggedIn'),
                'referer' => $request->getHeaderLine('Referer'),
                'user_agent' => $request->getUserAgent() ? $request->getUserAgent()->getAgentString() : null,
            ]);

            return redirect()->to('/login')->with('error', 'Please login to continue.');
        }

        $status = session()->get('account_status');
        if ($status === 'suspended' || $status === 'locked') {
            $this->pdfEndpointLog('warn', 'Blocked by auth filter: account status is not allowed, destroying session.', [
                'path' => $path,
                'uri' => (string) $request->getUri(),
                'host' => $request->getUri()->getHost(),
                'session_user_id' => session()->get('userId'),
                'account_status' => $status,
            ]);

            session()->destroy();
            return redirect()->to('/login')->with('error', 'Your account has been ' . $status . '.');
        }

        // Enforce password change
        if (session()->get('must_change_password') === true) {
            if (!in_array($path, ['change-password', 'process-change-password', 'logout'])) {
                $this->pdfEndpointLog('warn', 'Blocked by auth filter: user must change password first.', [
                    'path' => $path,
                    'uri' => (string) $request->getUri(),
                    'session_user_id' => session()->get('userId'),
                ]);

                return redirect()->to('/change-password')->with('info', 'You must change your temporary password before continuing.');
            }
        }

        if ($status === 'pending') {
            // Refresh status dari DB agar tidak stale setelah admin approve
            $userId = session()->get('userId');
            if ($userId) {
                $db = \Config\Database::connect();
                $freshUser = $db->table('users')->select('account_status')->where('id', $userId)->get()->getRow();
                if ($freshUser && $freshUser->account_status !== 'pending') {
                    // Status sudah diupdate oleh admin, sync session dan lanjutkan
                    session()->set('account_status', $freshUser->account_status);
                    return;
                }
            }

            $path = ltrim($request->getUri()->getPath(), '/');
            // Allow them to visit owner registration or logout, block everything else
            if (!in_array($path, ['owner/register-cinema', 'owner/process-registration', 'logout', 'pending-approval'])) {
                $auth = new \App\Libraries\AuthLibrary();
                if ($auth->hasRole('owner')) {
                    $regRepo = new \App\Repositories\CinemaRegistrationRepository();
                    if ($regRepo->findByUserId(session()->get('userId'))) {
                        $this->pdfEndpointLog('warn', 'Blocked by auth filter: pending owner redirected to pending approval.', [
                            'path' => $path,
                            'uri' => (string) $request->getUri(),
                            'session_user_id' => session()->get('userId'),
                            'account_status' => $status,
                        ]);

                        return redirect()->to('/pending-approval');
                    }

                    $this->pdfEndpointLog('warn', 'Blocked by auth filter: pending owner redirected to registration.', [
                        'path' => $path,
                        'uri' => (string) $request->getUri(),
                        'session_user_id' => session()->get('userId'),
                        'account_status' => $status,
                    ]);

                    return redirect()->to('/owner/register-cinema');
                }

                $this->pdfEndpointLog('warn', 'Blocked by auth filter: pending user redirected to pending approval.', [
                    'path' => $path,
                    'uri' => (string) $request->getUri(),
                    'session_user_id' => session()->get('userId'),
                    'account_status' => $status,
                ]);

                return redirect()->to('/pending-approval');
            }
        }

        $this->pdfEndpointLog('info', 'Auth filter passed for ticket PDF endpoint.', [
            'path' => $path,
            'uri' => (string) $request->getUri(),
            'host' => $request->getUri()->getHost(),
            'session_user_id' => session()->get('userId'),
            'account_status' => $status,
            'has_ci_session_cookie' => $request->getCookie(config('Session')->cookieName) !== null,
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Do something here
    }

    private function pdfEndpointLog(string $level, string $message, array $context = []): void
    {
        $path = $context['path'] ?? '';
        if (strpos($path, 'customer/booking/print-tickets') === false) {
            return;
        }

        $context += [
            'raw_http_host' => $_SERVER['HTTP_HOST'] ?? null,
            'raw_request_uri' => $_SERVER['REQUEST_URI'] ?? null,
            'x_forwarded_host' => $_SERVER['HTTP_X_FORWARDED_HOST'] ?? null,
            'x_forwarded_proto' => $_SERVER['HTTP_X_FORWARDED_PROTO'] ?? null,
        ];

        $label = strtoupper($level);
        $line = '[PDF_ENDPOINT][' . $label . '] ' . $message;

        if (!empty($context)) {
            $line .= ' ' . json_encode($context, JSON_UNESCAPED_SLASHES);
        }

        error_log($line);
        @file_put_contents(
            WRITEPATH . 'logs/pdf-endpoint-' . date('Y-m-d') . '.log',
            date('Y-m-d H:i:s') . ' ' . $line . PHP_EOL,
            FILE_APPEND | LOCK_EX
        );

        $ciLevel = $level === 'warn' ? 'warning' : ($level === 'success' ? 'info' : $level);
        log_message($ciLevel, $line);
    }
}
