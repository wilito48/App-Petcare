from fastapi import APIRouter, HTTPException
from app.schemas.prediction import NoShowRequest, NoShowResponse
from app.services.no_show_service import NoShowService
import logging

router = APIRouter()
logger = logging.getLogger(__name__)

# Initialize service
no_show_service = NoShowService()

@router.post("/no-show", response_model=NoShowResponse)
async def predict_no_show(request: NoShowRequest):
    """
    Predice la probabilidad de que un cliente no se presente a su cita
    
    - **appointment_id**: ID de la cita
    - **features**: Diccionario con features extraídas (antelacion_horas, dow, hora, etc.)
    
    Returns:
    - **probability**: Probabilidad de no-show (0-1)
    - **class_label**: Clasificación (bajo, medio, alto)
    - **confidence**: Confianza del modelo
    """
    try:
        logger.info(f"Predicting no-show for appointment {request.appointment_id}")
        
        # Realizar predicción
        result = await no_show_service.predict(request)
        
        logger.info(f"Prediction completed: {result.class_label} ({result.probability:.2f})")
        
        return result
        
    except FileNotFoundError as e:
        logger.error(f"Model not found: {str(e)}")
        raise HTTPException(
            status_code=503,
            detail="Model not available. Please train the model first."
        )
    except Exception as e:
        logger.error(f"Prediction failed: {str(e)}")
        raise HTTPException(
            status_code=500,
            detail=f"Prediction failed: {str(e)}"
        )
