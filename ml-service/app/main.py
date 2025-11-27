from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from app.config import settings
from app.routers import predictions, recommendations, forecasts, segmentation
import logging

# Configure logging
logging.basicConfig(level=settings.LOG_LEVEL)
logger = logging.getLogger(__name__)

# Create FastAPI app
app = FastAPI(
    title="Petcare ML Service",
    version="1.0.0",
    description="Machine Learning microservice for Petcare veterinary system",
    docs_url="/docs",
    redoc_url="/redoc"
)

# CORS middleware
app.add_middleware(
    CORSMiddleware,
    allow_origins=settings.ALLOWED_ORIGINS,
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

# Include routers
app.include_router(
    predictions.router,
    prefix="/api/v1/predict",
    tags=["predictions"]
)
app.include_router(
    recommendations.router,
    prefix="/api/v1/recommend",
    tags=["recommendations"]
)
app.include_router(
    forecasts.router,
    prefix="/api/v1/forecast",
    tags=["forecasts"]
)
app.include_router(
    segmentation.router,
    prefix="/api/v1/segment",
    tags=["segmentation"]
)

@app.on_event("startup")
async def startup_event():
    logger.info("🚀 Petcare ML Service starting up...")
    logger.info(f"📊 Models path: {settings.MODELS_PATH}")
    logger.info(f"🔗 Database: {settings.DATABASE_URL.split('@')[1] if '@' in settings.DATABASE_URL else 'configured'}")

@app.on_event("shutdown")
async def shutdown_event():
    logger.info("👋 Petcare ML Service shutting down...")

@app.get("/")
async def root():
    """Root endpoint with service information"""
    return {
        "service": "Petcare ML Service",
        "version": "1.0.0",
        "status": "running",
        "endpoints": {
            "health": "/health",
            "docs": "/docs",
            "no_show_prediction": "/api/v1/predict/no-show",
            "product_recommendations": "/api/v1/recommend/products",
            "demand_forecast": "/api/v1/forecast/demand",
            "customer_segmentation": "/api/v1/segment/customer"
        }
    }

@app.get("/health")
async def health_check():
    """Health check endpoint"""
    return {
        "status": "healthy",
        "version": "1.0.0",
        "service": "petcare-ml"
    }
