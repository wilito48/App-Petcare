import joblib
import numpy as np
from pathlib import Path
from app.schemas.forecast import ForecastRequest, ForecastResponse
from app.config import settings
import logging

logger = logging.getLogger(__name__)

class ForecastService:
    """Servicio para forecasting de demanda"""
    
    def __init__(self):
        self.model_path = Path(settings.MODELS_PATH) / "demand_forecaster.pkl"
        self.model = None
        
    def load_model(self):
        """Carga el modelo ML desde disco"""
        if self.model is None:
            if not self.model_path.exists():
                raise FileNotFoundError(
                    f"Model not found at {self.model_path}. "
                    "Please train the model first using notebooks/03_demand_forecast.ipynb"
                )
            self.model = joblib.load(self.model_path)
            logger.info(f"Forecast model loaded from {self.model_path}")
        return self.model
    
    async def forecast(self, request: ForecastRequest) -> ForecastResponse:
        """Genera forecast de demanda"""
        
        # Cargar modelo
        model = self.load_model()
        
        # TODO: Implementar lógica de forecasting
        # Usando Prophet, ARIMA, o similar
        
        # Por ahora, retornar forecast de ejemplo (promedio móvil simple)
        historical_sales = request.features.get('ventas_historicas', [10, 12, 15])
        avg = np.mean(historical_sales)
        
        # Generar forecast simple
        forecast = [avg + np.random.normal(0, 2) for _ in range(request.forecast_days)]
        
        # Intervalos de confianza
        lower = [f - 3 for f in forecast]
        upper = [f + 3 for f in forecast]
        
        return ForecastResponse(
            forecast=forecast,
            confidence_interval={
                "lower": lower,
                "upper": upper
            }
        )
