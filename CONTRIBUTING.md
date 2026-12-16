# Cómo contribuir a Khee Pay

¡Gracias por tu interés! Khee Pay es software libre (AGPL-3.0); al contribuir aceptas que tu aporte se publique bajo la misma licencia.

## Antes de empezar

- Revisa los [issues](../../issues) abiertos o abre uno para discutir cambios grandes antes de programar.
- **Vulnerabilidades**: no abras un issue público; sigue [SECURITY.md](SECURITY.md).
- Respeta el [Código de conducta](CODE_OF_CONDUCT.md).

## Entorno de desarrollo

```bash
git clone https://github.com/OWNER/REPO.git khee-pay && cd khee-pay
./khee.sh install        # elige el modo local
```

Para el backend en modo desarrollo usa `ENV=development` y `PEY_MODE=mock` (simula pey, sin dinero real). Hay un botón de "simular pago" disponible solo en `mock`.

## Pruebas

Obligatorias antes de abrir un PR:

```bash
docker build --target test -t khee-api-test backend
docker run --rm khee-api-test
php -l archivo.php                 # cada PHP que cambies
node --check assets/js/archivo.js  # cada JS que cambies
shellcheck khee.sh                 # si tocaste el instalador
```

Escribe la prueba primero cuando corrijas un error o añadas una regla (`backend/tests/`). Los cambios que toquen aislamiento entre negocios, firmas de webhook o permisos **deben** incluir pruebas.

## Estilo

- Python: tipado, funciones pequeñas, errores explícitos, sin secretos en el código. Mensajes al usuario en español.
- PHP: sin lógica de negocio; el frontend solo presenta y delega a la API. Escapa toda salida (`htmlspecialchars`).
- Prefiere crear objetos nuevos a mutar los existentes; archivos enfocados (menos de ~800 líneas).
- Nunca registres en logs API keys, `whsec_`, JWT ni CLABEs completas.

## Commits y Pull Requests

- Mensajes con [Conventional Commits](https://www.conventionalcommits.org/): `feat:`, `fix:`, `docs:`, `test:`, `refactor:`, `chore:`, `ci:`.
- Un PR por cambio lógico, con descripción de qué y por qué, y cómo lo probaste.
- El CI debe pasar (pruebas, sintaxis y escaneo de secretos).
- No incluyas `.env`, llaves, respaldos ni credenciales del túnel. Si accidentalmente subes un secreto, **rótalo** aunque lo borres del historial.

## Documentación

Si cambias el comportamiento visible, actualiza el README o `docs/`. Las capturas van en `docs/img/` y no deben mostrar datos reales de clientes.
