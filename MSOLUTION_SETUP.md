# Настройка MSolution Payment Service

## Переменные окружения

Добавьте следующие переменные в ваш `.env` файл:

```env
# MSolution API настройки
MSOL_BASE_URL=https://payment.msolution.az/eComIntegration/api
MSOL_USERNAME=your_username
MSOL_PASSWORD=your_password
MSOL_TERMINAL_ID=10500003
MSOL_REDIRECT_URL=https://foamarket.az/success
MSOL_CALLBACK_URL=https://webhook.site/b0dd3515-67a0-4c1b-a484-1319caba605c

# Для разработки: отключить проверку SSL (только для local окружения)
# MSOL_VERIFY_SSL=false
```

## Решение проблем с подключением

### Ошибка: "Failed to connect to payment.msolution.az port 443"

#### 1. Проверка доступности сервера

Выполните в терминале:
```bash
curl -v https://payment.msolution.az/eComIntegration/api/v1/auth/authenticate
```

Или проверьте через браузер доступность URL.

#### 2. Проблемы с SSL сертификатом

Если у вас проблемы с SSL сертификатом в локальной среде разработки:

1. Установите в `.env`:
   ```env
   APP_ENV=local
   MSOL_VERIFY_SSL=false
   ```

2. **ВНИМАНИЕ**: Никогда не отключайте проверку SSL в production!

#### 3. Проблемы с файрволом/прокси

Если вы находитесь за корпоративным файрволом или прокси:

1. Настройте прокси для cURL в `php.ini` или через переменные окружения
2. Проверьте, что порт 443 открыт для исходящих соединений

#### 4. Увеличение таймаута

Таймауты уже настроены в коде:
- Таймаут подключения: 10 секунд
- Общий таймаут запроса: 30 секунд
- Количество повторных попыток: 3

Если нужно изменить, отредактируйте `MSolutionService.php`.

#### 5. Проверка DNS

Убедитесь, что домен `payment.msolution.az` разрешается корректно:

```bash
nslookup payment.msolution.az
ping payment.msolution.az
```

## Логирование

Все ошибки логируются в `storage/logs/laravel.log`. Для отладки проверьте:

```bash
tail -f storage/logs/laravel.log
```

Или используйте:
```bash
php artisan tail
```

## Тестирование подключения

Используйте встроенный эндпоинт диагностики для проверки подключения:

**URL**: `GET /order/diagnose-msol`

Этот эндпоинт выполняет полную диагностику:
- Проверяет настройки переменных окружения
- Проверяет DNS разрешение
- Тестирует подключение к серверу MSolution
- Проверяет SSL сертификат
- Предоставляет рекомендации по решению проблем

**Пример использования:**
```bash
# Через браузер (требует авторизации)
http://fm.test/order/diagnose-msol

# Через curl
curl -X GET http://fm.test/order/diagnose-msol \
  -H "Cookie: laravel_session=your_session_token"
```

**Пример ответа:**
```json
{
  "success": true,
  "diagnostics": {
    "base_url": "https://payment.msolution.az/eComIntegration/api",
    "username_set": true,
    "password_set": true,
    "dns_resolution": {
      "host": "payment.msolution.az",
      "ip": "185.xxx.xxx.xxx",
      "resolved": true
    },
    "connection_test": {
      "url": "https://payment.msolution.az/eComIntegration/api/v1/auth/authenticate",
      "reachable": false,
      "error": "cURL error 7: Failed to connect..."
    }
  },
  "recommendations": [
    "Сервер MSolution недоступен. Проверьте:",
    "  - Доступность сервера payment.msolution.az",
    "  - Настройки файрвола/прокси"
  ]
}
```

## Частые проблемы

### Проблема: "Couldn't connect to server"
**Решение**: 
- Проверьте доступность сервера MSolution
- Убедитесь, что нет блокировки файрволом
- Проверьте настройки прокси

### Проблема: SSL certificate verify failed
**Решение**:
- Для разработки: установите `MSOL_VERIFY_SSL=false` и `APP_ENV=local`
- Для production: обновите сертификаты CA или свяжитесь с поддержкой MSolution

### Проблема: Timeout
**Решение**:
- Проверьте скорость интернет-соединения
- Убедитесь, что сервер MSolution доступен
- Увеличьте таймауты в коде (если необходимо)

## Контакты поддержки

Если проблема не решается, обратитесь в поддержку MSolution с информацией:
- URL запроса
- Время ошибки
- Логи из `storage/logs/laravel.log`
- Результат проверки доступности сервера

