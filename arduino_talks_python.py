import serial
import requests
import time

SERIAL_PORT = 'COM3'  # # Change to match your ESP32 port
BAUD_RATE = 9600
PHP_URL = 'http://localhost/accessbridge_project_system_finalerror/rfid_attendance_senior.php'  # Change if hosted online/ name sa project folder and then php file where it compose the attendance tABLE OR UNSA NA FILE ANG SUDLAN OG DATA FROM THE ARDUINO SCANNER
                                                                   #BACKEND OF THIS ARDUINO_TALKS_PYTHON
ser = serial.Serial(SERIAL_PORT, BAUD_RATE, timeout=1)
time.sleep(2)

print("Listening for RFID scans...")

while True:
    if ser.in_waiting:
        rfid_uid = ser.readline().decode().strip()
        if rfid_uid:
            print("Scanned UID:", rfid_uid)

            try:
                response = requests.get(PHP_URL, params={'rfid': rfid_uid})
                if response.status_code == 200:
                    result = response.text.strip()
                    print("PHP Response:", result)
                    ser.write((result + '\n').encode())
                else:
                    ser.write(b"error\n")
            except:
                ser.write(b"error\n")
