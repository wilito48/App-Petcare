from fastapi import APIRouter, HTTPException
from app.schemas.recommendation import RecommendRequest, RecommendResponse
from app.services.recommendation_service import RecommendationService
import logging

router = APIRouter()
logger = logging.getLogger(__name__)

# Initialize service
recommendation_service = RecommendationService()

@router.post("/products", response_model=RecommendResponse)
async def recommend_products(request: RecommendRequest):
    """
    Recomienda productos para un cliente basado en su historial y preferencias
    
    - **owner_id**: ID del cliente
    - **features**: Features del cliente (especies, productos_comprados, etc.)
    - **limit**: Número de productos a recomendar (default: 10)
    
    Returns:
    - **products**: Lista de productos recomendados con scores
    """
    try:
        logger.info(f"Generating recommendations for owner {request.owner_id}")
        
        # Generar recomendaciones
        result = await recommendation_service.recommend(request)
        
        logger.info(f"Generated {len(result.products)} recommendations")
        
        return result
        
    except FileNotFoundError as e:
        logger.error(f"Model not found: {str(e)}")
        raise HTTPException(
            status_code=503,
            detail="Model not available. Please train the model first."
        )
    except Exception as e:
        logger.error(f"Recommendation failed: {str(e)}")
        raise HTTPException(
            status_code=500,
            detail=f"Recommendation failed: {str(e)}"
        )
