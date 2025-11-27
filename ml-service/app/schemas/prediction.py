from pydantic import BaseModel, Field
from typing import Dict, Any, Optional

class NoShowRequest(BaseModel):
    """Request schema for no-show prediction"""
    appointment_id: int = Field(..., description="ID de la cita")
    features: Dict[str, Any] = Field(..., description="Features extraídas de la cita")
    
    class Config:
        json_schema_extra = {
            "example": {
                "appointment_id": 123,
                "features": {
                    "antelacion_horas": 24,
                    "dow": 1,
                    "hora": 14,
                    "tipo": "consulta",
                    "canal": "web",
                    "confirmado": 1,
                    "edad_meses": 36,
                    "peso_actual": 15.5
                }
            }
        }

class NoShowResponse(BaseModel):
    """Response schema for no-show prediction"""
    probability: float = Field(..., description="Probabilidad de no-show (0-1)")
    class_label: str = Field(..., description="Clasificación: bajo, medio, alto")
    confidence: float = Field(..., description="Confianza del modelo (0-1)")
    
    class Config:
        json_schema_extra = {
            "example": {
                "probability": 0.75,
                "class_label": "alto",
                "confidence": 0.85
            }
        }
