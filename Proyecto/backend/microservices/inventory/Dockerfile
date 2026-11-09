FROM python:3.11-slim
WORKDIR /app

# Copia el requirements.txt compartido desde la raíz de backend/
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copia los archivos del microservicio inventory
COPY microservices/inventory/ .

EXPOSE 8002

CMD ["uvicorn", "main:app", "--host", "0.0.0.0", "--port", "8002"]
