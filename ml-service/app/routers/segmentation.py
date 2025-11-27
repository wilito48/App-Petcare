from fastapi import APIRouter, HTTPException
from app.schemas.segmentation import SegmentRequest, SegmentResponse
from app.services.segmentation_service import SegmentationService
import logging

router = APIRouter()
logger = logging.getLogger(__name__)

# Initialize service
segmentation_service = SegmentationService()

@router.post("/customer", response_model=SegmentResponse)
async def segment_customer(request: SegmentRequest):
    """
    Segmenta un cliente en categorías (VIP, Regular, En Riesgo, Nuevo)
    
    - **owner_id**: ID del cliente
    - **features**: Features RFM (recency_days, frequency, monetary, num_pets)
    
    Returns:
    - **segment_id**: ID del segmento (0-3)
    - **segment_name**: Nombre del segmento
    - **confidence**: Confianza de la asignación
    """
    try:
        logger.info(f"Segmenting customer {request.owner_id}")
        
        # Realizar segmentación
        result = await segmentation_service.segment(request)
        
        logger.info(f"Customer segmented as: {result.segment_name}")
        
        return result
        
    except FileNotFoundError as e:
        logger.error(f"Model not found: {str(e)}")
        raise HTTPException(
            status_code=503,
            detail="Model not available. Please train the model first."
        )
    except Exception as e:
        logger.error(f"Segmentation failed: {str(e)}")
        raise HTTPException(
            status_code=500,
            detail=f"Segmentation failed: {str(e)}"
        )
