#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>


// --- Konfigurasi WiFi ---
const char* ssid = "passwordnyarahasia";
const char* password = "qwertyuiop";


// --- Konfigurasi API Laravel ---
const char* serverAddress = "http://192.168.110.29:8000/api/get-status";


// --- Konfigurasi Pin Relay ---
const int relayPin = 5; // Pin kontrol motor DC sesuai hardware Bapak


void setup() {
  Serial.begin(115200);
  delay(1000);


  Serial.println("\n=== SISTEM KONTROL MOTOR DC VIA API ===");
 
  // Inisialisasi koneksi WiFi
  WiFi.begin(ssid, password);
  Serial.print("Menghubungkan ke WiFi");
  while (WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
  }
  Serial.println("\n[STATUS] WiFi Terhubung!");
  Serial.print("[IP    ] "); Serial.println(WiFi.localIP());
  Serial.println("======================================\n");
}


void loop() {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
   
    // 1. Mengambil instruksi dari Server Laravel
    http.begin(serverAddress);
    int httpResponseCode = http.GET();


    if (httpResponseCode > 0) {
      // 2. Membaca pesan JSON dari server
      String payload = http.getString();
      StaticJsonDocument<200> doc;
      deserializeJson(doc, payload);
     
      // Mengambil variabel status ("0" atau "1")
      String statusRelay = doc["status"];


      // 3. Eksekusi kondisi Motor DC berdasarkan database
      if (statusRelay == "1") {
        Serial.println("[API] Status: 1 (ON)");
        Serial.println("Motor DC: BERPUTAR");
        pinMode(relayPin, OUTPUT);    
        digitalWrite(relayPin, LOW);  // Mengaktifkan Relay
      }
      else {
        Serial.println("[API] Status: 0 (OFF)");
        Serial.println("Motor DC: BERHENTI");
        pinMode(relayPin, INPUT_PULLUP); // Memutus jalur (Relay OFF)
      }
    } else {
      Serial.print("[ERROR] Gagal ambil data. Kode: ");
      Serial.println(httpResponseCode);
    }
    http.end();
  }


  delay(5000); // Mengecek status ke database setiap 5 detik
}
