import joblib
import numpy as np
from pathlib import Path
from app.schemas.prediction import NoShowRequest, NoShowResponse
from app.config import settings
import logging

logger = logging.getLogger(__name__)

class NoShowService:
    """Servicio para predicción de no-shows"""
    
    def __init__(self):
        self.model_path = Path(settings.MODELS_PATH) / "no_show_predictor.pkl"
        self.model = None
        
    def load_model(self):
        """Carga el modelo ML desde disco"""
        if self.model is None:
            if not self.model_path.exists():
                raise FileNotFoundError(
                    f"Model not found at {self.model_path}. "
                    "Please train the model first using notebooks/01_no_show_model.ipynb"
                )
            self.model = joblib.load(self.model_path)
            logger.info(f"No-show model loaded from {self.model_path}")
        return self.model
    
    def prepare_features(self, features: dict) -> list:
        """
        Prepara las features para el modelo
        
        Expected features:
        - antelacion_horas
        - dow (day of week)
        - hora
        - tipo (encoded)
        - canal (encoded)
        - confirmado
        - edad_meses
        - peso_actual
        - etc.
        """
        # TODO: Ajustar según las features exactas de tu modelo
        feature_vector = [
            features.get('antelacion_horas', 0),
            features.get('dow', 0),
            features.get('hora', 0),
            features.get('confirmado', 0),
            features.get('edad_meses', 0),
            features.get('peso_actual', 0),
            # Agregar más features según tu modelo
        ]
        
        return feature_vector
    
    async def predict(self, request: NoShowRequest) -> NoShowResponse:
        """Realiza la predicción de no-show"""
        
        # Cargar modelo
        model = self.load_model()
        
        # Preparar features
        features = self.prepare_features(request.features)
        
        # Predecir
        probability = model.predict_proba([features])[0][1]  # Probabilidad de clase 1 (no-show)
        
        # Clasificar
        if probability >= 0.7:
            class_label = "alto"
        elif probability >= 0.4:
            class_label = "medio"
        else:
            class_label = "bajo"
        
        # TODO: Guardar predicción en BD si es necesario
        # await self.log_prediction(request.appointment_id, probability, class_label)
        
        return NoShowResponse(
            probability=float(probability),
            class_label=class_label,
            confidence=0.85  # TODO: Calcular confianza real del modelo
        )
