// src/pages/Checkout.jsx
import React, { useState } from "react";
import { useNavigate } from "react-router-dom";
import "../styles/checkout.css";
import { useCart } from "../context/CartContext.jsx";

const Checkout = () => {
  const { cart, getTotalPrice, clearCart } = useCart();
  const navigate = useNavigate();

  const [paymentMethod, setPaymentMethod] = useState("cash");
  const [cardNumber, setCardNumber] = useState("");
  const [cardName, setCardName] = useState("");
  const [cardExpiry, setCardExpiry] = useState("");
  const [cardCVV, setCardCVV] = useState("");

  const handleOrder = (e) => {
    e.preventDefault();

    if (cart.length === 0) {
      alert("Your cart is empty!");
      return;
    }

    if (paymentMethod === "card" && (!cardNumber || !cardName || !cardExpiry || !cardCVV)) {
      alert("Please fill out all card details.");
      return;
    }

    // Simulate order submission
    alert("🎉 Order placed successfully!");
    clearCart();
    navigate("/order-confirmation");
  };

  return (
    <div className="checkout-container">
      <h2 className="checkout-title">💳 Checkout</h2>

      <div className="checkout-content">
        <div className="checkout-summary">
          <h3>Your Order</h3>
          {cart.length === 0 ? (
            <p>No items in your cart.</p>
          ) : (
            <ul>
              {cart.map((item) => (
                <li key={item.id}>
                  <img src={item.image} alt={item.name} className="checkout-img" />
                  <div>
                    <p>{item.name}</p>
                    <p>
                      {item.quantity} × ₱{item.price}
                    </p>
                  </div>
                </li>
              ))}
            </ul>
          )}
          <h4>Total: ₱{getTotalPrice()}</h4>
        </div>

        <form className="checkout-form" onSubmit={handleOrder}>
          <h3>Payment Method</h3>

          <label className="radio-option">
            <input
              type="radio"
              name="payment"
              value="cash"
              checked={paymentMethod === "cash"}
              onChange={() => setPaymentMethod("cash")}
            />
            Cash on Delivery
          </label>

          <label className="radio-option">
            <input
              type="radio"
              name="payment"
              value="card"
              checked={paymentMethod === "card"}
              onChange={() => setPaymentMethod("card")}
            />
            Credit/Debit Card
          </label>

          {paymentMethod === "card" && (
            <div className="card-details">
              <label>Cardholder Name</label>
              <input
                type="text"
                placeholder="e.g. Juan Dela Cruz"
                value={cardName}
                onChange={(e) => setCardName(e.target.value)}
              />

              <label>Card Number</label>
              <input
                type="text"
                placeholder="xxxx-xxxx-xxxx-xxxx"
                value={cardNumber}
                onChange={(e) => setCardNumber(e.target.value)}
              />

              <div className="card-row">
                <div>
                  <label>Expiry Date</label>
                  <input
                    type="text"
                    placeholder="MM/YY"
                    value={cardExpiry}
                    onChange={(e) => setCardExpiry(e.target.value)}
                  />
                </div>
                <div>
                  <label>CVV</label>
                  <input
                    type="password"
                    placeholder="***"
                    value={cardCVV}
                    onChange={(e) => setCardCVV(e.target.value)}
                  />
                </div>
              </div>
            </div>
          )}

          <button type="submit" className="btn-confirm">
            Confirm Order →
          </button>
        </form>
      </div>
    </div>
  );
};

export default Checkout;
