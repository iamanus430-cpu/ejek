# Estrategia de Branching

Para la gestión del control de versiones de este proyecto, se ha adoptado una estrategia de branching inspirada en **GitFlow**, adaptada para mantener un flujo de trabajo claro y eficiente. Esta estrategia define el propósito de cada rama y cómo deben interactuar entre sí para garantizar la estabilidad del código y facilitar el desarrollo de nuevas funcionalidades y la corrección de errores.

## Ramas Principales

### `master` (o `main`)

*   **Propósito:** Contiene el código de producción, es decir, la versión estable y desplegada de la aplicación. Todo el código en esta rama debe estar siempre listo para ser liberado.
*   **Protección:** Esta rama debe estar protegida y solo se permite la fusión de ramas `hotfix/*` o `release/*` (aunque `release/*` no se simula en este ejemplo, se menciona para una estrategia GitFlow completa).
*   **Historial:** Los commits en `master` representan versiones liberadas del software.

### `develop`

*   **Propósito:** Contiene el código de desarrollo más reciente. Es la rama donde se integran todas las nuevas funcionalidades y correcciones antes de ser consideradas para una futura liberación.
*   **Base:** Las ramas de nuevas funcionalidades (`feature/*`) se crean a partir de `develop` y se fusionan de nuevo en ella.
*   **Estabilidad:** Aunque es una rama de desarrollo, se busca mantenerla lo más estable posible para permitir pruebas continuas.

## Ramas de Soporte

### `feature/*`

*   **Propósito:** Se utilizan para desarrollar nuevas funcionalidades o mejoras no triviales. Cada nueva funcionalidad debe tener su propia rama `feature`.
*   **Creación:** Se crean a partir de `develop`.
*   **Fusión:** Una vez que la funcionalidad está completa y probada, se fusiona de nuevo en `develop`.
*   **Nomenclatura:** `feature/nombre-de-la-funcionalidad` (ejemplo: `feature/nueva-funcionalidad-login`).

### `hotfix/*`

*   **Propósito:** Se utilizan para corregir errores críticos en la rama `master` (producción) de forma inmediata, sin esperar al ciclo de desarrollo normal.
*   **Creación:** Se crean directamente a partir de `master`.
*   **Fusión:** Una vez que la corrección está implementada y probada, se fusiona tanto en `master` (para desplegar la corrección) como en `develop` (para asegurar que la corrección se incluya en futuras versiones).
*   **Nomenclatura:** `hotfix/descripcion-del-bug` (ejemplo: `hotfix/fix-bug-critico`).

## Flujo de Trabajo

1.  **Inicio de una Nueva Funcionalidad:**
    *   Desde `develop`, se crea una rama `feature/nombre-de-la-funcionalidad`.
    *   Se desarrolla la funcionalidad en esta rama, realizando commits descriptivos.
2.  **Finalización de una Funcionalidad:**
    *   Una vez completada, la rama `feature` se fusiona de nuevo en `develop`.
    *   La rama `feature` puede ser eliminada después de la fusión.
3.  **Corrección de un Bug en Producción:**
    *   Desde `master`, se crea una rama `hotfix/descripcion-del-bug`.
    *   Se implementa la corrección en esta rama.
    *   Se fusiona la rama `hotfix` en `master` y en `develop`.
    *   La rama `hotfix` puede ser eliminada después de la fusión.
4.  **Preparación para una Liberación (Release):**
    *   (Opcional, para un GitFlow completo) Desde `develop`, se crea una rama `release/version-numero`.
    *   Se realizan pruebas finales y se corrigen pequeños bugs específicos de la liberación en esta rama.
    *   Se fusiona la rama `release` en `master` (con un tag de versión) y en `develop`.

## Historial de Commits

Cada commit debe tener un mensaje descriptivo que explique claramente el cambio realizado. Se recomienda seguir una convención de mensajes de commit (por ejemplo, Conventional Commits) para facilitar la lectura del historial. Ejemplos:

*   `feat: Implementar nueva funcionalidad de login`
*   `fix: Corregir bug crítico en producción`
*   `docs: Actualizar README con instrucciones de instalación`
*   `chore: Actualización de desarrollo en rama develop`

## Visualización del Historial de Ramas (Simulado)

Para este proyecto, se ha simulado el siguiente historial de ramas y commits:

```
*   (HEAD -> hotfix/fix-bug-critico, develop) 2dfbc7f fix: Corregir bug crítico en producción
*   8bdf58f chore: Actualización de desarrollo en rama develop
*   (feature/nueva-funcionalidad-login) 09b3482 feat: Implementar nueva funcionalidad de login
*   (HEAD -> master) 0b95ad1 Initial commit: Project setup and base files
```

Este historial muestra la creación de una rama `feature` y su fusión en `develop`, así como la creación de una rama `hotfix` desde `master` y su posterior fusión en `master` y `develop`.
