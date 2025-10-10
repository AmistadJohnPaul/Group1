// src/services/authService.js
import apiClient from "./apiClient";

// ✅ Register a new user
export const registerUser = async (userData) => {
  try {
    const response = await apiClient.post("/register", userData);
    return response.data;
  } catch (error) {
    console.error("Registration Error:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Login existing user
export const loginUser = async (credentials) => {
  try {
    const response = await apiClient.post("/login", credentials);
    const { token, user } = response.data;

    // Save user info & token in local storage
    localStorage.setItem("token", token);
    localStorage.setItem("user", JSON.stringify(user));

    return { token, user };
  } catch (error) {
    console.error("Login Error:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Logout user
export const logoutUser = async () => {
  try {
    await apiClient.post("/logout");
    localStorage.removeItem("token");
    localStorage.removeItem("user");
  } catch (error) {
    console.error("Logout Error:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Get logged-in user
export const getCurrentUser = () => {
  const user = localStorage.getItem("user");
  return user ? JSON.parse(user) : null;
};
