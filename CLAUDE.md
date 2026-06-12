# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Panoramica

Installazione Joomla! 6.1.1 CMS per fonderiabertoni.it. Nessun build system, nessun test framework, nessun linting configurato: il progetto è un CMS PHP con estensioni.

**Requisiti:** PHP 8.3+, MySQL/MariaDB, Apache con mod_rewrite.

## Avvio locale

Joomla non ha script di avvio. Necessari:
1. PHP 8.3+ + MySQL locale
2. Virtual host che punti a `/Users/francesco/Code/fonderiabertoni/`
3. Credenziali DB in `configuration.php` (host: localhost, db: h1311381_fonderiabertoni2026, prefix: c3d3g_)
4. `.htaccess` già configurato con SEF rewrite

CLI Joomla disponibile: `php cli/joomla.php`

## Struttura chiave

Ignorare `/old/` (backup Joomla 3.10), `/tmp/`, `/cache/` e il file zip backup nella root.

| Directory | Scopo |
|-----------|-------|
| `templates/yootheme/` | Template principale (YooTheme Pro premium) |
| `templates/yootheme_sito/` | Variante personalizzata del template |
| `plugins/system/forsef/` | Plugin SEO 4SEF (URL rewriting avanzato) |
| `plugins/system/yootheme/` | Integrazione YooTheme |
| `administrator/` | Backend admin panel |
| `language/overrides/` | Override personalizzate delle traduzioni |
| `libraries/src/` | Core MVC framework Joomla (non modificare) |
| `libraries/vendor/` | Dipendenze Composer (non modificare) |

## Architettura MVC

Joomla usa un pattern MVC con Service Locator:

```php
$app = Factory::getApplication();
$db  = Factory::getDbo();
$container = Factory::getContainer();
```

- **Componenti** (`/components/`, `/administrator/components/`): logica principale MVC
- **Plugin** (`/plugins/`): si agganciano agli eventi del lifecycle tramite `DispatcherInterface`
- **Moduli** (`/modules/`): blocchi di presentazione riutilizzabili
- **Template** (`/templates/`): layout e theming

Namespace PHP: `Joomla\CMS\` per il core, `Weeblr\Forsef\` per 4SEF.

## Sviluppo custom

Per customizzazioni del template: modificare `templates/yootheme_sito/` (non `templates/yootheme/` che è il core del plugin premium).

Per override di layout componente: creare file in `templates/{nome}/html/{com_nome}/{view}/`.

Per override di traduzioni: aggiungere file `.ini` in `language/overrides/`.

## Estensioni premium installate

- **YooTheme Pro** (template + page builder): template attivo, gestito via admin
- **4SEF by Weeblr** (v3.0.1.698): SEO e URL management, configurato via `com_forsef`
- **JCE Editor**: editor HTML avanzato, sostituisce TinyMCE

## Entry points

- Frontend: `index.php`
- Backend: `administrator/index.php`
- REST API: `api/index.php`
- CLI: `cli/joomla.php`

## Configurazione

`configuration.php` contiene tutte le impostazioni runtime (DB, SMTP, SEF, cache). Non va committato con credenziali reali. SMTP configurato su Aruba (vu000816.arubabiz.net:587), email: info@fonderiabertoni.it.
