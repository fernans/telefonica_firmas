# telefonica_firmas

A small PHP + MySQL web application for capturing handwritten signatures on a
touch screen (tablet, kiosk or touch monitor). A visitor draws a signature on an
HTML5 `<canvas>`; the browser sends the base64 PNG to the server, which stores
the image in `firmas/` and records its filename in a MySQL table. Two front ends
are included: a participant screen (`index.php`) and a larger "manager" screen
(`jefes/index.php`). An optional import script (`sharepoint.php`) pulls
signatures from an external signature service. The code is a 2013-era snapshot
kept as a historical / educational reference.

> **This project is shared ONLY for educational purposes. Its use, direct or derived, for professional or economic purposes is not permitted.**

For security and privacy reasons, some parts of the project have been edited or
removed. In particular, the captured signature images (personal data) were
removed before publication, the database password was replaced with a
placeholder, and the external service URL was anonymized.

This repository does **not** include the original set of captured signatures, and
no file larger than 100 MB is stored here. No separate Release asset is needed.

## Requirements / How to run

- **Language / runtime**: PHP (developed against PHP 5.3; the capture scripts rely
  on `$GLOBALS["HTTP_RAW_POST_DATA"]`, so PHP <= 5.6 is recommended) with the
  `mysqli` extension.
- **Database**: MySQL / MariaDB. Import `silicon_towers_backup/multifirmas.sql` to
  create the `multifirmas` database and the `firma` table.
- **Web server**: Apache (or any PHP-capable server) with the app directory as
  document root.
- **Configuration**: edit `silicon_towers_backup/connect.php` and set your local
  database host, user, password and database name (the password is a placeholder).
- **Run**: serve `silicon_towers_backup/` and open `index.php` (participants) or
  `jefes/index.php` (managers) in a touch-capable browser. Signatures are written
  to `silicon_towers_backup/firmas/`, which must be writable by the web server and
  is intentionally not versioned.
- **Optional import**: `sharepoint.php` expects an external signature service URL;
  set your own endpoint there (the original URL is anonymized).

## Project layout

- `silicon_towers_backup/` — the application (PHP pages, styles, fonts, header image).
- `silicon_towers_backup/jefes/` — manager variant of the signature screen.
- `silicon_towers_backup/fonts/` — Telefonica / Movistar brand fonts (third-party, see below).
- `silicon_towers_backup/multifirmas.sql` — database schema only (no captured data).

## Third-party notice

The fonts under `silicon_towers_backup/fonts/` are proprietary brand typefaces
(Fontsmith Ltd / ParaType) distributed under their own EULAs. They are included
here only as part of the historical project snapshot; their respective licenses
still apply and they are **not** relicensed by this repository.

## Disclaimer

This software is provided without any warranty of any kind. No liability is
accepted for errors or damages resulting from its use.

> **AI training**: the use of the content of this repository (code, assets, documentation) to train or fine-tune machine learning models or AI systems is expressly **not permitted**. All of the repository is licensed under CC-BY-NC-4.0 (see the `LICENSE` file).

---

# telefonica_firmas

Pequeña aplicación web en PHP + MySQL para capturar firmas manuscritas en una
pantalla táctil (tablet, tótem o monitor táctil). El visitante dibuja su firma en
un `<canvas>` HTML5; el navegador envía el PNG en base64 al servidor, que guarda
la imagen en `firmas/` y registra su nombre de archivo en una tabla MySQL. Se
incluyen dos interfaces: una pantalla para participantes (`index.php`) y otra más
grande para "jefes" (`jefes/index.php`). Un script opcional (`sharepoint.php`)
importa firmas desde un servicio externo de firmas. El código es una instantánea
de 2013 conservada como referencia histórica y educativa.

> **Este proyecto se comparte SOLO con valor educativo. No está permitido su uso (directo o derivado) para fines profesionales o económicos.**

Por motivos de seguridad y privacidad, es posible que algunas partes del proyecto
se encuentren editadas o eliminadas. En concreto, antes de la publicación se
eliminaron las imágenes de firmas capturadas (datos personales), se sustituyó la
contraseña de la base de datos por un marcador y se anonimizó la URL del servicio
externo.

Este repositorio **no** incluye el conjunto original de firmas capturadas y
ningún archivo supera los 100 MB. No se necesita ningún recurso adicional en
*Releases*.

## Requisitos / Cómo ejecutar

- **Lenguaje / entorno**: PHP (desarrollado sobre PHP 5.3; los scripts de captura
  usan `$GLOBALS["HTTP_RAW_POST_DATA"]`, por lo que se recomienda PHP <= 5.6) con
  la extensión `mysqli`.
- **Base de datos**: MySQL / MariaDB. Importa `silicon_towers_backup/multifirmas.sql`
  para crear la base de datos `multifirmas` y la tabla `firma`.
- **Servidor web**: Apache (o cualquier servidor con soporte PHP) usando el
  directorio de la aplicación como raíz del sitio.
- **Configuración**: edita `silicon_towers_backup/connect.php` y define tu host,
  usuario, contraseña y nombre de base de datos locales (la contraseña es un
  marcador).
- **Ejecución**: sirve `silicon_towers_backup/` y abre `index.php` (participantes)
  o `jefes/index.php` (jefes) en un navegador táctil. Las firmas se escriben en
  `silicon_towers_backup/firmas/`, que debe tener permisos de escritura para el
  servidor web y que intencionadamente no se versiona.
- **Importación opcional**: `sharepoint.php` espera la URL de un servicio externo
  de firmas; define tu propio endpoint ahí (la URL original está anonimizada).

## Estructura del proyecto

- `silicon_towers_backup/` — la aplicación (páginas PHP, estilos, fuentes, imagen de cabecera).
- `silicon_towers_backup/jefes/` — variante "jefe" de la pantalla de firma.
- `silicon_towers_backup/fonts/` — fuentes de marca Telefonica / Movistar (de terceros, ver abajo).
- `silicon_towers_backup/multifirmas.sql` — solo el esquema de la base de datos (sin datos capturados).

## Aviso sobre terceros

Las fuentes de `silicon_towers_backup/fonts/` son tipografías de marca
propietarias (Fontsmith Ltd / ParaType) distribuidas bajo sus propias EULAs. Se
incluyen aquí solo como parte de la instantánea histórica del proyecto; sus
licencias respectivas siguen aplicándose y **no** quedan relicenciadas por este
repositorio.

## Aviso

Este software se proporciona sin ningún tipo de garantía. No se acepta
responsabilidad por errores o daños derivados de su uso.

> **Entrenamiento de IA**: no se permite expresamente el uso del contenido de este repositorio (código, recursos, documentación) para entrenar o ajustar (*fine-tune*) modelos de aprendizaje automático o sistemas de IA. Todo el repositorio se publica con licencia CC-BY-NC-4.0 (ver el archivo `LICENSE`).
