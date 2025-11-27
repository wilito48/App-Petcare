import joblib
import numpy as np
from pathlib import Path
from app.schemas.recommendation import RecommendRequest, RecommendResponse, ProductRecommendation
from app.config import settings
import logging

logger = logging.getLogger(__name__)

class RecommendationService:
    """Servicio para recomendación de productos"""
    
    def __init__(self):
        self.model_path = Path(settings.MODELS_PATH) / "product_recommender.pkl"
        self.model = None
        
    def load_model(self):
        """Carga el modelo ML desde disco"""
        if self.model is None:
            if not self.model_path.exists():
                raise FileNotFoundError(
                    f"Model not found at {self.model_path}. "
                    "Please train the model first using notebooks/02_product_recommender.ipynb"
                )
            self.model = joblib.load(self.model_path)
            logger.info(f"Recommendation model loaded from {self.model_path}")
        return self.model
    
    async def recommend(self, request: RecommendRequest) -> RecommendResponse:
        """Genera recomendaciones de productos"""
        
        # Cargar modelo
        model = self.load_model()
        
        # TODO: Implementar lógica de recomendación
        # Esto dependerá del tipo de modelo que entrenes:
        # - Collaborative Filtering
        # - Content-Based
        # - Hybrid
        
        # Por ahora, retornar recomendaciones de ejemplo
        recommendations = [
            ProductRecommendation(
                product_id=i,
                nombre=f"Producto {i}",
                precio=99.90,
                score=0.9 - (i * 0.1),
                reason="collaborative_filtering"
            )
            for i in range(1, min(request.limit + 1, 11))
        ]
        
        return RecommendResponse(products=recommendations)
