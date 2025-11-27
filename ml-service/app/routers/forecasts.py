from fastapi import APIRouter, HTTPException
from app.schemas.forecast import ForecastRequest, ForecastResponse
from app.services.forecast_service import ForecastService
import logging

router = APIRouter()
logger = logging.getLogger(__name__)

# Initialize service
forecast_service = ForecastService()

@router.post("/demand", response_model=ForecastResponse)
async def forecast_demand(request: ForecastRequest):
    """
    Predice la demanda futura de un producto
    
    - **product_id**: ID del producto
    - **features**: Ventas históricas y features del producto
    - **forecast_days**: Días a predecir (default: 30)
    
    Returns:
    - **forecast**: Lista de predicciones diarias
    - **confidence_interval**: Intervalos de confianza (opcional)
    """
    try:
        logger.info(f"Forecasting demand for product {request.product_id} ({request.forecast_days} days)")
        
        # Realizar forecast
        result = await forecast_service.forecast(request)
        
        logger.info(f"Forecast completed: {len(result.forecast)} days")
        
        return result
        
    except FileNotFoundError as e:
        logger.error(f"Model not found: {str(e)}")
        raise HTTPException(
            status_code=503,
            detail="Model not available. Please train the model first."
        )
    except Exception as e:
        logger.error(f"Forecast failed: {str(e)}")
        raise HTTPException(
            status_code=500,
            detail=f"Forecast failed: {str(e)}"
        )
