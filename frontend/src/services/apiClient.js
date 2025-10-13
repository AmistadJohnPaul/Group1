// src/services/apiClient.js
import axios from "axios";



// ✅ Base URL of your Laravel backend API
// Make sure this matches your Laravel .env APP_URL (e.g., http://127.0.0.1:8000)
const apiClient = axios.create({
  baseURL: "http://127.0.0.1:8000/api", // Laravel API endpoint
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

// ✅ Automatically attach token if user is logged in
apiClient.interceptors.request.use((config) => {
  const token = localStorage.getItem("token");
  if (token) {
    config.headers.Authorization = `Bearer ${token}`;
  }
  return config;
});


export default apiClient;
