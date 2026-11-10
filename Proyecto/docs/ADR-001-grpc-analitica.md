# ADR-001: Justificación Técnica de No Aplicabilidad de gRPC y Analítica Big Data

## Estado
**Aceptado** (Fecha: 9 de Noviembre de 2026)

## Contexto y Caracterización de Carga del Negocio
El proyecto **Taquería "El Mariachi"** corresponde a una plataforma de comercio electrónico orientada a la venta directa y despacho a domicilio (*delivery*) de comida rápida mexicana, operando a nivel de sucursal local (Santiago, Chile).

### Parámetros de Operación del Dominio:
- **Demanda Estimada:** 100 a 400 pedidos diarios en días hábiles; peaks de hasta 80 transacciones por hora durante fines de semana (horarios punta de almuerzo 13:00 - 15:30 y cena 20:00 - 23:00).
- **Concurrencia Máxima Soportada:** 10 a 25 solicitudes por segundo (RPS) en el API Gateway durante los horarios de mayor afluencia.
- **Tamaño Promedio de Carga (Payload JSON):**
  - Catálogo de productos: ~15 KB.
  - Carrito y detalle de orden: ~1.5 KB a 3 KB.
  - Comprobante de pago: ~0.8 KB.
- **Perfil de Operación:** Transacciones I/O bound (consultas a base de datos relacional/NoSQL y confirmaciones de pago con WebPay), donde la latencia de red dentro de la misma máquina o clúster local representa menos del 3% del tiempo total de respuesta (15 ms - 45 ms promedio).

---

## Decisión de Arquitectura
Se decide **no implementar gRPC/HTTP2 binario con Protocol Buffers** ni una **infraestructura distribuida de Analítica Big Data / Streaming (como Apache Kafka, Spark o almacenes OLAP)** para la comunicación inter-microservicios en esta fase.

En su lugar, se adopta:
1. **Comunicación Síncrona REST/JSON sobre HTTP/1.1** orquestada por el **API Gateway** con `HTTPX` asíncrono para el enrutamiento interno entre servicios (`clients`, `inventory`, `orders`, `payments`).
2. **Procesamiento de Reportes Transaccionales Directo en MongoDB/Motor Relacional** para las métricas del panel de administración (`admin/ventas.php`).

---

## Justificación Técnica

### 1. Desproporción entre Complejidad Operativa y Beneficio de Rendimiento (gRPC)
- **Serialización Binaria Innecesaria:** El beneficio primordial de gRPC (multiplexación de streams en HTTP/2 y compresión binaria vía Protobuf) se manifiesta con volúmenes masivos de datos (decenas de miles de RPS entre cientos de nodos). Para una tasa de 10 a 25 RPS y payloads inferiores a 5 KB, la ganancia en milisegundos es imperceptible para el usuario final y no justifica el costo técnico.
- **Complejidad de Depuración y Trazabilidad:** La serialización binaria impide la inspección directa de tráfico con herramientas estándar como `curl`, Swagger UI (`FastAPI /docs`), Postman o inspección de paquetes en Docker sin herramientas de deserialización de esquemas `.proto`.
- **Compatibilidad con Navegadores:** El frontend cliente (maquetado en PHP/JavaScript) no puede consumir gRPC directamente sin un intermediario complejo como `gRPC-Web` y un proxy de traducción (Envoy), lo que aumentaría innecesariamente la superficie de falla.

### 2. No Aplicabilidad de Analítica Big Data / Streaming
- **Volumetría de Datos Reducida:** Un promedio de 300 pedidos diarios genera aproximadamente 9.000 registros mensuales. Esta volumetría es gestionada eficientemente por índices estándar y pipelines de agregación nativos en MongoDB o bases de datos SQL convencionales, manteniendo tiempos de respuesta inferiores a 10 ms sin degradar la memoria.
- **Sobrecarga de Infraestructura:** Levantar clústeres de mensajería (Kafka/Zookeeper o KRaft) requeriría más de 2 GB a 4 GB de memoria RAM adicional solo para el plano de control, penalizando severamente el entorno de desarrollo y despliegue del evaluador en Docker Desktop.

---

## Consecuencias y Compensaciones

### Consecuencias Positivas:
- **Simplicidad Arquitectural:** Mantenimiento de una pila tecnológica unificada (FastAPI, Pydantic, HTTPX, Docker Compose) con contratos de datos legibles por humanos (JSON).
- **Despliegue Ligero y Reproducible:** El evaluador puede compilar y levantar el 100% de los servicios y la base de datos con un único comando (`docker compose up --build`) utilizando menos de 1 GB de memoria RAM total.
- **Ecosistema de Pruebas Unificado:** Swagger UI en `http://localhost:8000/docs` permite verificar e interactuar con todos los endpoints sin clientes compilados externos.

### Consecuencias Negativas / Limitaciones Aceptadas:
- Mayor tamaño de payload respecto a un formato binario comprimido (diferencia de bytes marginal en redes locales de Docker).
- Si el negocio escala a una franquicia nacional con más de 100 locales y millones de pedidos al mes, se requerirá una migración hacia eventos asíncronos (RabbitMQ / Kafka) y gRPC para la comunicación este-oeste.

---

## Criterios de Transición Futura (Gatilladores de Cambio)
Se reconsiderará la implementación de gRPC y streaming analítico si se cumplen una o más de las siguientes condiciones:
1. El rendimiento del API Gateway supera los **5.000 RPS sostenidos**.
2. La base de clientes y sucursales demande sincronización de telemetría de despacho en tiempo real en sub-segundos para miles de repartidores simultáneos.
3. El volumen de datos históricos sobrepase 1 TB, requiriendo un Data Warehouse OLAP separado del OLTP.
