import requests
import time
import random
from datetime import datetime

url = "http://172.20.10.3/api/receive_data.php"

while True:

    data = {
        "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
        "sensor_value": round(random.uniform(20,30),2)
    }

    response = requests.post(url, json=data)

    print("Data sent:", data)
    print("Server response:", response.text)

    time.sleep(10)
