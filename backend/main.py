import os
import time
import uuid
import secrets
import psycopg
from fastapi import FastAPI, HTTPException, Depends
from fastapi.security import HTTPBearer, HTTPAuthorizationCredentials
from pydantic import BaseModel, Field

DATABASE_URL = os.environ["DATABASE_URL"]
ADMIN_TOKEN = os.getenv("API_ADMIN_TOKEN", "")
bearer = HTTPBearer(auto_error=False)

app = FastAPI(title="Era Gold Logistics API", version="1.3.0")

def require_admin(credentials: HTTPAuthorizationCredentials = Depends(bearer)):
    if not ADMIN_TOKEN or not credentials or not secrets.compare_digest(credentials.credentials, ADMIN_TOKEN):
        raise HTTPException(status_code=401, detail="Admin authentication required")
    return True

def connect():
    return psycopg.connect(DATABASE_URL)

@app.on_event("startup")
def startup():
    for attempt in range(30):
        try:
            with connect() as conn:
                conn.execute("""
                    CREATE TABLE IF NOT EXISTS shipments (
                        id SERIAL PRIMARY KEY,
                        tracking_number VARCHAR(40) UNIQUE NOT NULL,
                        customer_name VARCHAR(150) NOT NULL,
                        origin VARCHAR(200) NOT NULL,
                        destination VARCHAR(200) NOT NULL,
                        current_location VARCHAR(200) NOT NULL DEFAULT '',
                        status VARCHAR(50) NOT NULL DEFAULT 'Shipment Created',
                        created_at TIMESTAMPTZ NOT NULL DEFAULT NOW(),
                        updated_at TIMESTAMPTZ NOT NULL DEFAULT NOW()
                    )
                """)
                conn.execute("""
                    ALTER TABLE shipments
                    ADD COLUMN IF NOT EXISTS current_location VARCHAR(200) NOT NULL DEFAULT ''
                """)
            return
        except psycopg.OperationalError:
            if attempt == 29:
                raise
            time.sleep(2)

class ShipmentCreate(BaseModel):
    customer_name: str = Field(min_length=2, max_length=150)
    origin: str = Field(min_length=2, max_length=200)
    destination: str = Field(min_length=2, max_length=200)
    current_location: str = Field(default="", max_length=200)

class StatusUpdate(BaseModel):
    status: str = Field(min_length=2, max_length=50)
    current_location: str = Field(default="", max_length=200)

def serialize(row):
    return {
        "id": row[0],
        "tracking_number": row[1],
        "customer_name": row[2],
        "origin": row[3],
        "destination": row[4],
        "current_location": row[5] or row[3],
        "status": row[6],
        "created_at": row[7].isoformat(),
        "updated_at": row[8].isoformat()
    }

@app.get("/")
def root():
    return {"company": "Era Gold Logistics", "api": "running"}

@app.get("/health")
def health():
    with connect() as conn:
        conn.execute("SELECT 1")
    return {"status": "healthy", "database": "connected"}

@app.post("/api/shipments", status_code=201)
def create_shipment(data: ShipmentCreate, _: bool = Depends(require_admin)):
    tracking = "EGL-" + uuid.uuid4().hex[:12].upper()
    loc = data.current_location.strip() or data.origin.strip()
    with connect() as conn:
        row = conn.execute("""
            INSERT INTO shipments
            (tracking_number, customer_name, origin, destination, current_location)
            VALUES (%s, %s, %s, %s, %s)
            RETURNING id, tracking_number, customer_name, origin,
                      destination, current_location, status, created_at, updated_at
        """, (tracking, data.customer_name, data.origin, data.destination, loc)).fetchone()
    return serialize(row)

@app.get("/api/track/{tracking_number}")
def track_shipment(tracking_number: str):
    with connect() as conn:
        row = conn.execute("""
            SELECT id, tracking_number, customer_name, origin,
                   destination, current_location, status, created_at, updated_at
            FROM shipments WHERE tracking_number = %s
        """, (tracking_number.upper(),)).fetchone()
    if not row:
        raise HTTPException(status_code=404, detail="Shipment not found")
    return serialize(row)

@app.patch("/api/shipments/{tracking_number}/status")
def update_status(tracking_number: str, data: StatusUpdate, _: bool = Depends(require_admin)):
    allowed = {"Shipment Created", "Picked Up", "In Transit", "Out for Delivery", "Delivered", "Delivery Exception"}
    if data.status not in allowed:
        raise HTTPException(status_code=400, detail="Invalid shipment status")
    loc = data.current_location.strip()
    with connect() as conn:
        if loc:
            row = conn.execute("""
                UPDATE shipments SET status = %s, current_location = %s, updated_at = NOW()
                WHERE tracking_number = %s
                RETURNING id, tracking_number, customer_name, origin,
                          destination, current_location, status, created_at, updated_at
            """, (data.status, loc, tracking_number.upper())).fetchone()
        else:
            row = conn.execute("""
                UPDATE shipments SET status = %s, updated_at = NOW()
                WHERE tracking_number = %s
                RETURNING id, tracking_number, customer_name, origin,
                          destination, current_location, status, created_at, updated_at
            """, (data.status, tracking_number.upper())).fetchone()
    if not row:
        raise HTTPException(status_code=404, detail="Shipment not found")
    return serialize(row)

@app.get("/api/shipments")
def list_shipments(q: str = "", _: bool = Depends(require_admin)):
    search = "%" + q.strip() + "%"
    with connect() as conn:
        rows = conn.execute("""
            SELECT id, tracking_number, customer_name, origin,
                   destination, current_location, status, created_at, updated_at
            FROM shipments
            WHERE tracking_number ILIKE %s
               OR customer_name ILIKE %s
               OR origin ILIKE %s
               OR destination ILIKE %s
               OR current_location ILIKE %s
            ORDER BY created_at DESC
            LIMIT 100
        """, (search, search, search, search, search)).fetchall()
    return {"shipments": [serialize(row) for row in rows]}
