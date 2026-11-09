FROM python:3.11-slim
WORKDIR /app

# Copia el requirements.txt compartido desde la raíz de backend/
COPY requirements.txt .
RUN pip install --no-cache-dir -r requirements.txt

# Copia los archivos del microservicio payments
COPY microservices/payments/ .

EXPOSE 8004

CMD ["uvicorn", "main:app", "--host", "0.0.0.0", "--port", "8004"]
