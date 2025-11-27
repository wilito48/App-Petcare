# 🚀 Guía de Activación del Microservicio ML

Esta guía te muestra **paso a paso** cómo activar y conectar el microservicio ML con tu sistema Laravel Petcare.

---

## 📋 Prerequisitos

- ✅ Python 3.11 o superior instalado
- ✅ MySQL corriendo (Laragon ya lo tiene)
- ✅ Proyecto Laravel funcionando
- ✅ Al menos 3-6 meses de datos históricos (opcional para empezar)

---

## 🎯 Opción 1: Activación Rápida (Sin Modelos Entrenados)

Esta opción te permite **probar el microservicio inmediatamente** aunque no tengas modelos entrenados.

### Paso 1: Instalar Python (si no lo tienes)

```bash
# Descargar e instalar Python 3.11 desde:
https://www.python.org/downloads/

# Verificar instalación
python --version
# Debe mostrar: Python 3.11.x
```

### Paso 2: Configurar el Microservicio

```bash
# 1. Abrir terminal en la carpeta del microservicio
cd C:\laragon\www\Petcare-Veterinaria\ml-service

# 2. Crear entorno virtual
python -m venv venv

# 3. Activar entorno virtual
venv\Scripts\activate

# 4. Instalar dependencias
pip install -r requirements.txt

# 5. Copiar archivo de configuración
copy .env.example .env
```

### Paso 3: Configurar Variables de Entorno

Editar `ml-service\.env`:

```bash
# Database (usar las mismas credenciales de Laravel)
DATABASE_URL=mysql+pymysql://root:@localhost:3306/petcare

# API
API_HOST=0.0.0.0
API_PORT=8000
API_RELOAD=True

# CORS (permitir Laravel)
ALLOWED_ORIGINS=http://localhost,http://localhost:8080,http://127.0.0.1

# Models
MODELS_PATH=./app/models

# Logging
LOG_LEVEL=INFO
```

### Paso 4: Iniciar el Microservicio

```bash
# Desde ml-service/ con venv activado
uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
```

**Deberías ver**:
```
INFO:     Uvicorn running on http://0.0.0.0:8000
INFO:     🚀 Petcare ML Service starting up...
```

### Paso 5: Verificar que Funciona

Abrir en el navegador:
```
http://localhost:8000/docs
```

Deberías ver la **documentación interactiva de FastAPI** con todos los endpoints.

### Paso 6: Configurar Laravel

Editar `Petcare-Veterinaria\.env`:

```bash
# Machine Learning Microservice
ML_ENABLED=true
ML_SERVICE_URL=http://localhost:8000
ML_SERVICE_TIMEOUT=30
ML_RETRY_TIMES=3
ML_RETRY_SLEEP=1000
ML_CACHE_ENABLED=true
ML_CACHE_TTL=3600
ML_THROW_EXCEPTIONS=false
```

### Paso 7: Probar Conexión desde Laravel

Crear un controlador de prueba:

```bash
php artisan make:controller TestMlController
```

En `app/Http/Controllers/TestMlController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Services\MachineLearning\MlApiService;
use Illuminate\Http\Request;

class TestMlController extends Controller
{
    public function testConnection()
    {
        $mlService = new MlApiService();
        
        // Test health check
        $health = $mlService->healthCheck();
        
        return response()->json([
            'laravel_status' => 'OK',
            'ml_service_status' => $health['status'],
            'ml_service_data' => $health,
        ]);
    }
}
```

Agregar ruta en `routes/web.php`:

```php
Route::get('/test-ml', [App\Http\Controllers\TestMlController::class, 'testConnection']);
```

Visitar:
```
http://localhost/test-ml
```

**Deberías ver**:
```json
{
  "laravel_status": "OK",
  "ml_service_status": "healthy",
  "ml_service_data": {
    "status": "healthy",
    "version": "1.0.0"
  }
}
```

✅ **¡Listo! El microservicio está conectado con Laravel**

---

## 🎓 Opción 2: Activación Completa (Con Modelos Entrenados)

### Paso 1-6: Igual que Opción 1

### Paso 7: Entrenar Modelos ML

#### 7.1 Instalar Jupyter

```bash
# Con venv activado
pip install jupyter notebook
```

#### 7.2 Crear Notebook de Entrenamiento

Crear `ml-service/notebooks/01_no_show_model.ipynb`:

```python
# Celda 1: Imports
import pandas as pd
import numpy as np
from sklearn.ensemble import RandomForestClassifier
from sklearn.model_selection import train_test_split
from sklearn.metrics import accuracy_score, classification_report
import joblib
from sqlalchemy import create_engine

# Celda 2: Conectar a BD
DATABASE_URL = "mysql+pymysql://root:@localhost:3306/petcare"
engine = create_engine(DATABASE_URL)

# Celda 3: Cargar datos
query = """
SELECT * FROM vw_no_show_features 
WHERE label_no_show IS NOT NULL
"""
df = pd.read_sql(query, engine)

print(f"Total registros: {len(df)}")
print(f"No-shows: {df['label_no_show'].sum()}")
print(f"Shows: {(df['label_no_show'] == 0).sum()}")

# Celda 4: Preparar features
features = [
    'antelacion_horas',
    'dow',
    'hora',
    'edad_meses',
    'peso_actual'
]

X = df[features].fillna(0)
y = df['label_no_show']

# Celda 5: Split train/test
X_train, X_test, y_train, y_test = train_test_split(
    X, y, test_size=0.2, random_state=42
)

# Celda 6: Entrenar modelo
model = RandomForestClassifier(
    n_estimators=100,
    max_depth=10,
    random_state=42
)

model.fit(X_train, y_train)

# Celda 7: Evaluar
y_pred = model.predict(X_test)
accuracy = accuracy_score(y_test, y_pred)

print(f"Accuracy: {accuracy:.2%}")
print("\nClassification Report:")
print(classification_report(y_test, y_pred))

# Celda 8: Guardar modelo
model_path = '../app/models/no_show_predictor.pkl'
joblib.dump(model, model_path)
print(f"✅ Modelo guardado en: {model_path}")
```

#### 7.3 Ejecutar Notebook

```bash
# Desde ml-service/
jupyter notebook
```

Se abrirá el navegador. Navegar a `notebooks/01_no_show_model.ipynb` y ejecutar todas las celdas.

### Paso 8: Probar Predicción desde Laravel

En tu controlador de citas (`AppointmentController.php`):

```php
use App\Services\MachineLearning\NoShowPredictionService;
use App\Jobs\PredictNoShowJob;

public function store(Request $request)
{
    // Crear cita
    $appointment = Appointment::create($validated);
    
    // Predecir no-show en background
    PredictNoShowJob::dispatch($appointment->id);
    
    return response()->json([
        'message' => 'Cita creada',
        'appointment' => $appointment,
        'ml_prediction' => 'Processing in background'
    ]);
}
```

---

## 🔄 Flujo Completo de Uso

### Escenario 1: Cliente Crea una Cita

```
1. Cliente → Laravel → Crea Appointment
2. Laravel → Dispatch PredictNoShowJob
3. Job → Extrae features de la cita
4. Job → POST http://localhost:8000/api/v1/predict/no-show
5. Python ML → Carga modelo → Predice
6. Python ML → Retorna {probability: 0.75, class: "alto"}
7. Job → Guarda en tabla ml_predictions
8. Job → Si riesgo alto, envía recordatorio extra
```

### Escenario 2: Mostrar Recomendaciones en Tienda

```php
// En ProductController.php
public function recommendations()
{
    $owner = auth()->user()->owner;
    $service = new ProductRecommendationService();
    
    $recommendations = $service->recommendForOwner($owner, 6);
    
    return view('shop.recommendations', [
        'products' => $recommendations['products']
    ]);
}
```

---

## 🐛 Troubleshooting

### Error: "Module not found"

```bash
# Asegúrate de tener venv activado
venv\Scripts\activate

# Reinstalar dependencias
pip install -r requirements.txt
```

### Error: "Port 8000 already in use"

```bash
# Opción 1: Cambiar puerto
uvicorn app.main:app --reload --port 8001

# Opción 2: Matar proceso
netstat -ano | findstr :8000
taskkill /PID <PID> /F
```

### Error: "Database connection failed"

Verificar credenciales en `ml-service\.env`:
```bash
DATABASE_URL=mysql+pymysql://root:@localhost:3306/petcare
#                           ↑    ↑         ↑        ↑
#                         user  pass      host    database
```

### Error: "Model not found"

Es normal si no has entrenado modelos aún. El servicio funcionará con fallbacks.

Para entrenar:
```bash
cd ml-service
jupyter notebook
# Abrir notebooks/01_no_show_model.ipynb
```

---

## 📊 Monitoreo

### Ver Predicciones en Laravel

```php
// En tinker o controlador
use App\Models\MlPrediction;

// Últimas predicciones
$predictions = MlPrediction::with('mlModel')
    ->latest()
    ->take(10)
    ->get();

foreach ($predictions as $pred) {
    echo "Appointment {$pred->entidad_id}: ";
    echo "{$pred->prediccion['class']} ";
    echo "({$pred->prediccion['probability']})\n";
}
```

### Ver Logs del Microservicio

```bash
# En la terminal donde corre uvicorn
# Los logs aparecen en tiempo real
```

---

## 🚀 Comandos Útiles

### Iniciar Microservicio

```bash
cd C:\laragon\www\Petcare-Veterinaria\ml-service
venv\Scripts\activate
uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
```

### Detener Microservicio

```
Ctrl + C en la terminal
```

### Actualizar Código

```bash
# El microservicio se recarga automáticamente con --reload
# Solo guarda los archivos Python
```

### Ver Documentación API

```
http://localhost:8000/docs
```

---

## 📝 Checklist de Activación

- [ ] Python 3.11+ instalado
- [ ] Entorno virtual creado
- [ ] Dependencias instaladas
- [ ] `.env` configurado
- [ ] Microservicio corriendo en puerto 8000
- [ ] `/docs` accesible en navegador
- [ ] Laravel `.env` con `ML_ENABLED=true`
- [ ] Test de conexión exitoso
- [ ] (Opcional) Modelos entrenados
- [ ] (Opcional) Jobs configurados

---

## 🎯 Próximos Pasos

1. ✅ Activar microservicio (Opción 1)
2. ✅ Probar conexión con Laravel
3. ⏳ Recolectar datos (3-6 meses)
4. ⏳ Entrenar primer modelo (no-show)
5. ⏳ Integrar en flujo de citas
6. ⏳ Entrenar otros modelos
7. ⏳ Monitorear métricas de producción

---

## 💡 Tips

- **Desarrollo**: Usa `--reload` para auto-reload
- **Producción**: Usa Gunicorn + Uvicorn workers
- **Docker**: Usa `docker-compose up` para deployment
- **Logs**: Revisa logs para debugging
- **Cache**: Habilita cache para mejor performance

---

## 🆘 Ayuda

Si tienes problemas:

1. Revisa logs del microservicio
2. Revisa logs de Laravel (`storage/logs`)
3. Verifica que ambos servicios estén corriendo
4. Prueba endpoints en `/docs` directamente
5. Revisa tabla `ml_predictions` en BD
