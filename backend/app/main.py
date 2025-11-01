from fastapi import FastAPI
from fastapi.middleware.cors import CORSMiddleware
from fastapi.staticfiles import StaticFiles
from .routes.patient import router as patient_router
from .routes.doctor import router as doctor_router

app = FastAPI(title="AfyaNote - Patient Consultation System")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

app.include_router(patient_router, prefix="/api")
app.include_router(doctor_router, prefix="/api")

@app.get("/")
async def root():
    return {"message": "AfyaNote API is running"}

if __name__ == "__main__":
    import uvicorn
    uvicorn.run(app, host="0.0.0.0", port=8000)