<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Http\Client\ConnectionException;

class MSolutionService
{
    /**
     * Получить базовый HTTP клиент с настройками
     */
    private function getHttpClient()
    {
        $client = Http::timeout(30) // Увеличиваем таймаут до 30 секунд
            ->connectTimeout(10); // Таймаут подключения 10 секунд

        // Для разработки можно отключить проверку SSL (только если APP_ENV=local)
        if (env('APP_ENV') === 'local' && env('MSOL_VERIFY_SSL', true) === false) {
            $client = $client->withoutVerifying();
        }

        return $client;
    }

    /**
     * Выполнить HTTP запрос с повторными попытками
     */
    private function makeRequest(string $method, string $url, array $data = [], array $headers = [], int $retries = 3)
    {
        $attempt = 0;
        $lastException = null;

        while ($attempt < $retries) {
            try {
                $client = $this->getHttpClient();

                if (!empty($headers)) {
                    $client = $client->withHeaders($headers);
                }

                $response = match(strtoupper($method)) {
                    'GET' => $client->get($url),
                    'POST' => $client->post($url, $data),
                    'PUT' => $client->put($url, $data),
                    'DELETE' => $client->delete($url),
                    default => throw new \InvalidArgumentException("Unsupported HTTP method: {$method}")
                };

                // Проверяем успешность запроса
                if ($response->successful()) {
                    return $response;
                }

                // Если ответ неуспешный, логируем и пробуем снова
                Log::warning("MSolution API request failed", [
                    'method' => $method,
                    'url' => $url,
                    'status' => $response->status(),
                    'response' => $response->body(),
                    'attempt' => $attempt + 1
                ]);

                $attempt++;
                if ($attempt < $retries) {
                    sleep(2); // Ждем 2 секунды перед повтором
                }

            } catch (ConnectionException $e) {
                $lastException = $e;
                $attempt++;

                Log::error("MSolution API connection error", [
                    'method' => $method,
                    'url' => $url,
                    'error' => $e->getMessage(),
                    'attempt' => $attempt,
                    'max_retries' => $retries
                ]);

                if ($attempt < $retries) {
                    sleep(2 * $attempt); // Экспоненциальная задержка
                }
            } catch (\Exception $e) {
                Log::error("MSolution API request exception", [
                    'method' => $method,
                    'url' => $url,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);
                throw $e;
            }
        }

        // Если все попытки исчерпаны, выбрасываем исключение
        throw new ConnectionException(
            "Не удалось подключиться к MSolution API после {$retries} попыток. " .
            "Последняя ошибка: " . ($lastException ? $lastException->getMessage() : 'Неизвестная ошибка')
        );
    }

    /**
     * Аутентификация в MSolution API
     */
    public function authenticate()
    {
        try {
            $baseUrl = env('MSOL_BASE_URL');
            $url = sprintf("%s/v1/auth/authenticate", $baseUrl);

            Log::info("MSolution authentication attempt", ['url' => $url]);

            $response = $this->makeRequest('POST', $url, [
                'username' => env('MSOL_USERNAME'),
                'password' => env('MSOL_PASSWORD')
            ]);

            $result = $response->json();

            if (!isset($result['accessToken'])) {
                Log::error("MSolution authentication failed: no access token", ['response' => $result]);
                throw new \Exception("Не удалось получить токен доступа от MSolution API");
            }

            Log::info("MSolution authentication successful");
            return $result;

        } catch (ConnectionException $e) {
            Log::error("MSolution authentication connection error", [
                'error' => $e->getMessage()
            ]);
            throw new \Exception("Ошибка подключения к платежному сервису MSolution. Проверьте доступность сервера и настройки сети.");
        } catch (\Exception $e) {
            Log::error("MSolution authentication error", [
                'error' => $e->getMessage()
            ]);
            throw $e;
        }
    }

    /**
     * Получить ссылку на оплату
     */
    public function getPaymentLink(int|string $amount)
    {
        try {
            // Получаем токен аутентификации
            $authResult = $this->authenticate();
            
            if (!isset($authResult['accessToken'])) {
                throw new \Exception("Не удалось получить токен доступа");
            }

            $getToken = $authResult['accessToken'];
            $baseUrl = env('MSOL_BASE_URL');
            $url = sprintf("%s/v2/e-com/payment/session", $baseUrl);

            Log::info("MSolution payment link request", [
                'amount' => $amount,
                'url' => $url
            ]);

            $response = $this->makeRequest('POST', $url, [
                'amount' => $amount,
                'orderId' => Str::uuid(),
                'redirectUrl' => env('MSOL_REDIRECT_URL', "https://foamarket.az/success"),
                'callBackUrl' => env('MSOL_CALLBACK_URL', "https://webhook.site/b0dd3515-67a0-4c1b-a484-1319caba605c"),
                'terminalId' => env('MSOL_TERMINAL_ID', "10500003"),
                'paymentType' => "DEBIT",
                'currency' => "944",
                'allowSaveCard' => true
            ], [
                'Authorization' => sprintf("Bearer %s", $getToken),
                'Content-Type' => 'application/json'
            ]);

            $result = $response->json();
            Log::info("MSolution payment link created successfully", ['result' => $result]);
            
            return $result;

        } catch (ConnectionException $e) {
            Log::error("MSolution payment link connection error", [
                'error' => $e->getMessage(),
                'amount' => $amount
            ]);
            throw new \Exception("Ошибка подключения к платежному сервису MSolution. Попробуйте позже.");
        } catch (\Exception $e) {
            Log::error("MSolution payment link error", [
                'error' => $e->getMessage(),
                'amount' => $amount
            ]);
            throw $e;
        }
    }

    /**
     * Проверить статус транзакции
     */
    public function checkStatus(string $transaction_id)
    {
        try {
            $authResult = $this->authenticate();
            
            if (!isset($authResult['accessToken'])) {
                throw new \Exception("Не удалось получить токен доступа");
            }

            $getToken = $authResult['accessToken'];
            $baseUrl = env('MSOL_BASE_URL');
            $url = sprintf("%s/v2/e-com/payment/status/%s", $baseUrl, $transaction_id);

            Log::info("MSolution check status request", [
                'transaction_id' => $transaction_id,
                'url' => $url
            ]);

            $response = $this->makeRequest('GET', $url, [], [
                'Authorization' => sprintf("Bearer %s", $getToken),
            ]);

            $result = $response->json();
            Log::info("MSolution status check successful", [
                'transaction_id' => $transaction_id,
                'result' => $result
            ]);

            return $result;

        } catch (ConnectionException $e) {
            Log::error("MSolution check status connection error", [
                'error' => $e->getMessage(),
                'transaction_id' => $transaction_id
            ]);
            throw new \Exception("Ошибка подключения к платежному сервису MSolution при проверке статуса.");
        } catch (\Exception $e) {
            Log::error("MSolution check status error", [
                'error' => $e->getMessage(),
                'transaction_id' => $transaction_id
            ]);
            throw $e;
        }
    }

    /**
     * Диагностика подключения к MSolution API
     * Возвращает детальную информацию о состоянии подключения
     */
    public function diagnose()
    {
        $diagnostics = [
            'base_url' => env('MSOL_BASE_URL'),
            'username_set' => !empty(env('MSOL_USERNAME')),
            'password_set' => !empty(env('MSOL_PASSWORD')),
            'terminal_id' => env('MSOL_TERMINAL_ID'),
            'app_env' => env('APP_ENV'),
            'verify_ssl' => env('MSOL_VERIFY_SSL', true),
            'connection_test' => null,
            'dns_resolution' => null,
            'ssl_certificate' => null,
            'errors' => []
        ];

        // Проверка DNS
        try {
            $host = parse_url(env('MSOL_BASE_URL'), PHP_URL_HOST);
            if ($host) {
                $ip = gethostbyname($host);
                $diagnostics['dns_resolution'] = [
                    'host' => $host,
                    'ip' => $ip,
                    'resolved' => $ip !== $host
                ];
            }
        } catch (\Exception $e) {
            $diagnostics['errors'][] = "DNS resolution error: " . $e->getMessage();
        }

        // Проверка подключения
        try {
            $baseUrl = env('MSOL_BASE_URL');
            $testUrl = sprintf("%s/v1/auth/authenticate", $baseUrl);
            
            $startTime = microtime(true);
            $client = $this->getHttpClient();
            
            // Пробуем простой GET запрос для проверки доступности
            $response = $client->timeout(5)->get($testUrl);
            $endTime = microtime(true);
            
            $diagnostics['connection_test'] = [
                'url' => $testUrl,
                'status_code' => $response->status(),
                'response_time' => round(($endTime - $startTime) * 1000, 2) . 'ms',
                'reachable' => $response->status() > 0,
                'error' => null
            ];
        } catch (ConnectionException $e) {
            $diagnostics['connection_test'] = [
                'url' => $testUrl ?? 'N/A',
                'reachable' => false,
                'error' => $e->getMessage(),
                'error_code' => $e->getCode()
            ];
            $diagnostics['errors'][] = "Connection error: " . $e->getMessage();
        } catch (\Exception $e) {
            $diagnostics['connection_test'] = [
                'url' => $testUrl ?? 'N/A',
                'reachable' => false,
                'error' => $e->getMessage()
            ];
            $diagnostics['errors'][] = "Unexpected error: " . $e->getMessage();
        }

        // Проверка SSL сертификата
        try {
            $host = parse_url(env('MSOL_BASE_URL'), PHP_URL_HOST);
            if ($host) {
                $context = stream_context_create([
                    'ssl' => [
                        'capture_peer_cert' => true,
                        'verify_peer' => false,
                        'verify_peer_name' => false
                    ]
                ]);
                
                $socket = @stream_socket_client(
                    "ssl://{$host}:443",
                    $errno,
                    $errstr,
                    5,
                    STREAM_CLIENT_CONNECT,
                    $context
                );
                
                if ($socket) {
                    $cert = stream_context_get_params($socket)['options']['ssl']['peer_certificate'];
                    $certInfo = openssl_x509_parse($cert);
                    fclose($socket);
                    
                    $diagnostics['ssl_certificate'] = [
                        'valid' => true,
                        'subject' => $certInfo['subject']['CN'] ?? 'N/A',
                        'issuer' => $certInfo['issuer']['CN'] ?? 'N/A',
                        'valid_from' => date('Y-m-d', $certInfo['validFrom_time_t']),
                        'valid_to' => date('Y-m-d', $certInfo['validTo_time_t']),
                        'expired' => time() > $certInfo['validTo_time_t']
                    ];
                } else {
                    $diagnostics['ssl_certificate'] = [
                        'valid' => false,
                        'error' => "Could not connect: {$errstr} (Code: {$errno})"
                    ];
                }
            }
        } catch (\Exception $e) {
            $diagnostics['ssl_certificate'] = [
                'valid' => false,
                'error' => $e->getMessage()
            ];
        }

        return $diagnostics;
    }
}