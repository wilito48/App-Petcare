from pydantic import BaseModel, Field
from typing import Dict, Any

class SegmentRequest(BaseModel):
    """Request schema for customer segmentation"""
    owner_id: int = Field(..., description="ID del cliente")
    features: Dict[str, Any] = Field(..., description="Features RFM del cliente")
    
    class Config:
        json_schema_extra = {
            "example": {
                "owner_id": 123,
                "features": {
                    "recency_days": 15,
                    "frequency": 10,
                    "monetary": 1500.00,
                    "num_pets": 2
                }
            }
        }

class SegmentResponse(BaseModel):
    """Response schema for customer segmentation"""
    segment_id: int = Field(..., description="ID del segmento (0-3)")
    segment_name: str = Field(..., description="Nombre del segmento")
    confidence: float = Field(..., description="Confianza de la asignación")
    
    class Config:
        json_schema_extra = {
            "example": {
                "segment_id": 0,
                "segment_name": "VIP",
                "confidence": 0.92
            }
        }
