# 🎯 Quick Start - 5 Minutos

¿Quieres probar el microservicio **AHORA MISMO**? Sigue estos pasos:

## 1️⃣ Instalar Python (si no lo tienes)

Descargar desde: https://www.python.org/downloads/
- Marcar "Add Python to PATH"
- Instalar

## 2️⃣ Configurar Microservicio

```bash
# Abrir PowerShell en:
cd C:\laragon\www\Petcare-Veterinaria\ml-service

# Crear entorno virtual
python -m venv venv

# Activar
venv\Scripts\activate

# Instalar dependencias (toma 2-3 minutos)
pip install -r requirements.txt

# Configurar
copy .env.example .env
```

## 3️⃣ Editar .env

Abrir `ml-service\.env` y verificar:

```
DATABASE_URL=mysql+pymysql://root:@localhost:3306/petcare
```

## 4️⃣ Iniciar Microservicio

```bash
uvicorn app.main:app --reload
```

Deberías ver:
```
INFO:     Uvicorn running on http://127.0.0.1:8000
INFO:     🚀 Petcare ML Service starting up...
```

## 5️⃣ Probar

Abrir navegador:
```
http://localhost:8000/docs
```

¡Deberías ver la documentación interactiva!

## 6️⃣ Conectar con Laravel

Editar `Petcare-Veterinaria\.env`:

```bash
ML_ENABLED=true
ML_SERVICE_URL=http://localhost:8000
```

## 7️⃣ Probar Conexión

En Laravel, crear ruta de prueba en `routes/web.php`:

```php
Route::get('/test-ml', function() {
    $service = new \App\Services\MachineLearning\MlApiService();
    return $service->healthCheck();
});
```

Visitar: `http://localhost/test-ml`

**Deberías ver**: `{"status":"healthy","version":"1.0.0"}`

---

## ✅ ¡Listo!

El microservicio está funcionando y conectado con Laravel.

**Siguiente paso**: Entrenar modelos cuando tengas datos (ver `GUIA_ACTIVACION.md`)

---

## 🐛 Problemas?

### "python no se reconoce"
- Reinstalar Python marcando "Add to PATH"

### "Puerto 8000 en uso"
```bash
uvicorn app.main:app --reload --port 8001
# Y cambiar en Laravel: ML_SERVICE_URL=http://localhost:8001
```

### "Module not found"
```bash
venv\Scripts\activate
pip install -r requirements.txt
```
