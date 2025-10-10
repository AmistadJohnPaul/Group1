// src/services/tShirtService.js
import apiClient from "./apiClient";

// ✅ Get all T-shirts
export const getAllTShirts = async () => {
  try {
    const response = await apiClient.get("/tshirts");
    return response.data;
  } catch (error) {
    console.error("Error fetching t-shirts:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Get a single T-shirt by ID
export const getTShirtById = async (id) => {
  try {
    const response = await apiClient.get(`/tshirts/${id}`);
    return response.data;
  } catch (error) {
    console.error("Error fetching t-shirt:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Create a new T-shirt (admin)
export const createTShirt = async (tshirtData) => {
  try {
    const response = await apiClient.post("/tshirts", tshirtData);
    return response.data;
  } catch (error) {
    console.error("Error creating t-shirt:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Update a T-shirt (admin)
export const updateTShirt = async (id, tshirtData) => {
  try {
    const response = await apiClient.put(`/tshirts/${id}`, tshirtData);
    return response.data;
  } catch (error) {
    console.error("Error updating t-shirt:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Delete a T-shirt (admin)
export const deleteTShirt = async (id) => {
  try {
    const response = await apiClient.delete(`/tshirts/${id}`);
    return response.data;
  } catch (error) {
    console.error("Error deleting t-shirt:", error.response?.data || error.message);
    throw error;
  }
};
