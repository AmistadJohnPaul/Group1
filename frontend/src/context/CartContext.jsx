// src/context/CartContext.jsx
import React, { createContext, useContext, useState } from "react";

// Create the Context
export const CartContext = createContext();


// Create the Provider
export const CartProvider = ({ children }) => {
  const [cartItems, setCartItems] = useState([]);

  // 🧩 Add an item to cart
  const addToCart = (product) => {
    const existingItem = cartItems.find((item) => item.id === product.id);

    if (existingItem) {
      setCartItems(
        cartItems.map((item) =>
          item.id === product.id
            ? { ...item, quantity: item.quantity + 1 }
            : item
        )
      );
    } else {
      setCartItems([...cartItems, { ...product, quantity: 1 }]);
    }
  };

  // ➖ Remove one quantity from item
  const decreaseQuantity = (productId) => {
    setCartItems((prevItems) =>
      prevItems
        .map((item) =>
          item.id === productId
            ? { ...item, quantity: item.quantity - 1 }
            : item
        )
        .filter((item) => item.quantity > 0)
    );
  };

  // ❌ Remove the entire product from cart
  const removeFromCart = (productId) => {
   setCartItems((prevItems) => prevItems.filter(item => item.id !== productId));

  };

  // 🧹 Clear entire cart
  const clearCart = () => {
    setCartItems([]);
  };

  // 💰 Calculate total price
  const getTotalPrice = () => {
    return cartItems.reduce(
      (total, item) => total + item.price * item.quantity,
      0
    );
  };

  // 🔢 Calculate total number of items
  const getTotalItems = () => {
    return cartItems.reduce((total, item) => total + item.quantity, 0);
  };
  

  return (
    <CartContext.Provider
      value={{
        cartItems,
        addToCart,
        decreaseQuantity,
        removeFromCart,
        clearCart,
        getTotalPrice,
        getTotalItems,
      }}
    >
      {children}
    </CartContext.Provider>
    
  );
};
export const useCart = () => useContext(CartContext);
