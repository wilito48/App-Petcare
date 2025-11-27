# Petcare ML Microservice

Microservicio de Machine Learning para el sistema veterinario Petcare, implementado con FastAPI y Python.

## 🚀 Quick Start

### Opción 1: Ejecutar Localmente

```bash
# 1. Crear entorno virtual
python -m venv venv

# 2. Activar entorno virtual
# Windows:
venv\Scripts\activate
# Linux/Mac:
source venv/bin/activate

# 3. Instalar dependencias
pip install -r requirements.txt

# 4. Configurar variables de entorno
copy .env.example .env
# Editar .env con tus credenciales de BD

# 5. Ejecutar servidor
uvicorn app.main:app --reload --host 0.0.0.0 --port 8000
```

### Opción 2: Docker

```bash
# 1. Construir imagen
docker-compose build

# 2. Ejecutar contenedor
docker-compose up -d

# 3. Ver logs
docker-compose logs -f
```

## 📡 Endpoints Disponibles

### Health Check
```http
GET http://localhost:8000/health
```

### Documentación Interactiva
```http
GET http://localhost:8000/docs
```

### 1. Predicción de No-Show
```http
POST http://localhost:8000/api/v1/predict/no-show
Content-Type: application/json

{
  "appointment_id": 123,
  "features": {
    "antelacion_horas": 24,
    "dow": 1,
    "hora": 14,
    "tipo": "consulta",
    "canal": "web"
  }
}
```

### 2. Recomendación de Productos
```http
POST http://localhost:8000/api/v1/recommend/products
Content-Type: application/json

{
  "owner_id": 456,
  "features": {
    "especies": [1, 2],
    "productos_comprados": [10, 20, 30]
  },
  "limit": 10
}
```

### 3. Forecast de Demanda
```http
POST http://localhost:8000/api/v1/forecast/demand
Content-Type: application/json

{
  "product_id": 789,
  "features": {
    "ventas_historicas": [10, 12, 15, 13, 14]
  },
  "forecast_days": 30
}
```

### 4. Segmentación de Clientes
```http
POST http://localhost:8000/api/v1/segment/customer
Content-Type: application/json

{
  "owner_id": 123,
  "features": {
    "recency_days": 15,
    "frequency": 10,
    "monetary": 1500.00,
    "num_pets": 2
  }
}
```

## 📁 Estructura del Proyecto

```
ml-service/
├── app/
│   ├── main.py              # FastAPI application
│   ├── config.py            # Configuration
│   ├── database.py          # Database connection
│   │
│   ├── models/              # Trained ML models (.pkl files)
│   │   ├── no_show_predictor.pkl
│   │   ├── product_recommender.pkl
│   │   ├── demand_forecaster.pkl
│   │   └── customer_segmenter.pkl
│   │
│   ├── routers/             # API endpoints
│   │   ├── predictions.py
│   │   ├── recommendations.py
│   │   ├── forecasts.py
│   │   └── segmentation.py
│   │
│   ├── schemas/             # Pydantic models
│   │   ├── prediction.py
│   │   ├── recommendation.py
│   │   ├── forecast.py
│   │   └── segmentation.py
│   │
│   └── services/            # Business logic
│       ├── no_show_service.py
│       ├── recommendation_service.py
│       ├── forecast_service.py
│       └── segmentation_service.py
│
├── notebooks/               # Jupyter notebooks (para entrenar modelos)
│   ├── 01_no_show_model.ipynb
│   ├── 02_product_recommender.ipynb
│   ├── 03_demand_forecast.ipynb
│   └── 04_customer_segmentation.ipynb
│
├── requirements.txt
├── Dockerfile
├── docker-compose.yml
└── .env.example
```

## 🎓 Entrenar Modelos

### 1. No-Show Predictor

```python
# notebooks/01_no_show_model.ipynb
import pandas as pd
from sklearn.ensemble import RandomForestClassifier
import joblib

# Cargar datos
query = "SELECT * FROM vw_no_show_features WHERE label_no_show IS NOT NULL"
df = pd.read_sql(query, engine)

# Entrenar
X = df[['antelacion_horas', 'dow', 'hora', ...]]
y = df['label_no_show']

model = RandomForestClassifier(n_estimators=100)
model.fit(X, y)

# Guardar
joblib.dump(model, '../app/models/no_show_predictor.pkl')
```

### 2. Product Recommender

```python
# notebooks/02_product_recommender.ipynb
from sklearn.neighbors import NearestNeighbors

# Crear matriz usuario-producto
user_product_matrix = ...

model = NearestNeighbors(n_neighbors=10, metric='cosine')
model.fit(user_product_matrix)

joblib.dump(model, '../app/models/product_recommender.pkl')
```

### 3. Demand Forecaster

```python
# notebooks/03_demand_forecast.ipynb
from prophet import Prophet

df = pd.read_sql("SELECT fecha as ds, SUM(unidades) as y FROM ...", engine)

model = Prophet()
model.fit(df)

joblib.dump(model, '../app/models/demand_forecaster.pkl')
```

### 4. Customer Segmenter

```python
# notebooks/04_customer_segmentation.ipynb
from sklearn.cluster import KMeans
from sklearn.preprocessing import StandardScaler

# Datos RFM
df = pd.read_sql("SELECT * FROM vw_customer_rfm", engine)
X = df[['recency_days', 'frequency', 'monetary', 'num_pets']]

scaler = StandardScaler()
X_scaled = scaler.fit_transform(X)

model = KMeans(n_clusters=4)
model.fit(X_scaled)

joblib.dump(model, '../app/models/customer_segmenter.pkl')
joblib.dump(scaler, '../app/models/customer_scaler.pkl')
```

## 🔧 Configuración Laravel

En tu proyecto Laravel, configura:

```bash
# .env
ML_ENABLED=true
ML_SERVICE_URL=http://localhost:8000
```

## 📊 Monitoreo

### Ver logs
```bash
# Docker
docker-compose logs -f ml-service

# Local
# Los logs aparecen en la consola
```

### Métricas
Las predicciones se guardan automáticamente en la tabla `ml_predictions` de Laravel para análisis posterior.

## 🚨 Troubleshooting

### Error: "Model not found"
- Asegúrate de entrenar los modelos primero usando los notebooks
- Los archivos .pkl deben estar en `app/models/`

### Error: "Database connection failed"
- Verifica las credenciales en `.env`
- Asegúrate que MySQL esté corriendo
- En Docker, usa `host.docker.internal` en lugar de `localhost`

### Puerto 8000 ya en uso
```bash
# Cambiar puerto en .env
API_PORT=8001

# O matar el proceso
# Windows:
netstat -ano | findstr :8000
taskkill /PID <PID> /F

# Linux:
lsof -ti:8000 | xargs kill -9
```

## 📝 Próximos Pasos

1. ✅ Estructura del microservicio creada
2. ⏳ Recolectar datos históricos (3-6 meses)
3. ⏳ Entrenar modelos usando notebooks
4. ⏳ Configurar `ML_ENABLED=true` en Laravel
5. ⏳ Probar endpoints desde Laravel

## 📚 Recursos

- [FastAPI Documentation](https://fastapi.tiangolo.com/)
- [scikit-learn](https://scikit-learn.org/)
- [Prophet](https://facebook.github.io/prophet/)
- [SQLAlchemy](https://www.sqlalchemy.org/)

## 🤝 Soporte

Para preguntas o problemas, revisar:
1. Logs del servicio
2. Documentación en `/docs`
3. Tabla `ml_predictions` en Laravel
