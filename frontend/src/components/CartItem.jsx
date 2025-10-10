// src/components/CartItem.jsx
import React from "react";
import "../styles/cart.css";

const CartItem = ({ item, updateQuantity, removeItem }) => {
  const handleIncrease = () => {
    updateQuantity(item.id, item.quantity + 1);
  };

  const handleDecrease = () => {
    if (item.quantity > 1) {
      updateQuantity(item.id, item.quantity - 1);
    }
  };

  const handleRemove = () => {
    removeItem(item.id);
  };

  return (
    <div className="cart-item">
      <img
        src={item.image_url}
        alt={item.name}
        className="cart-item-image"
      />

      <div className="cart-item-info">
        <h3 className="cart-item-name">{item.name}</h3>
        <p className="cart-item-size">Size: {item.size}</p>
        <p className="cart-item-price">₱{item.price}</p>

        <div className="cart-item-controls">
          <button className="btn-qty" onClick={handleDecrease}>-</button>
          <span className="cart-item-quantity">{item.quantity}</span>
          <button className="btn-qty" onClick={handleIncrease}>+</button>
        </div>

        <button className="btn-remove" onClick={handleRemove}>
          Remove
        </button>
      </div>
    </div>
  );
};

export default CartItem;
