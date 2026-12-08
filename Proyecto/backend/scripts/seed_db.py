from pymongo import MongoClient
import bcrypt
import os

MONGO_URI = os.getenv("MONGO_URI", "mongodb://localhost:27017")
DB_NAME = os.getenv("MONGO_DB_NAME", "mariachi_db")


def hash_password(plain_password: str) -> str:
    return bcrypt.hashpw(plain_password.encode("utf-8"), bcrypt.gensalt()).decode("utf-8")


def seed_database():
    client = MongoClient(MONGO_URI)
    db = client[DB_NAME]

    # 1. POBLAR COLECCIÓN DE CLIENTES Y USUARIOS ("clients")
    users_collection = db["clients"]
    print("Limpiando colección 'clients'...")
    users_collection.delete_many({})

    default_seed_password = hash_password("Password123!")

    initial_users = [
        {
            "id": "ADM-001",
            "client_id": None,
            "rut": "15.678.901-4",
            "nombre": "Admin General",
            "email": "admin@elmariachi.cl",
            "telefono": "+56974701737",
            "password": default_seed_password,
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
            "password": default_seed_password,
            "rol": "cliente",
            "estado": "activo",
            "comuna": "Providencia",
            "direccion": "Av. Mexico #1910, dpto 402",
            "created_at": "2026-11-06T10:00:00Z"
        },
        {
            "id": "USR-2001",
            "client_id": None,
            "rut": "19.123.456-7",
            "nombre": "Camila Soto",
            "email": "c.soto@elmariachi.cl",
            "telefono": "+56987654321",
            "password": default_seed_password,
            "rol": "cajero",
            "estado": "activo",
            "comuna": None,
            "direccion": None,
            "created_at": "2026-11-02T09:00:00Z"
        },
        {
            "id": "USR-3002",
            "client_id": None,
            "rut": "16.890.123-K",
            "nombre": "Rodrigo Morales",
            "email": "r.morales@elmariachi.cl",
            "telefono": "+56976543210",
            "password": default_seed_password,
            "rol": "despacho",
            "estado": "activo",
            "comuna": None,
            "direccion": None,
            "created_at": "2026-11-02T09:30:00Z"
        }
    ]

    res_users = users_collection.insert_many(initial_users)
    print(f"✅ Colección 'clients' poblada con {len(res_users.inserted_ids)} usuarios.")

    # 2. [CAMBIO EN V2]: POBLAR COLECCIÓN DE PRODUCTOS E INVENTARIO ("products")
    products_collection = db["products"]
    print("Limpiando colección 'products'...")
    products_collection.delete_many({})

    initial_products = [
        # --- TACOS ---
        {
            "id": "PROD-001",
            "nombre": "Tacos al Pastor",
            "categoria": "Tacos",
            "precio": 5990.0,
            "stock": 45,
            "disponible": True,
            "descripcion": "3 tacos en tortilla de maíz nixtamalizado, carne de cerdo adobada con achiote, piña asada, cilantro y cebolla picada.",
            "imagen_url": "https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:00:00Z"
        },
        {
            "id": "PROD-002",
            "nombre": "Tacos de Carnitas Michoacán",
            "categoria": "Tacos",
            "precio": 6290.0,
            "stock": 30,
            "disponible": True,
            "descripcion": "3 tacos con suculenta carne de cerdo confitada a fuego lento, servida con guacamole fresco y salsa verde martajada.",
            "imagen_url": "https://images.unsplash.com/photo-1615870216519-2f9fa575fa5c?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:05:00Z"
        },
        {
            "id": "PROD-003",
            "nombre": "Tacos de Birria de Res con Consomé",
            "categoria": "Tacos",
            "precio": 6990.0,
            "stock": 15,
            "disponible": True,
            "descripcion": "3 tacos dorados a la plancha rellenos de carne deshebrada de res en adobo especiado, queso fundido y vaso de consomé para remojar.",
            "imagen_url": "https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:10:00Z"
        },
        {
            "id": "PROD-004",
            "nombre": "Tacos Veganos de Champiñones y Palta",
            "categoria": "Tacos",
            "precio": 5490.0,
            "stock": 25,
            "disponible": True,
            "descripcion": "3 tacos de maíz con salteado de champiñones al ajillo, pimientos asados, frijoles negros y láminas de palta fresca.",
            "imagen_url": "https://images.unsplash.com/photo-1504544750208-dc0358e63f7f?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:15:00Z"
        },

        # --- BURRITOS ---
        {
            "id": "PROD-005",
            "nombre": "Burrito Supreme El Mariachi",
            "categoria": "Burritos",
            "precio": 6990.0,
            "stock": 35,
            "disponible": True,
            "descripcion": "Tortilla gigante de trigo rellena de carne asada, frijoles refritos, arroz cilantro, guacamole casero y mezcla de quesos.",
            "imagen_url": "https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:20:00Z"
        },
        {
            "id": "PROD-006",
            "nombre": "Burrito Norteño de Pollo Chipotle",
            "categoria": "Burritos",
            "precio": 6490.0,
            "stock": 20,
            "disponible": True,
            "descripcion": "Pechuga de pollo marinada a la parrilla, choclo dulce, crema agria, lechuga crujiente, pico de gallo y salsa chipotle.",
            "imagen_url": "https://images.unsplash.com/photo-1584031036380-3fb6f23e7275?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:25:00Z"
        },
        {
            "id": "PROD-007",
            "nombre": "Burrito Veggie California",
            "categoria": "Burritos",
            "precio": 5990.0,
            "stock": 18,
            "disponible": True,
            "descripcion": "Frijoles negros, fajitas de vegetales asados, arroz rojo, abundante palta molida y aderezo artesanal de la casa.",
            "imagen_url": "https://images.unsplash.com/photo-1566740933430-b5e70b06d9d5?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:30:00Z"
        },
        {
            "id": "PROD-008",
            "nombre": "Burrito Macho Picoso (Habanero)",
            "categoria": "Burritos",
            "precio": 7490.0,
            "stock": 0,
            "disponible": False,
            "descripcion": "Carne deshebrada con chiles jalapeños capeados, salsa habanero de la casa, frijoles y queso cheddar derretido.",
            "imagen_url": "https://images.unsplash.com/photo-1626700051175-6818013e1d4f?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:35:00Z"
        },

        # --- NACHOS ---
        {
            "id": "PROD-009",
            "nombre": "Nachos Especiales El Mariachi",
            "categoria": "Nachos",
            "precio": 5490.0,
            "stock": 40,
            "disponible": True,
            "descripcion": "Totopos de maíz artesanales bañados en salsa de queso cheddar tibia, carne molida sazonada, jalapeños y crema agria.",
            "imagen_url": "https://images.unsplash.com/photo-1513456852971-30c0b8199d4d?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:40:00Z"
        },
        {
            "id": "PROD-010",
            "nombre": "Nachos Gratinados con Queso Oaxaca",
            "categoria": "Nachos",
            "precio": 5990.0,
            "stock": 25,
            "disponible": True,
            "descripcion": "Cama de totopos horneados con doble queso gouda y oaxaca fundido, frijoles refritos, pico de gallo y ciboulette.",
            "imagen_url": "https://images.unsplash.com/photo-1582169505937-b9992bd01ed9?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:45:00Z"
        },
        {
            "id": "PROD-011",
            "nombre": "Nachos Tex-Mex Pollo & Bacon",
            "categoria": "Nachos",
            "precio": 6290.0,
            "stock": 4,
            "disponible": True,
            "descripcion": "Totopos crujientes con trozos de pechuga de pollo a la parrilla, tocino especiado, salsa BBQ chipotle y guacamole.",
            "imagen_url": "https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:50:00Z"
        },

        # --- BEBIDAS ---
        {
            "id": "PROD-012",
            "nombre": "Agua Fresca de Horchata (500ml)",
            "categoria": "Bebidas",
            "precio": 2490.0,
            "stock": 50,
            "disponible": True,
            "descripcion": "Bebida artesanal tradicional mexicana elaborada con arroz, leche, canela, vainilla y toque de azúcar rubia.",
            "imagen_url": "https://images.unsplash.com/photo-1556881286-fc6915169721?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T10:55:00Z"
        },
        {
            "id": "PROD-013",
            "nombre": "Agua Fresca de Jamaica (500ml)",
            "categoria": "Bebidas",
            "precio": 2290.0,
            "stock": 45,
            "disponible": True,
            "descripcion": "Infusión helada de flor de jamaica 100% natural, refrescante, agridulce y rica en antioxidantes.",
            "imagen_url": "https://images.unsplash.com/photo-1513558161293-cdaf765ed2fd?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T11:00:00Z"
        },
        {
            "id": "PROD-014",
            "nombre": "Margarita Clásica Lime (Sin Alcohol)",
            "categoria": "Bebidas",
            "precio": 3290.0,
            "stock": 30,
            "disponible": True,
            "descripcion": "Cóctel refrescante con zumo natural de lima agria, pomelo rosa, hielo frappé y escarchado de sal de mar con tajín.",
            "imagen_url": "https://images.unsplash.com/photo-1514362545857-3bc16c4c7d1b?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T11:05:00Z"
        },
        {
            "id": "PROD-015",
            "nombre": "Refrescos en Lata (350ml)",
            "categoria": "Bebidas",
            "precio": 1800.0,
            "stock": 60,
            "disponible": True,
            "descripcion": "Elige tu sabor preferido bien helado: Coca-Cola, Coca-Cola Sin Azúcar, Fanta Naranja o Sprite.",
            "imagen_url": "https://images.unsplash.com/photo-1622483767028-3f66f32aef97?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T11:10:00Z"
        },

        # --- PROMOCIONES ---
        {
            "id": "PROD-016",
            "nombre": "Combo Mariachi Cuate (Para 2)",
            "categoria": "Promociones",
            "precio": 14990.0,
            "stock": 15,
            "disponible": True,
            "descripcion": "Incluye: 6 Tacos a elección + 1 Nachos Especiales + 2 Aguas Frescas artesanales de 500ml a elección.",
            "imagen_url": "https://images.unsplash.com/photo-1565299585323-38d6b0865b47?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T11:15:00Z"
        },
        {
            "id": "PROD-017",
            "nombre": "Fiesta Mexicana Pack (Para 4)",
            "categoria": "Promociones",
            "precio": 26990.0,
            "stock": 10,
            "disponible": True,
            "descripcion": "Incluye: 2 Burritos Supreme + 6 Tacos al Pastor + 1 Nachos Gratinados + 1 Litro de Agua de Horchata.",
            "imagen_url": "https://images.unsplash.com/photo-1551504734-5ee1c4a1479b?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T11:20:00Z"
        },
        {
            "id": "PROD-018",
            "nombre": "MiercoTacos 3x2 en Tacos al Pastor",
            "categoria": "Promociones",
            "precio": 3990.0,
            "stock": 20,
            "disponible": True,
            "descripcion": "Lleva 3 porciones de Tacos al Pastor al precio de 2. Válido exclusivamente para pedidos en línea de delivery.",
            "imagen_url": "https://images.unsplash.com/photo-1504544750208-dc0358e63f7f?auto=format&fit=crop&w=600&q=80",
            "created_at": "2026-11-01T11:25:00Z"
        }
    ]

    res_products = products_collection.insert_many(initial_products)
    print(f"✅ Colección 'products' poblada con {len(res_products.inserted_ids)} productos del menú.")
    print("🚀 ¡Base de datos mariachi_db poblada exitosamente con usuarios y catálogo!")


if __name__ == "__main__":
    seed_database()