import requests
import time
import random
from datetime import datetime

url = "http://172.20.10.3/api/receive_data.php"

jumlah_data = 0

while True:

    sensors = [
        {"sensor":"suhu","sensor_id":"S1","value":round(random.uniform(25,35),2)},
        {"sensor":"kelembapan","sensor_id":"S2","value":round(random.uniform(60,90),2)},
        {"sensor":"cahaya","sensor_id":"S3","value":random.randint(100,900)}
    ]

    for s in sensors:

        data = {
            "sensor": s["sensor"],
            "sensor_id": s["sensor_id"],
            "timestamp": datetime.now().strftime("%Y-%m-%d %H:%M:%S"),
            "value": s["value"]
        }

        response = requests.post(url,json=data)

        jumlah_data += 1

        print("Data terkirim:",data)
        print("Total data terkirim:",jumlah_data)

    time.sleep(5)