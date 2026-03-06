# AI Content Generator Pro v1.2.2

Sistema completo de generación de contenido con IA para WordPress, con optimización avanzada de tokens, componentes HeroUI y análisis SEO integrado.

## Requisitos Obligatorios

- **WordPress 6.0+** (obligatorio)
- **PHP 8.0+** (obligatorio)
- MySQL 5.7+

## Instalación

1. Sube la carpeta `ai-content-generator-pro` a `/wp-content/plugins/`
2. Activa el plugin desde el menú "Plugins" de WordPress
3. Ve a "AI Generator" > "APIs Externas" para configurar tus proveedores
4. Comienza a generar contenido optimizado

## Características Principales

### 🎯 Sistema de Optimización de Tokens
- **Estimación precisa** de tokens antes de cada solicitud
- **Optimización automática** de prompts para reducir consumo
- **Configuración óptima** por tipo de contenido
- **Seguimiento de costos** en tiempo real
- **Historial detallado** de uso por modelo

### 🔒 Seguridad Avanzada
- Nonce verification en todas las solicitudes AJAX
- Sanitización de inputs
- Rate limiting para prevenir abuso
- Validación de API keys
- Logs de seguridad detallados

### 📊 Panel de Control Completo

| Sección | Descripción |
|---------|-------------|
| **Dashboard** | Resumen general con KPIs |
| **APIs Externas** | Gestión de proveedores de IA |
| **Modelos LLM** | Configuración y selección de modelos |
| **Contenido** | Generador de contenido con IA |
| **Blogs** | Generador de artículos completos |
| **Plantillas** | CRUD de plantillas personalizadas |
| **Historial** | Estadísticas de uso y costos |
| **Sistema** | Diagnóstico y mantenimiento |
| **Configuración** | Ajustes avanzados |
| **Logs** | Visor de logs del sistema |

### 🤖 Proveedores Soportados

- **OpenAI** (GPT-4, GPT-4 Turbo, GPT-3.5 Turbo)
- **Anthropic** (Claude 3 Opus, Sonnet, Haiku)
- **Google AI** (Gemini Pro, Gemini Ultra)
- **Groq** (Llama 2, Mixtral)

### ⚡ Optimización Inteligente

```php
// Configuración óptima por tipo de contenido
$optimal_config = $token_optimizer->get_optimal_config('blog_post');

// Resultado:
[
    'max_tokens' => 8000,
    'temperature' => 0.8,
    'top_p' => 0.9,
    'frequency_penalty' => 0.3,
    'presence_penalty' => 0.5,
]
```

### 💰 Costos por Modelo (USD/1K tokens)

| Modelo | Input | Output |
|--------|-------|--------|
| GPT-4 | $0.03 | $0.06 |
| GPT-4 Turbo | $0.01 | $0.03 |
| GPT-3.5 Turbo | $0.0005 | $0.0015 |
| Claude 3 Opus | $0.015 | $0.075 |
| Claude 3 Sonnet | $0.003 | $0.015 |
| Gemini Pro | $0.00025 | $0.0005 |

## Estructura del Plugin

```
ai-content-generator-pro/
├── ai-content-generator-pro.php    # Archivo principal
├── README.md                        # Documentación
├── admin/
│   ├── class-admin.php             # Gestión de menús
│   ├── class-ajax.php              # Handler AJAX
│   ├── class-settings.php          # Gestión de opciones
│   └── class-meta-box.php          # Meta box en posts
├── includes/
│   ├── class-token-optimizer.php   # Optimización de tokens
│   ├── class-system-logger.php     # Sistema de logs
│   ├── class-security.php          # Seguridad avanzada
│   ├── class-api-manager.php       # Gestión de APIs
│   ├── class-content-generator.php # Generador de contenido
│   ├── class-seo-optimizer.php     # Análisis SEO
│   ├── class-heroui-icons.php      # Iconos SVG
│   └── ...                         # Más clases
├── templates/admin/
│   ├── main-page.php               # Dashboard
│   ├── apis-page.php               # APIs Externas
│   ├── models-page.php             # Modelos LLM
│   ├── content-page.php            # Generador contenido
│   ├── blogs-page.php              # Blog Generator
│   ├── templates-page.php          # Plantillas
│   ├── history-page.php            # Historial
│   ├── system-page.php             # Sistema
│   ├── settings-page.php           # Configuración
│   └── logs-page.php               # Logs
└── assets/
    ├── css/heroui-components.css   # Estilos HeroUI (419 líneas)
    └── js/heroui-components.js     # Componentes JS (178 líneas)
```

## Características PHP 8.0

- **Typed Properties**: `private static ?ClassName $instance = null;`
- **Return Types**: `: void`, `: array`, `: string`, `: bool`, `: mixed`
- **Union Types**: `array|WP_Error`
- **Nullable Types**: `?string`, `?int`, `?array`

## API Hooks

```php
// Obtener optimizador de tokens
$optimizer = aicgp_get_token_optimizer();

// Obtener logger
$logger = aicgp_get_logger();

// Estimar tokens
$tokens = $optimizer->estimate_tokens($text);

// Obtener configuración óptima
$config = $optimizer->get_optimal_config('blog_post');

// Log de eventos
$logger->info('Mensaje de información', 'category');
$logger->error('Error ocurrido', 'api', ['context' => 'data']);
```

## Changelog

### v1.2.2
- ✅ Nueva clase `AICGP_Security` para seguridad avanzada
- ✅ Rate limiting para prevenir abuso
- ✅ Validación mejorada de API keys
- ✅ Nonce verification en todas las operaciones
- ✅ Sanitización robusta de inputs
- ✅ Logs de seguridad detallados

### v1.2.1
- ✅ Actualizado para **WordPress 6.0** y **PHP 8.0** (obligatorio)
- ✅ Nuevo **Sistema de Optimización de Tokens**
- ✅ Nuevo **Sistema de Logs** completo
- ✅ Nueva página **APIs Externas** con gestión de proveedores
- ✅ Nueva página **Modelos LLM** con comparativa de costos
- ✅ Nueva página **Contenido** con generador interactivo
- ✅ Nueva página **Blogs** con generador de artículos
- ✅ Nueva página **Plantillas** con CRUD completo
- ✅ Nueva página **Historial** con gráficos de uso
- ✅ Nueva página **Sistema** con diagnóstico
- ✅ Nueva página **Configuración** avanzada
- ✅ Nueva página **Logs** con filtros y exportación
- ✅ Tipado estricto PHP 8.0 con return types
- ✅ Estimación de costos en tiempo real
- ✅ 50+ componentes HeroUI optimizados

## Autor

**Cristian Mayor**
https://cristianmayor.com

## Soporte

Para soporte técnico, visita: https://heroui.io/support

## Licencia

GPL-2.0+
