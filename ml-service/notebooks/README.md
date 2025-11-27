# Notebooks para Entrenamiento de Modelos ML

Este directorio contiene Jupyter notebooks para entrenar los modelos de Machine Learning.

## 📓 Notebooks Disponibles

### 1. `01_no_show_model.ipynb`
Entrena el modelo de predicción de no-shows usando Random Forest.

**Datos**: `vw_no_show_features`  
**Algoritmo**: Random Forest Classifier  
**Output**: `app/models/no_show_predictor.pkl`

### 2. `02_product_recommender.ipynb`
Entrena el sistema de recomendación de productos.

**Datos**: Historial de compras  
**Algoritmo**: Collaborative Filtering (K-NN)  
**Output**: `app/models/product_recommender.pkl`

### 3. `03_demand_forecast.ipynb`
Entrena el modelo de forecasting de demanda.

**Datos**: Ventas históricas diarias  
**Algoritmo**: Prophet  
**Output**: `app/models/demand_forecaster.pkl`

### 4. `04_customer_segmentation.ipynb`
Entrena el modelo de segmentación de clientes.

**Datos**: `vw_customer_rfm`  
**Algoritmo**: K-Means Clustering  
**Output**: `app/models/customer_segmenter.pkl`, `app/models/customer_scaler.pkl`

## 🚀 Cómo Usar

1. Instalar Jupyter:
```bash
pip install jupyter
```

2. Iniciar Jupyter:
```bash
jupyter notebook
```

3. Abrir el notebook deseado y ejecutar las celdas

4. Los modelos se guardarán automáticamente en `app/models/`

## 📊 Requisitos de Datos

Antes de entrenar, asegúrate de tener:
- Al menos 3-6 meses de datos históricos
- Datos limpios y completos
- Tablas y vistas ML creadas en la BD

## 💡 Tips

- Empieza con el modelo de no-show (más simple)
- Experimenta con diferentes hiperparámetros
- Evalúa los modelos con métricas apropiadas
- Guarda las métricas para comparación
