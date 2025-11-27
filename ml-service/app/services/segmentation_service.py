import joblib
import numpy as np
from pathlib import Path
from app.schemas.segmentation import SegmentRequest, SegmentResponse
from app.config import settings
import logging

logger = logging.getLogger(__name__)

class SegmentationService:
    """Servicio para segmentación de clientes"""
    
    def __init__(self):
        self.model_path = Path(settings.MODELS_PATH) / "customer_segmenter.pkl"
        self.scaler_path = Path(settings.MODELS_PATH) / "customer_scaler.pkl"
        self.model = None
        self.scaler = None
        
    def load_model(self):
        """Carga el modelo y scaler desde disco"""
        if self.model is None:
            if not self.model_path.exists():
                raise FileNotFoundError(
                    f"Model not found at {self.model_path}. "
                    "Please train the model first using notebooks/04_customer_segmentation.ipynb"
                )
            self.model = joblib.load(self.model_path)
            self.scaler = joblib.load(self.scaler_path)
            logger.info(f"Segmentation model loaded from {self.model_path}")
        return self.model, self.scaler
    
    def prepare_features(self, features: dict) -> list:
        """Prepara features RFM para el modelo"""
        return [
            features.get('recency_days', 0),
            features.get('frequency', 0),
            features.get('monetary', 0),
            features.get('num_pets', 0)
        ]
    
    async def segment(self, request: SegmentRequest) -> SegmentResponse:
        """Segmenta un cliente"""
        
        # Cargar modelo y scaler
        model, scaler = self.load_model()
        
        # Preparar features
        features = self.prepare_features(request.features)
        
        # Normalizar
        features_scaled = scaler.transform([features])
        
        # Predecir segmento
        segment_id = model.predict(features_scaled)[0]
        
        # Mapear a nombres
        segment_names = {
            0: "VIP",
            1: "Regular",
            2: "En Riesgo",
            3: "Nuevo"
        }
        
        return SegmentResponse(
            segment_id=int(segment_id),
            segment_name=segment_names.get(segment_id, "Desconocido"),
            confidence=0.90  # TODO: Calcular confianza real
        )
