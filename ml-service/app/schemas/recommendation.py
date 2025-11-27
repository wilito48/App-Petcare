from pydantic import BaseModel, Field
from typing import List, Dict, Any, Optional

class RecommendRequest(BaseModel):
    """Request schema for product recommendations"""
    owner_id: int = Field(..., description="ID del cliente")
    features: Dict[str, Any] = Field(..., description="Features del cliente")
    limit: int = Field(10, description="Número de productos a recomendar", ge=1, le=50)
    
    class Config:
        json_schema_extra = {
            "example": {
                "owner_id": 456,
                "features": {
                    "especies": [1, 2],
                    "productos_comprados": [10, 20, 30],
                    "total_compras": 15,
                    "valor_total": 1500.00
                },
                "limit": 10
            }
        }

class ProductRecommendation(BaseModel):
    """Single product recommendation"""
    product_id: int
    nombre: Optional[str] = None
    precio: Optional[float] = None
    score: float = Field(..., description="Score de recomendación (0-1)")
    reason: str = Field(..., description="Razón de la recomendación")

class RecommendResponse(BaseModel):
    """Response schema for product recommendations"""
    products: List[ProductRecommendation]
    
    class Config:
        json_schema_extra = {
            "example": {
                "products": [
                    {
                        "product_id": 45,
                        "nombre": "Alimento Premium",
                        "precio": 89.90,
                        "score": 0.92,
                        "reason": "collaborative_filtering"
                    }
                ]
            }
        }
