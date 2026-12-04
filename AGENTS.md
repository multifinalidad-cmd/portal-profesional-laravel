# AGENTS.md — Instrucciones permanentes para OpenCode

- Leer MATRIZ_MAESTRA.md y docs/ESTADO.md al iniciar cada sesión. La matriz define alcance, criterios de aceptación y etapas.
- Actuar como desarrollador senior Laravel. Trabajar sobre el repositorio existente; no reescribir módulos funcionales sin justificación.
- Priorizar entregas funcionales, cambios pequeños y pruebas relevantes. Evitar comprobaciones redundantes; mantener seguridad, integridad y autorización.
- No inventar datos profesionales, credenciales, resultados de pruebas ni funcionalidades implementadas.
- No ejecutar acciones destructivas, contratar servicios, desplegar a producción ni modificar alcance sin autorización explícita.
- Nunca revelar secretos ni versionar .env. No exponer raíz Laravel ni archivos privados.
- Mantener frontend público SSR, responsive, accesible, SEO-friendly y CMS Filament separado. Respetar las decisiones de compatibilidad documentadas.
- Actualizar docs/ESTADO.md y docs/DECISIONES.md al finalizar cada etapa; registrar pruebas, bloqueos y próximos pasos. Mantener docs/DESPLIEGUE.md y docs/MODELO_DATOS.md cuando cambien.
- Si hay contradicción entre requisitos o una limitación real del entorno, explicarla antes de aplicar cambios irreversibles. No sustituir requisitos silenciosamente.
- Al recibir una orden de continuación, ejecutar únicamente la etapa o módulo solicitado y preservar lo ya construido.
- Para conexiones remotas usar siempre la cuenta **multifinalidad-cmd** de GitHub (`https://github.com/multifinalidad-cmd/portal-profesional-laravel.git`). No crear ni cambiar remotos a otras cuentas sin autorización.
