from pymongo import MongoClient
import os

MONGO_URI = os.getenv("MONGO_URI", "mongodb://localhost:27017")
DB_NAME = "mariachi_db"

def seed_database():
    client = MongoClient(MONGO_URI)
    db = client[DB_NAME]
    users_collection = db["clients"]

    print("Limpiando colección 'clients'...")
    users_collection.delete_many({})

    initial_users = [
        {
            "id": "ADM-001",
            "client_id": None,
            "rut": "15.678.901-4",
            "nombre": "Admin General",
            "email": "admin@elmariachi.cl",
            "telefono": "+56974701737",
            "password": "admin1234",
            "rol": "admin",
            "estado": "activo",
            "comuna": None,
            "direccion": None,
            "created_at": "2026-11-01T08:00:00Z"
        },
        {
            "id": "USR-1042",
            "client_id": "CLI-1042",
            "rut": "18.452.109-2",
            "nombre": "Juan Pérez",
            "email": "juan.perez@email.com",
            "telefono": "+56912345678",
            "password": "password123",
            "rol": "cliente",
            "estado": "activo",
            "comuna": "Providencia",
            "direccion": "Av. Mexico #1910, dpto 402",
            "created_at": "2026-11-06T10:00:00Z"
        }
    ]

    result = users_collection.insert_many(initial_users)
    print(f"✅¡Base de datos poblada exitosamente! Se insertaron {len(result.inserted_ids)} usuarios.")

if __name__ == "__main__":
    seed_database()