// src/pages/TShirtDetail.jsx
import React, { useState } from "react";
import { useParams, useNavigate } from "react-router-dom";
import "../styles/tshirtdetail.css"; // external CSS
import { useCart } from "../context/CartContext";

const TShirtDetail = () => {
  const { id } = useParams(); // Get T-shirt ID from URL
  const navigate = useNavigate();
  const { addToCart } = useCart();

  // Sample product data (later will come from API)
  const sampleTShirts = [
    {
      id: 1,
      name: "Classic Black T-Shirt",
      price: 499,
      description: "A stylish black T-shirt made of premium cotton fabric.",
      sizes: ["S", "M", "L", "XL"],
      image: "/images/tshirt1.jpg",
    },
    {
      id: 2,
      name: "White Comfort Fit",
      price: 599,
      description: "Soft and breathable white T-shirt perfect for daily wear.",
      sizes: ["M", "L"],
      image: "/images/tshirt2.jpg",
    },
  ];

  // Find the shirt by ID
  const tshirt = sampleTShirts.find((item) => item.id === parseInt(id));
  const [selectedSize, setSelectedSize] = useState("");
  const [message, setMessage] = useState("");

  if (!tshirt) {
    return <h2 style={{ textAlign: "center" }}>T-Shirt not found 😢</h2>;
  }

  const handleAddToCart = () => {
    if (!selectedSize) {
      setMessage("⚠️ Please select a size first.");
      return;
    }
    addToCart({ ...tshirt, size: selectedSize });
    setMessage("✅ Added to cart!");
    setTimeout(() => navigate("/cart"), 1000);
  };

  return (
    <div className="detail-container">
      <div className="detail-card">
        <img
          src={tshirt.image}
          alt={tshirt.name}
          className="detail-image"
        />

        <div className="detail-info">
          <h2>{tshirt.name}</h2>
          <p className="detail-price">₱{tshirt.price}</p>
          <p className="detail-desc">{tshirt.description}</p>

          <div className="size-selector">
            <label>Select Size:</label>
            <div className="sizes">
              {tshirt.sizes.map((size) => (
                <button
                  key={size}
                  className={`size-btn ${
                    selectedSize === size ? "active" : ""
                  }`}
                  onClick={() => setSelectedSize(size)}
                >
                  {size}
                </button>
              ))}
            </div>
          </div>

          {message && <p className="message">{message}</p>}

          <button className="btn-addcart" onClick={handleAddToCart}>
            🛒 Add to Cart
          </button>

          <p
            className="back-link"
            onClick={() => navigate("/home")}
          >
            ← Back to Home
          </p>
        </div>
      </div>
    </div>
  );
};

export default TShirtDetail;
