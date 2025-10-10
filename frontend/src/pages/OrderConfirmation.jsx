// src/pages/OrderConfirmation.jsx
import React from "react";
import { useNavigate } from "react-router-dom";
import "../styles/orderconfirm.css";

const OrderConfirmation = () => {
  const navigate = useNavigate();

  return (
    <div className="order-confirm-container">
      <div className="order-card">
        <div className="order-icon">✅</div>
        <h2 className="order-title">Order Confirmed!</h2>
        <p className="order-message">
          Thank you for your purchase! 🎉  
          Your order has been successfully placed and will be delivered soon.
        </p>

        <div className="order-details">
          <h3>Order Summary</h3>
          <ul>
            <li>🧾 Order Number: <strong>#TSP-{Math.floor(Math.random() * 100000)}</strong></li>
            <li>🚚 Status: <strong>Processing</strong></li>
            <li>💰 Payment: <strong>Confirmed</strong></li>
          </ul>
        </div>

        <button
          className="btn-home"
          onClick={() => navigate("/")}
        >
          Continue Shopping 🛍️
        </button>
      </div>
    </div>
  );
};

export default OrderConfirmation;
