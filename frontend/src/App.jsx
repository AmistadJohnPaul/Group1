// src/App.jsx
import React from "react";
import {  Routes, Route, Navigate } from "react-router-dom";

// 🧩 Pages
import Home from "./pages/Home";
import Login from "./pages/Login";
import Register from "./pages/Register";
import ForgotPassword from "./pages/ForgotPassword";
import TShirtDetail from "./pages/TShirtDetail";
import Cart from "./pages/Cart";
import Checkout from "./pages/Checkout";
import OrderConfirmation from "./pages/OrderConfirmation";

// 🧱 Components
import Navbar from "./components/Navbar";
import Footer from "./components/Footer";

// 🛒 Context
import { CartProvider } from "./context/CartContext";

// 🧑‍💻 Auth helper
import { getCurrentUser } from "./services/authService";




function App() {
  const user = getCurrentUser();

  return (
    <CartProvider>
      
        <div className="app-container">
       

          {/* ✅ Define all routes */}
          <Routes>
            {/* Public Routes */}
            <Route path="/" element={<Home />} />
            <Route
              path="/login"
              element={!user ? <Login /> : <Navigate to="/" />}
            />
            <Route
              path="/register"
              element={!user ? <Register /> : <Navigate to="/" />}
            />
            <Route path="/forgot-password" element={<ForgotPassword />} />

            {/* Protected Routes (Require Login) */}
            <Route
              path="/tshirt/:id"
              element={user ? <TShirtDetail /> : <Navigate to="/login" />}
            />
            <Route
              path="/cart"
              element={user ? <Cart /> : <Navigate to="/login" />}
            />
            <Route
              path="/checkout"
              element={user ? <Checkout /> : <Navigate to="/login" />}
            />
            <Route
              path="/order-confirmation"
              element={user ? <OrderConfirmation /> : <Navigate to="/login" />}
            />
          </Routes>

          <Footer />
        </div>
      
         <Navbar />
    </CartProvider>
      
  );
}

export default App;
