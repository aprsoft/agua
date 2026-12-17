# Guía de comandos Git — Proyecto Agua

- Proyecto local: `~/Proyectos/agua`
- Repositorio: https://github.com/aprsoft/agua
- Rama principal: `main`

## 1. Guardar y subir modificaciones

```bash
cd ~/Proyectos/agua
git status
git add .
git commit -m "Descripción de los cambios"
git push
```

Revisar los archivos antes de agregarlos para evitar subir credenciales o información sensible.

## 2. Descargar cambios desde GitHub

```bash
git pull
```

## 3. Consultar el estado del proyecto

```bash
git status
```

## 4. Consultar el historial de commits

```bash
git log --oneline
```

## 5. Verificar el repositorio remoto

```bash
git remote -v
```

## 6. Verificar las ramas y su seguimiento remoto

```bash
git branch -vv
```

## 7. Verificar que el repositorio sea privado

```bash
gh repo view --json visibility
```

El valor esperado es `PRIVATE`.

## 8. Abrir el repositorio en el navegador

```bash
gh repo view --web
```

## Anexo: creación inicial de un repositorio nuevo

Estos comandos son solo para proyectos nuevos que todavía no tienen Git inicializado. No es necesario repetirlos en Agua.

```bash
cd ~/Proyectos/agua
git init -b main
gh auth status
cat .gitignore
git add .
git status --short
git commit -m "Initial commit"
gh repo create aprsoft/agua --private --source=. --remote=origin --push
```

Antes del primer commit, comprobar que `.env`, `vendor`, `node_modules`, claves privadas y bases de datos locales estén excluidos y que `.env.example` no contenga credenciales reales.