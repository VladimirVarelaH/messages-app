<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

# Messages App

Aplicación web desarrollada en [Laravel](https://laravel.com/) para la gestión y envío de mensajes a través de múltiples servicios (Slack, Telegram, Discord, WhatsApp).

## Características

- Autenticación de usuarios (registro, login, recuperación de contraseña)
- Gestión de contactos y mensajes
- Integración con servicios externos: Slack, Telegram, Discord, WhatsApp
- API RESTful y rutas web
- Pruebas unitarias y funcionales con Pest
- Migraciones para la base de datos


## Instalación

1. Clona el repositorio:
```sh
git clone <url-del-repositorio>
cd messages-app
```

2. Instala dependencias:
```sh
composer install
npm install
```

3. Copia el archivo de entorno y configura tus variables:

```sh
cp .env.example .env
php artisan key:generate
   ```

4. Ejecuta migraciones y seeders:
```sh
php artisan migrate
```

5. Inicia el servidor de desarrollo:
```sh
php artisan serve --port=8080
```

## Pruebas

Ejecuta las pruebas con Pest:
```sh
php artisan test
```

## Configuración del Bot de Telegram 🤖

1. Crea un nuevo bot usando [BotFather](https://t.me/BotFather) en Telegram:
   - Escribe `/start` y luego `/newbot`.
   - Asigna un nombre y un **username único** (debe terminar en `bot`, como `DoeBot`).
   - BotFather te proporcionará un **token de acceso (bot token)** y una **url (bot url)**.

2. Copia las variables y pegalas en el .env
3. Detén la ejecución, borra el caché y vuelve a ejecutar la aplicación
```sh
php artisan config:clear
php artisan serve --port=8080
``` 

## Rutas personalizadas

### Web (`routes/web.php`)
- GET  /send → formulario de envío de mensajes (`messages.create`)
- POST /send → enviar mensaje (`messages.store`)
- GET  /sent → ver mensajes enviados (`messages.sent`)
- GET  /contacts → listar contactos (`contacts.index`)
- POST /contacts/sync/telegram → sincronizar contactos desde Telegram (`contacts.sync.telegram`)
- GET  /file/{filename} → descargar/visualizar archivo adjunto (`messages.file`)

### API (`routes/api.php`)
- POST /api/send → enviar mensajes vía API (`messages.api.store`)

## Uso
Para comenzar a usar la aplicación se deben seguir los siguientes pasos
1. Ve a *[Contacts](http://127.0.0.1:8080/contacts)*
2. Presiona en *Register new contact*, esto te redigirá a tu bot
3. Comienza un chat con el bot, así Telegram alacenará el ID de tu cuenta
4. Vuelve a la plataforma y presiona *Sync Telegram Contacts*
5. Una vez que puedas ver el ID de tu cuenta puedes copiarlo y llevarlo a *[Send](http://127.0.0.1:8080/send)*
6. Slecciona *Telegram* en *Plataforma*, pega el ID de la cuenta en *Destinatarios* y completa tu mensaje.
7. Podrás verificar el estado de tu mensaje enviado desde la vista de *[Sent](http://127.0.0.1:8080/sent)*  
*Los mensajes también quedan registrados en el archivo `laravel.log` mediante el Logger de Laravel*

## Uso de la API
Hay un archivo `requests.http` que ta tiene todo preparado para enviar mensajes via API, el sistema reconoce el llamado desde la API por sus encabezados y gestiona la respuesta en formato JSON
```http
POST http://localhost:8080/api/send HTTP/1.1
Content-Type: application/json
Accept: application/json


{
  "platform": "telegram",
  "recipients": ["7819500185", "1234567890"],
  "content": "Hello from MediaMob"
}
```

## Consideraciones
* Los mensajes sólo se envían realmente via **Telegram**, las demás sólo se almacenan en la DB y en el archivo de logs.
* El usuario sólo podrá ver los mensajes enviados por él dentro de la aplicación.
* Los mensajes enviados por vía API sólo son visibles en la DB, ya que son mensajes anónimos que no pertenecen a nigún usuario.

## Arquitectura y Patrones de Diseño
Para la gestión del envío de mensajes se implementó el patrón Factory + Strategy, recomendado en el enunciado del challenge.

### Strategy
* Se definió una interfaz común `MessageServiceInterface` con los métodos `sendMessage` y `sendMassMessage`.
* Cada servicio de mensajería (`TelegramService`, `WhatsAppService`, `DiscordService`, `SlackService`) implementa esta interfaz con su propia lógica.
* Esto asegura bajo acoplamiento y permite extender fácilmente la aplicación añadiendo nuevos servicios sin modificar el resto del código.

### Factory
* La clase `MessageServiceFactory` centraliza la creación de instancias de servicios según la plataforma solicitada.
* De esta forma, el controlador solo necesita pedirle a la fábrica el servicio adecuado, sin preocuparse por los detalles de implementación.

### Ejemplo
```php
// Interfaz común
interface MessageServiceInterface {
    public function sendMessage(string $recipient, string $content, ?string $filePath = null): bool;
    public function sendMassMessage(array $recipients, string $content, ?string $filePath = null): bool;
}

// Implementación de un servicio real (Telegram)
class TelegramService implements MessageServiceInterface {
    public function sendMessage(string $recipient, string $content, ?string $filePath = null): bool {
        // Llamada a la API de Telegram
    }
    public function sendMassMessage(array $recipients, string $content, ?string $filePath = null): bool {
        foreach ($recipients as $recipient) {
            $this->sendMessage($recipient, $content, $filePath);
        }
        return true;
    }
}

// Factory para seleccionar el servicio
class MessageServiceFactory {
    public static function make(string $platform): MessageServiceInterface {
        return match($platform) {
            'telegram' => new TelegramService(),
            'whatsapp' => new WhatsAppService(),
            'discord'  => new DiscordService(),
            'slack'    => new SlackService(),
            default    => throw new \Exception("Plataforma no soportada: {$platform}"),
        };
    }
}
```
### Beneficios
* **Extensibilidad:** añadir un nuevo servicio solo requiere crear una clase que implemente la interfaz y registrarla en la fábrica.
* **Mantenibilidad:** el código de los controladores permanece limpio, ya que no contienen lógica de selección ni detalles de implementación.
* **Buenas prácticas:** se asegura separación de responsabilidades y se favorece el bajo acoplamiento.

## Sistema de Autenticación
Para la autenticación de usuarios se utilizó [Laravel Breeze](https://laravel.com/docs/11.x/starter-kits#laravel-breeze), ya que es un starter kit liviano y sencillo que provee:
* Autenticación básica con login, registro, restablecimiento de contraseña y verificación de email.
* Vistas minimalistas con Blade y TailwindCSS listas para usar.
* Integración simple con el sistema de rutas y controladores de Laravel.
* Mayor flexibilidad para extender o personalizar el flujo de autenticación.

La decisión de usar Breeze en lugar de Jetstream o Fortify se tomó porque:
* **Jetstream** incluye funcionalidades más avanzadas (equipos, perfiles, API tokens) que no eran necesarias para este challenge y agregarían complejidad innecesaria.
* **Fortify** provee solo el backend de autenticación, por lo que habría que construir desde cero las vistas y lógica de frontend.
* **Breeze** ofrece un balance ideal: autenticación lista para usar, integración directa con Blade y Tailwind, y simplicidad para personalizar según lo requerido.
En este proyecto se instaló Breeze con las vistas basadas en Blade, las cuales se integraron al flujo de navegación de la aplicación (`/login`, `/register`, `/forgot-password`, etc.).
## Mejoras
En fiunción del tiempo no se agregaron todas las funcionalidades deseadas, pero se podrían implementar las siguientes funcionalidades en un futuro:
* Sistema de roles, con un administrador que monitoreé el trabajo realizado con la plataforma.
* Integración con Slack y Discord, por lo que vi el envío vía API no es tan complejo, pero por un problema con el sistema para adjuntar archivos a los mensajes en Slack desistí de su integración.
* La integración con WhatsApp es un poco más compleja, ya que se necesitaría una cuenta verificada para añadir una aplicación a Meta, desde esta aplicación se debería generar un Template de notificación y solicitar su aprobación por parte de Meta.
* Jobs de sincronización de contactos y Queues para envío masivo de mensajes.
* Con esto se podría generar una solución robusta que no dependa de soluciones de terceros, evitando que la aplicación pueda ser bloqueada por SPAM.

## Licencia

Este proyecto está bajo la licencia MIT.

---

Desarrollado con ❤️ usando Laravel.