from pydantic import BaseModel, Field
from typing import List, Dict, Any, Optional

class ForecastRequest(BaseModel):
    """Request schema for demand forecasting"""
    product_id: int = Field(..., description="ID del producto")
    features: Dict[str, Any] = Field(..., description="Features del producto y ventas históricas")
    forecast_days: int = Field(30, description="Días a predecir", ge=1, le=90)
    
    class Config:
        json_schema_extra = {
            "example": {
                "product_id": 789,
                "features": {
                    "ventas_historicas": [10, 12, 15, 13, 14],
                    "fechas": ["2025-01-01", "2025-01-02"],
                    "promedio_diario": 12.5,
                    "tendencia": 0.5
                },
                "forecast_days": 30
            }
        }

class ForecastResponse(BaseModel):
    """Response schema for demand forecasting"""
    forecast: List[float] = Field(..., description="Predicción de demanda diaria")
    confidence_interval: Optional[Dict[str, List[float]]] = Field(
        None,
        description="Intervalos de confianza (lower, upper)"
    )
    
    class Config:
        json_schema_extra = {
            "example": {
                "forecast": [12.5, 13.2, 14.1],
                "confidence_interval": {
                    "lower": [10.5, 11.2, 12.1],
                    "upper": [14.5, 15.2, 16.1]
                }
            }
        }
