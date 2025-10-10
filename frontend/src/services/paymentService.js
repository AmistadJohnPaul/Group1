// src/services/paymentService.js
import apiClient from "./apiClient";

// ✅ Simulate a payment (COD or dummy card)
export const makePayment = async (paymentData) => {
  try {
    const response = await apiClient.post("/payments", paymentData);
    return response.data;
  } catch (error) {
    console.error("Payment Error:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Get payment details for an order
export const getPaymentByOrder = async (orderId) => {
  try {
    const response = await apiClient.get(`/payments/${orderId}`);
    return response.data;
  } catch (error) {
    console.error("Error fetching payment:", error.response?.data || error.message);
    throw error;
  }
};

// ✅ Update payment status (for admin use)
export const updatePaymentStatus = async (paymentId, status) => {
  try {
    const response = await apiClient.put(`/payments/${paymentId}`, { status });
    return response.data;
  } catch (error) {
    console.error("Error updating payment status:", error.response?.data || error.message);
    throw error;
  }
};
